<?php

namespace App\Http\Controllers\Academico\Calificaciones;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Calificacion;
use App\Models\ColegioDato;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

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
        $bloqueado = false;

        if ($grupo && $periodo) {
            $bloqueado = $modo === 'generar' && ! $periodo->boletin_habilitado;

            if (! $bloqueado) {
                [$filas, $areas] = ReporteNotas::construir($grupo, $periodo->anio_lectivo, [$periodo->id]);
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
            'notaMinima' => ColegioDato::actual()->nota_minima_aprobacion,
        ]);
    }

    public function imprimir(Request $request): View
    {
        abort_if(in_array($request->user()->role, self::ROLES_SIN_ACCESO, true), 403);

        $grupo = Grupo::with(['curso.grado'])->findOrFail($request->query('grupo'));
        $periodo = Periodo::findOrFail($request->query('periodo'));

        abort_unless($periodo->boletin_habilitado, 403, 'Los boletines de este período no están habilitados.');

        if ($request->user()->role === UserRole::Docente && ! $grupo->asignaciones()->where('docente_id', $request->user()->id)->exists()) {
            abort(403);
        }

        $matricula = Matricula::with('estudiante')
            ->where('grupo_id', $grupo->id)
            ->where('estudiante_id', $request->query('estudiante'))
            ->where('anio_lectivo', $periodo->anio_lectivo)
            ->firstOrFail();

        $asignaciones = $grupo->asignaciones()->with(['area', 'docente'])->get();
        $calificaciones = Calificacion::where('matricula_id', $matricula->id)
            ->where('periodo_id', $periodo->id)
            ->get()
            ->keyBy('asignacion_id');

        $filasAreas = $asignaciones->map(function ($asignacion) use ($calificaciones) {
            $calificacion = $calificaciones->get($asignacion->id);

            return [
                'area' => $asignacion->area->nombre,
                'docente' => $asignacion->docente->name,
                'nota' => $calificacion?->valor,
                'observacion' => $calificacion?->observacion,
            ];
        })->sortBy('area')->values();

        $notasValidas = $filasAreas->pluck('nota')->filter(fn ($v) => $v !== null);

        return view('academico.calificaciones.boletin-individual', [
            'colegio' => ColegioDato::actual(),
            'estudiante' => $matricula->estudiante,
            'matricula' => $matricula,
            'grupo' => $grupo,
            'periodo' => $periodo,
            'filasAreas' => $filasAreas,
            'promedio' => $notasValidas->isNotEmpty() ? round($notasValidas->avg(), 1) : null,
            'notaMinima' => ColegioDato::actual()->nota_minima_aprobacion,
        ]);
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
}
