<?php

namespace App\Http\Controllers\Acudiente;

use App\Http\Controllers\Controller;
use App\Models\Desempeno;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicoController extends Controller
{
    use ResuelveHijoSeleccionado;

    public function horario(Request $request): View
    {
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);
        $matricula = $hijo->matriculaVigente();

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

        return view('acudiente.horario', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
            'matricula' => $matricula,
            'asignaciones' => $asignaciones,
            'horarios' => $horarios,
            'dias' => \App\Models\Horario::DIAS,
        ]);
    }

    public function calificaciones(Request $request): View
    {
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);

        $anio = (int) $request->query('anio', now()->year);
        $periodoId = $request->query('periodo');

        $matricula = $hijo->matriculas()->where('anio_lectivo', $anio)->first();
        $periodos = Periodo::where('anio_lectivo', $anio)->orderBy('orden')->get();
        $periodo = $periodoId ? $periodos->firstWhere('id', (int) $periodoId) : null;

        $fila = null;
        $areas = collect();
        $filaConsolidada = null;

        if ($matricula && $periodo) {
            [$filas, $areas] = ReporteNotas::construir($matricula->grupo, $anio, [$periodo->id]);
            $fila = $filas->first(fn ($f) => $f['estudiante']->id === $hijo->id);
        }

        if ($matricula && $periodos->isNotEmpty()) {
            [$filasConsolidado, $areasConsolidado] = ReporteNotas::construir($matricula->grupo, $anio, $periodos->pluck('id')->all(), promedioPorArea: true);
            $filaConsolidada = $filasConsolidado->first(fn ($f) => $f['estudiante']->id === $hijo->id);
            $areas = $areasConsolidado;
        }

        return view('acudiente.calificaciones', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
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
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);
        $matricula = $hijo->matriculaVigente();

        $desempenos = collect();

        if ($matricula) {
            $areaIds = $matricula->grupo->asignaciones()->pluck('area_id');

            $desempenos = Desempeno::with(['area', 'periodo'])
                ->where('grado_id', $matricula->grupo->curso->grado_id)
                ->whereIn('area_id', $areaIds)
                ->whereIn('periodo_id', Periodo::where('anio_lectivo', now()->year)->pluck('id'))
                ->get();
        }

        return view('acudiente.desempenos', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
            'matricula' => $matricula,
            'desempenos' => $desempenos,
        ]);
    }
}
