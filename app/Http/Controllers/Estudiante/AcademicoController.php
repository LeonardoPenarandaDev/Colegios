<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Desempeno;
use App\Models\Estudiante;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicoController extends Controller
{
    private function estudianteActual(Request $request): Estudiante
    {
        $estudiante = Estudiante::where('user_id', $request->user()->id)->first();

        abort_unless($estudiante, 404, 'No se encontró un estudiante vinculado a esta cuenta.');

        return $estudiante;
    }

    public function horario(Request $request): View
    {
        $estudiante = $this->estudianteActual($request);
        $matricula = $estudiante->matriculaVigente();

        $horarios = collect();
        $asignaciones = collect();

        if ($matricula) {
            $asignaciones = $matricula->grupo->asignaciones()->with(['area', 'docente', 'horarios'])->get();

            $horarios = $asignaciones
                ->flatMap(fn ($asignacion) => $asignacion->horarios->map(fn ($h) => [
                    'dia' => $h->dia_semana,
                    'hora_inicio' => $h->hora_inicio,
                    'hora_fin' => $h->hora_fin,
                    'area' => $asignacion->area->nombre,
                    'docente' => $asignacion->docente->name,
                ]))
                ->sortBy('hora_inicio')
                ->groupBy('dia');
        }

        return view('estudiante.horario', [
            'matricula' => $matricula,
            'asignaciones' => $asignaciones,
            'horarios' => $horarios,
            'dias' => \App\Models\Horario::DIAS,
        ]);
    }

    public function calificaciones(Request $request): View
    {
        $estudiante = $this->estudianteActual($request);
        $anio = (int) $request->query('anio', now()->year);
        $periodoId = $request->query('periodo');

        $matricula = $estudiante->matriculas()->where('anio_lectivo', $anio)->first();
        $periodos = Periodo::where('anio_lectivo', $anio)->orderBy('orden')->get();
        $periodo = $periodoId ? $periodos->firstWhere('id', (int) $periodoId) : null;

        $fila = null;
        $areas = collect();
        $filaConsolidada = null;

        if ($matricula && $periodo) {
            [$filas, $areas] = ReporteNotas::construir($matricula->grupo, $anio, [$periodo->id]);
            $fila = $filas->first(fn ($f) => $f['estudiante']->id === $estudiante->id);
        }

        if ($matricula && $periodos->isNotEmpty()) {
            [$filasConsolidado, $areasConsolidado] = ReporteNotas::construir($matricula->grupo, $anio, $periodos->pluck('id')->all(), promedioPorArea: true);
            $filaConsolidada = $filasConsolidado->first(fn ($f) => $f['estudiante']->id === $estudiante->id);
            $areas = $areasConsolidado;
        }

        return view('estudiante.calificaciones', [
            'anio' => $anio,
            'periodos' => $periodos,
            'periodoSeleccionado' => $periodo,
            'matricula' => $matricula,
            'areas' => $areas,
            'fila' => $fila,
            'filaConsolidada' => $filaConsolidada,
        ]);
    }

    public function desempenos(Request $request): View
    {
        $estudiante = $this->estudianteActual($request);
        $matricula = $estudiante->matriculaVigente();

        $desempenos = collect();

        if ($matricula) {
            $areaIds = $matricula->grupo->asignaciones()->pluck('area_id');

            $desempenos = Desempeno::with(['area', 'periodo'])
                ->where('grado_id', $matricula->grupo->curso->grado_id)
                ->whereIn('area_id', $areaIds)
                ->whereIn('periodo_id', Periodo::where('anio_lectivo', now()->year)->pluck('id'))
                ->get();
        }

        return view('estudiante.desempenos', [
            'matricula' => $matricula,
            'desempenos' => $desempenos,
        ]);
    }
}
