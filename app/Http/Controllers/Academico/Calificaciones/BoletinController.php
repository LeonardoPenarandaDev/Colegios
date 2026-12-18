<?php

namespace App\Http\Controllers\Academico\Calificaciones;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\BoletinObservacion;
use App\Models\ColegioDato;
use App\Models\Grupo;
use App\Models\Periodo;
use App\Models\User;
use App\Support\GeneradorBoletin;
use App\Support\ReporteNotas;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BoletinController extends Controller
{
    public const MODOS = [
        'preinforme' => 'Preinforme',
        'generar' => 'Generar boletines',
    ];

    private const ROLES_SIN_ACCESO = [UserRole::Estudiante, UserRole::Acudiente];

    public function index(Request $request, string $modo): View
    {
        abort_unless(array_key_exists($modo, self::MODOS), 404);
        abort_if(in_array($request->user()->role, self::ROLES_SIN_ACCESO, true), 403);
        abort_if($modo === 'generar' && $request->user()->role === UserRole::Docente, 403);

        $esDocente = $request->user()->role === UserRole::Docente;

        $grupoId = $request->query('grupo');
        $periodoId = $request->query('periodo');

        $grupo = $grupoId ? Grupo::with(['curso.grado'])->find($grupoId) : null;
        $periodo = $periodoId ? Periodo::find($periodoId) : null;

        if ($grupo && $esDocente && ! $grupo->asignaciones()->where('docente_id', $request->user()->id)->exists()) {
            abort(403);
        }

        $filas = collect();
        $areas = collect();
        $faltantes = collect();
        $areasSinDesempenos = collect();
        $observacionesRegistradas = 0;
        $bloqueado = false;

        if ($grupo && $periodo) {
            $bloqueado = $modo === 'generar' && ! $periodo->boletin_habilitado;

            if (! $bloqueado) {
                [$filas, $areas] = ReporteNotas::construir($grupo, $periodo->anio_lectivo, [$periodo->id]);
            }

            if ($modo === 'generar' && ! $bloqueado) {
                $generador = new GeneradorBoletin($grupo, $periodo);
                $faltantes = $generador->notasFaltantes();
                $areasSinDesempenos = $generador->areasSinDesempenos();
                $observacionesRegistradas = BoletinObservacion::where('periodo_id', $periodo->id)
                    ->whereIn('matricula_id', $generador->matriculas()->pluck('id'))
                    ->count();
            }
        }

        return view('academico.calificaciones.boletines', [
            'modo' => $modo,
            'modoLabel' => self::MODOS[$modo],
            'grupos' => Grupo::with(['curso.grado'])
                ->when($esDocente, fn ($q) => $q->whereHas('asignaciones', fn ($sq) => $sq->where('docente_id', $request->user()->id)))
                ->orderBy('nombre')->get(),
            'periodos' => Periodo::orderByDesc('anio_lectivo')->orderBy('orden')->get(),
            'grupoSeleccionado' => $grupo,
            'periodoSeleccionado' => $periodo,
            'bloqueado' => $bloqueado,
            'filas' => $filas,
            'areas' => $areas,
            'faltantes' => $faltantes,
            'areasSinDesempenos' => $areasSinDesempenos,
            'observacionesRegistradas' => $observacionesRegistradas,
            'notaMinima' => ColegioDato::actual()->nota_minima_aprobacion,
        ]);
    }

    /**
     * PDF de boletines del período: todo el grupo, o un solo estudiante con ?estudiante=.
     * El docente solo puede descargar boletines individuales de grupos donde tiene asignación.
     */
    public function pdf(Request $request): Response
    {
        $usuario = $request->user();
        abort_if(in_array($usuario->role, self::ROLES_SIN_ACCESO, true), 403);

        $grupo = Grupo::findOrFail($request->query('grupo'));
        $periodo = Periodo::findOrFail($request->query('periodo'));
        $estudianteId = $request->integer('estudiante') ?: null;

        abort_unless($periodo->boletin_habilitado, 403, 'Los boletines de este período no están habilitados.');

        if ($usuario->role === UserRole::Docente) {
            abort_unless($estudianteId, 403);
            abort_unless($grupo->asignaciones()->where('docente_id', $usuario->id)->exists(), 403);
        }

        $generador = new GeneradorBoletin($grupo, $periodo);
        $boletines = $generador->boletines($estudianteId);

        abort_if($boletines->isEmpty(), 404, 'No hay estudiantes activos para generar boletines.');

        @set_time_limit(300);

        $colegio = ColegioDato::actual();

        $pdf = Pdf::loadView('academico.calificaciones.boletin-pdf', [
            'colegio' => $colegio,
            'logo' => $this->logoParaPdf($colegio),
            'periodo' => $periodo,
            'generador' => $generador,
            'boletines' => $boletines,
            'generadoEl' => now('America/Bogota'),
        ])->setPaper('letter')->setOption('isFontSubsettingEnabled', true);

        $nombre = $estudianteId
            ? 'boletin-'.$boletines->first()['estudiante']->apellidos.'-'.$periodo->nombre
            : 'boletines-'.$grupo->curso->grado->nombre.'-'.$grupo->nombre.'-'.$periodo->nombre;

        return $pdf->stream(Str::slug($nombre.'-'.$periodo->anio_lectivo).'.pdf');
    }

    public function observaciones(Request $request): View
    {
        $usuario = $request->user();
        abort_if(in_array($usuario->role, self::ROLES_SIN_ACCESO, true), 403);

        $grupos = Grupo::with(['curso.grado'])
            ->when($usuario->role === UserRole::Docente, fn ($q) => $q->where('director_id', $usuario->id))
            ->orderBy('nombre')->get();

        $grupo = $request->query('grupo') ? $grupos->firstWhere('id', (int) $request->query('grupo')) : null;
        $periodo = $request->query('periodo') ? Periodo::find($request->query('periodo')) : null;

        abort_if($request->query('grupo') && ! $grupo, 403);

        $matriculas = collect();
        $registradas = collect();

        if ($grupo && $periodo) {
            $matriculas = (new GeneradorBoletin($grupo, $periodo))->matriculas();
            $registradas = BoletinObservacion::where('periodo_id', $periodo->id)
                ->whereIn('matricula_id', $matriculas->pluck('id'))
                ->get()
                ->keyBy('matricula_id');
        }

        return view('academico.calificaciones.boletin-observaciones', [
            'grupos' => $grupos,
            'periodos' => Periodo::orderByDesc('anio_lectivo')->orderBy('orden')->get(),
            'grupoSeleccionado' => $grupo,
            'periodoSeleccionado' => $periodo,
            'matriculas' => $matriculas,
            'registradas' => $registradas,
        ]);
    }

    public function guardarObservaciones(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        abort_if(in_array($usuario->role, self::ROLES_SIN_ACCESO, true), 403);

        $validated = $request->validate([
            'grupo_id' => ['required', 'exists:grupos,id'],
            'periodo_id' => ['required', 'exists:periodos,id'],
            'comportamiento' => ['nullable', 'array'],
            'comportamiento.*' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'observacion' => ['nullable', 'array'],
            'observacion.*' => ['nullable', 'string', 'max:2000'],
        ], [
            'comportamiento.*.max' => 'La nota de comportamiento debe estar entre 0 y 5.',
            'comportamiento.*.min' => 'La nota de comportamiento debe estar entre 0 y 5.',
        ]);

        $grupo = Grupo::findOrFail($validated['grupo_id']);
        $periodo = Periodo::findOrFail($validated['periodo_id']);

        $this->autorizarDirectorDeGrupo($usuario, $grupo);

        $matriculaIds = (new GeneradorBoletin($grupo, $periodo))->matriculas()->pluck('id');

        foreach ($matriculaIds as $matriculaId) {
            $nota = $validated['comportamiento'][$matriculaId] ?? null;
            $observacion = trim($validated['observacion'][$matriculaId] ?? '');

            if (($nota === null || $nota === '') && $observacion === '') {
                BoletinObservacion::where('matricula_id', $matriculaId)->where('periodo_id', $periodo->id)->delete();

                continue;
            }

            BoletinObservacion::updateOrCreate(
                ['matricula_id' => $matriculaId, 'periodo_id' => $periodo->id],
                [
                    'nota_comportamiento' => $nota === null || $nota === '' ? null : $nota,
                    'observacion' => $observacion ?: null,
                    'registrado_por_id' => $usuario->id,
                ],
            );
        }

        return back()->with('status', 'Observaciones del boletín guardadas.');
    }

    public function consolidados(Request $request): View
    {
        abort_if(in_array($request->user()->role, self::ROLES_SIN_ACCESO, true), 403);

        $grupoId = $request->query('grupo');
        $anio = $request->query('anio', now()->year);

        $grupo = $grupoId ? Grupo::with(['curso.grado'])->find($grupoId) : null;

        $filas = collect();
        $areas = collect();
        $periodos = collect();

        if ($grupo) {
            $periodos = Periodo::where('anio_lectivo', $anio)->orderBy('orden')->get();
            [$filas, $areas] = ReporteNotas::construir($grupo, $anio, $periodos->pluck('id')->all(), promedioPorArea: true);
        }

        return view('academico.calificaciones.consolidados', [
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'grupoSeleccionado' => $grupo,
            'anio' => $anio,
            'periodos' => $periodos,
            'filas' => $filas,
            'areas' => $areas,
            'notaMinima' => ColegioDato::actual()->nota_minima_aprobacion,
        ]);
    }

    private function autorizarDirectorDeGrupo(User $usuario, Grupo $grupo): void
    {
        if ($usuario->role === UserRole::Docente) {
            abort_unless($grupo->director_id === $usuario->id, 403);
        }
    }

    /**
     * Logo reducido como data URI: dompdf no necesita leer del disco y el PDF no carga la imagen original (2500 px).
     */
    private function logoParaPdf(ColegioDato $colegio): ?string
    {
        $ruta = $colegio->logo_path ? storage_path('app/public/'.$colegio->logo_path) : null;

        if (! $ruta || ! is_file($ruta)) {
            return null;
        }

        $original = @imagecreatefromstring(file_get_contents($ruta));

        if (! $original) {
            return null;
        }

        $ancho = 220;
        $alto = (int) round(imagesy($original) * $ancho / imagesx($original));
        $reducida = imagecreatetruecolor($ancho, $alto);
        imagealphablending($reducida, false);
        imagesavealpha($reducida, true);
        imagefill($reducida, 0, 0, imagecolorallocatealpha($reducida, 255, 255, 255, 127));
        imagecopyresampled($reducida, $original, 0, 0, 0, 0, $ancho, $alto, imagesx($original), imagesy($original));

        ob_start();
        imagepng($reducida);

        return 'data:image/png;base64,'.base64_encode(ob_get_clean());
    }
}
