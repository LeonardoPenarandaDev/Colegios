<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Asignacion;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Reglas de mensajería: a quién le puede escribir cada usuario.
 *
 *   - Directivo / Administrativo: a cualquier usuario activo; envíos masivos a todos los docentes, a todo el
 *     personal y a los estudiantes o acudientes de cualquier grupo.
 *   - Docente: a todo el personal, y a los estudiantes y acudientes de los grupos donde tiene asignación;
 *     envíos masivos a esos grupos.
 *   - Estudiante: a los docentes y al director de su grupo, y a directivos/administrativos.
 *   - Acudiente: a los docentes y directores de los grupos de sus hijos, y a directivos/administrativos.
 *
 * Estudiantes y acudientes no se escriben entre sí. Las respuestas siempre van al remitente del mensaje
 * respondido (ver MensajeController::responder), sin pasar por estas reglas.
 */
class DestinatariosMensajes
{
    private ?Collection $cachePermitidos = null;

    public function __construct(private User $user)
    {
    }

    private function anio(): int
    {
        return (int) (ColegioDato::actual()->anio_lectivo_actual ?: now()->year);
    }

    private function esPersonalDirectivo(): bool
    {
        return in_array($this->user->role, [UserRole::Directivo, UserRole::Administrativo], true);
    }

    /**
     * Usuarios a los que se puede escribir, agrupados para el formulario.
     *
     * @return Collection<int, array{id:int, nombre:string, detalle:string, categoria:string}>
     */
    public function permitidos(): Collection
    {
        if ($this->cachePermitidos) {
            return $this->cachePermitidos;
        }

        $ids = match ($this->user->role) {
            UserRole::Directivo, UserRole::Administrativo => User::where('active', true)->pluck('id'),
            UserRole::Docente => $this->personalIds()
                ->merge($this->estudiantesUserIds($this->gruposDelDocente()))
                ->merge($this->acudientesUserIds($this->gruposDelDocente())),
            UserRole::Estudiante => $this->directivosIds()->merge($this->docentesDeGrupos($this->gruposDelEstudiante())),
            UserRole::Acudiente => $this->directivosIds()->merge($this->docentesDeGrupos($this->gruposDeHijos())),
        };

        $usuarios = User::whereIn('id', $ids->unique()->reject(fn ($id) => $id === $this->user->id))
            ->where('active', true)
            ->orderBy('name')
            ->get();

        return $this->cachePermitidos = $this->etiquetar($usuarios);
    }

    /**
     * Opciones de envío masivo: clave => etiqueta.
     *
     * @return array<string, string>
     */
    public function grupales(): array
    {
        $opciones = [];

        if ($this->esPersonalDirectivo()) {
            $opciones['docentes'] = 'Todos los docentes';
            $opciones['personal'] = 'Todo el personal (directivos, administrativos y docentes)';
            $grupos = $this->gruposDelAnio();
        } elseif ($this->user->role === UserRole::Docente) {
            $grupos = $this->gruposDelDocente();
        } else {
            return [];
        }

        foreach (Grupo::with('curso.grado')->whereIn('id', $grupos)->get()->sortBy('nombre') as $grupo) {
            $nombre = $grupo->nombre.' ('.$grupo->curso->grado->nombre.')';
            $opciones["grupo:{$grupo->id}:estudiantes"] = "Estudiantes de {$nombre}";
            $opciones["grupo:{$grupo->id}:acudientes"] = "Acudientes de {$nombre}";
        }

        return $opciones;
    }

    /**
     * Valida y combina los destinatarios elegidos (individuales + masivos) en una lista de ids.
     * Ignora cualquier id o clave que el usuario no tenga permitida.
     *
     * @param  array<int|string>  $individuales
     * @param  array<string>  $masivos
     * @return Collection<int, int>
     */
    public function resolver(array $individuales, array $masivos): Collection
    {
        $permitidos = $this->permitidos()->pluck('id');
        $ids = collect($individuales)->map(fn ($id) => (int) $id)->intersect($permitidos);

        $grupales = $this->grupales();
        foreach ($masivos as $clave) {
            if (! array_key_exists($clave, $grupales)) {
                continue;
            }
            $ids = $ids->merge(match (true) {
                $clave === 'docentes' => User::where('role', UserRole::Docente)->where('active', true)->pluck('id'),
                $clave === 'personal' => $this->personalIds(),
                str_ends_with($clave, ':estudiantes') => $this->estudiantesUserIds(collect([(int) explode(':', $clave)[1]])),
                str_ends_with($clave, ':acudientes') => $this->acudientesUserIds(collect([(int) explode(':', $clave)[1]])),
                default => collect(),
            });
        }

        // Los masivos también se filtran por usuarios activos y nunca incluyen al propio remitente.
        return User::whereIn('id', $ids->unique())
            ->where('active', true)
            ->where('id', '!=', $this->user->id)
            ->pluck('id');
    }

    // ------------------------------------------------------------------ consultas de apoyo

    private function personalIds(): Collection
    {
        return User::whereIn('role', [UserRole::Directivo, UserRole::Administrativo, UserRole::Docente])
            ->where('active', true)->pluck('id');
    }

    private function directivosIds(): Collection
    {
        return User::whereIn('role', [UserRole::Directivo, UserRole::Administrativo])
            ->where('active', true)->pluck('id');
    }

    private function gruposDelAnio(): Collection
    {
        return Matricula::where('anio_lectivo', $this->anio())->where('estado', 'Activo')
            ->distinct()->pluck('grupo_id');
    }

    private function gruposDelDocente(): Collection
    {
        return Asignacion::where('docente_id', $this->user->id)->distinct()->pluck('grupo_id')
            ->merge(Grupo::where('director_id', $this->user->id)->pluck('id'))
            ->unique()->values();
    }

    private function gruposDelEstudiante(): Collection
    {
        $estudianteIds = Estudiante::where('user_id', $this->user->id)->pluck('id');

        return $this->gruposDeEstudiantes($estudianteIds);
    }

    private function gruposDeHijos(): Collection
    {
        return $this->gruposDeEstudiantes($this->user->estudiantesACargo()->pluck('estudiantes.id'));
    }

    private function gruposDeEstudiantes(Collection $estudianteIds): Collection
    {
        return Matricula::whereIn('estudiante_id', $estudianteIds)
            ->where('anio_lectivo', $this->anio())->where('estado', 'Activo')
            ->pluck('grupo_id');
    }

    private function docentesDeGrupos(Collection $grupoIds): Collection
    {
        return Asignacion::whereIn('grupo_id', $grupoIds)->pluck('docente_id')
            ->merge(Grupo::whereIn('id', $grupoIds)->whereNotNull('director_id')->pluck('director_id'));
    }

    private function estudiantesUserIds(Collection $grupoIds): Collection
    {
        return Estudiante::whereNotNull('user_id')
            ->whereIn('id', Matricula::whereIn('grupo_id', $grupoIds)
                ->where('anio_lectivo', $this->anio())->where('estado', 'Activo')->select('estudiante_id'))
            ->pluck('user_id');
    }

    private function acudientesUserIds(Collection $grupoIds): Collection
    {
        return DB::table('acudientes_estudiantes')
            ->whereIn('estudiante_id', Matricula::whereIn('grupo_id', $grupoIds)
                ->where('anio_lectivo', $this->anio())->where('estado', 'Activo')->select('estudiante_id'))
            ->pluck('acudiente_user_id');
    }

    /** Agrega a cada usuario una descripción útil para reconocerlo en la lista. */
    private function etiquetar(Collection $usuarios): Collection
    {
        $anio = $this->anio();

        // Grupo vigente de cada estudiante con cuenta.
        $grupoPorEstudianteUser = Estudiante::whereIn('user_id', $usuarios->where('role', UserRole::Estudiante)->pluck('id'))
            ->with(['matriculas' => fn ($q) => $q->where('anio_lectivo', $anio)->where('estado', 'Activo')->with('grupo')])
            ->get()
            ->mapWithKeys(fn ($e) => [$e->user_id => optional($e->matriculas->first()?->grupo)->nombre]);

        // Hijos de cada acudiente.
        $hijosPorAcudiente = DB::table('acudientes_estudiantes')
            ->join('estudiantes', 'estudiantes.id', '=', 'acudientes_estudiantes.estudiante_id')
            ->whereIn('acudiente_user_id', $usuarios->where('role', UserRole::Acudiente)->pluck('id'))
            ->get(['acudiente_user_id', 'estudiantes.nombres', 'estudiantes.apellidos'])
            ->groupBy('acudiente_user_id')
            ->map(fn ($filas) => $filas->map(fn ($f) => trim("{$f->nombres} {$f->apellidos}"))->join(', '));

        // Áreas de cada docente.
        $areasPorDocente = Asignacion::with('area')
            ->whereIn('docente_id', $usuarios->where('role', UserRole::Docente)->pluck('id'))
            ->get()
            ->groupBy('docente_id')
            ->map(fn ($as) => $as->pluck('area.nombre')->unique()->join(', '));

        return $usuarios->map(fn (User $u) => [
            'id' => $u->id,
            'nombre' => $u->name,
            'categoria' => match ($u->role) {
                UserRole::Directivo, UserRole::Administrativo => 'Directivos y administrativos',
                UserRole::Docente => 'Docentes',
                UserRole::Estudiante => 'Estudiantes',
                UserRole::Acudiente => 'Acudientes',
            },
            'detalle' => match ($u->role) {
                UserRole::Docente => 'Docente'.(($a = $areasPorDocente->get($u->id)) ? " · {$a}" : ''),
                UserRole::Estudiante => 'Estudiante'.(($g = $grupoPorEstudianteUser->get($u->id)) ? " · {$g}" : ''),
                UserRole::Acudiente => 'Acudiente'.(($h = $hijosPorAcudiente->get($u->id)) ? " de {$h}" : ''),
                default => $u->role->label(),
            },
        ])->values();
    }
}
