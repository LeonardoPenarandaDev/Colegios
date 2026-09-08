<?php

namespace App\Http\Controllers\Administrativo;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Grupo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListaController extends Controller
{
    public const TIPOS_GRUPO = [
        'control-asistencia' => [
            'label' => 'Control de asistencia',
            'columnas' => ['Presente', 'Ausente', 'Observación'],
        ],
        'uso-general' => [
            'label' => 'Lista de uso general',
            'columnas' => ['', '', ''],
        ],
    ];

    public function porGrupo(Request $request, string $tipo): View
    {
        abort_unless(array_key_exists($tipo, self::TIPOS_GRUPO), 404);

        $meta = self::TIPOS_GRUPO[$tipo];
        $grupoId = $request->query('grupo');
        $grupo = $grupoId ? Grupo::with(['curso.grado', 'matriculas' => fn ($q) => $q->where('anio_lectivo', now()->year)->where('estado', 'Activo')->with('estudiante')])->find($grupoId) : null;

        if ($grupo) {
            return view('administrativo.listas.roster', [
                'colegio' => ColegioDato::actual(),
                'titulo' => $meta['label'],
                'columnas' => $meta['columnas'],
                'grupo' => $grupo,
                'personas' => $grupo->matriculas->sortBy(fn ($m) => $m->estudiante->apellidos)->map->estudiante,
                'fecha' => $request->query('fecha', now()->format('Y-m-d')),
            ]);
        }

        return view('administrativo.listas.seleccionar-grupo', [
            'tipoSlug' => $tipo,
            'tituloLabel' => $meta['label'],
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
        ]);
    }

    public function asistenciaCapacitacion(Request $request): View
    {
        $tema = $request->query('tema');
        $fecha = $request->query('fecha');

        if ($tema && $fecha) {
            return view('administrativo.listas.roster', [
                'colegio' => ColegioDato::actual(),
                'titulo' => 'Asistencia a capacitación: '.$tema,
                'columnas' => ['Firma'],
                'grupo' => null,
                'personas' => User::whereIn('role', [UserRole::Directivo, UserRole::Administrativo, UserRole::Docente])->orderBy('name')->get(),
                'fecha' => $fecha,
            ]);
        }

        return view('administrativo.listas.capacitacion-form');
    }

    public function cumpleaneros(Request $request): View
    {
        $mes = (int) $request->query('mes', now()->month);

        $estudiantes = \App\Models\Estudiante::whereNotNull('fecha_nacimiento')
            ->whereMonth('fecha_nacimiento', $mes)
            ->orderByRaw('DAY(fecha_nacimiento)')
            ->get();

        $personal = User::whereHas('hojaVida', fn ($q) => $q->whereNotNull('fecha_nacimiento')->whereMonth('fecha_nacimiento', $mes))
            ->with('hojaVida')
            ->get()
            ->sortBy(fn ($u) => $u->hojaVida->fecha_nacimiento->day);

        return view('administrativo.listas.cumpleaneros', [
            'mes' => $mes,
            'estudiantes' => $estudiantes,
            'personal' => $personal,
        ]);
    }
}
