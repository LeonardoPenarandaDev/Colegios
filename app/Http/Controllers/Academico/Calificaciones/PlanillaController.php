<?php

namespace App\Http\Controllers\Academico\Calificaciones;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Calificacion;
use App\Models\Matricula;
use App\Models\Periodo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanillaController extends Controller
{
    public function index(Request $request): View
    {
        $asignacionId = $request->query('asignacion');
        $periodoId = $request->query('periodo');

        $asignacion = $asignacionId ? Asignacion::with(['grupo.curso.grado', 'area', 'docente'])->find($asignacionId) : null;
        $periodo = $periodoId ? Periodo::find($periodoId) : null;

        if ($asignacion && $request->user()->role === UserRole::Docente && $asignacion->docente_id !== $request->user()->id) {
            abort(403);
        }

        $matriculas = collect();
        $calificacionesPorMatricula = collect();

        if ($asignacion && $periodo) {
            $matriculas = Matricula::with('estudiante')
                ->where('grupo_id', $asignacion->grupo_id)
                ->where('anio_lectivo', $periodo->anio_lectivo)
                ->where('estado', 'Activo')
                ->get()
                ->sortBy(fn ($m) => $m->estudiante->apellidos);

            $calificacionesPorMatricula = Calificacion::where('asignacion_id', $asignacion->id)
                ->where('periodo_id', $periodo->id)
                ->whereIn('matricula_id', $matriculas->pluck('id'))
                ->get()
                ->keyBy('matricula_id');
        }

        return view('academico.calificaciones.planillas', [
            'asignaciones' => Asignacion::with(['grupo.curso.grado', 'area', 'docente'])
                ->when($request->user()->role === UserRole::Docente, fn ($q) => $q->where('docente_id', $request->user()->id))
                ->get(),
            'periodos' => Periodo::orderByDesc('anio_lectivo')->orderBy('orden')->get(),
            'asignacionSeleccionada' => $asignacion,
            'periodoSeleccionado' => $periodo,
            'matriculas' => $matriculas,
            'calificaciones' => $calificacionesPorMatricula,
            'notaMinima' => \App\Models\ColegioDato::actual()->nota_minima_aprobacion,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asignacion_id' => ['required', 'exists:asignaciones,id'],
            'periodo_id' => ['required', 'exists:periodos,id'],
            'notas' => ['required', 'array'],
            'notas.*' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'observaciones' => ['nullable', 'array'],
            'observaciones.*' => ['nullable', 'string'],
        ]);

        $periodo = Periodo::findOrFail($validated['periodo_id']);
        $asignacion = Asignacion::findOrFail($validated['asignacion_id']);

        if ($request->user()->role === UserRole::Docente && $asignacion->docente_id !== $request->user()->id) {
            abort(403);
        }

        if (! $periodo->abierto) {
            return back()->withErrors(['periodo_id' => 'Este período está cerrado. Habilítalo antes de registrar notas.']);
        }

        foreach ($validated['notas'] as $matriculaId => $valor) {
            if ($valor === null || $valor === '') {
                continue;
            }

            Calificacion::updateOrCreate(
                [
                    'matricula_id' => $matriculaId,
                    'asignacion_id' => $validated['asignacion_id'],
                    'periodo_id' => $validated['periodo_id'],
                ],
                [
                    'valor' => $valor,
                    'observacion' => $validated['observaciones'][$matriculaId] ?? null,
                ]
            );
        }

        return redirect()
            ->route('academico.calificaciones.planillas.index', [
                'asignacion' => $validated['asignacion_id'],
                'periodo' => $validated['periodo_id'],
            ])
            ->with('status', 'Planilla guardada correctamente.');
    }
}
