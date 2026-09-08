<?php

namespace App\Http\Controllers\Academico\Asignacion;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Horario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HorarioController extends Controller
{
    public function index(): View
    {
        return view('academico.asignacion.horarios', [
            'horarios' => Horario::with(['asignacion.grupo.curso.grado', 'asignacion.area', 'asignacion.docente'])
                ->orderBy('dia_semana')
                ->orderBy('hora_inicio')
                ->get(),
            'asignaciones' => Asignacion::with(['grupo.curso.grado', 'area', 'docente'])->get(),
            'dias' => Horario::DIAS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asignacion_id' => ['required', 'exists:asignaciones,id'],
            'dia_semana' => ['required', 'in:'.implode(',', Horario::DIAS)],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
        ]);

        $asignacion = Asignacion::with('grupo')->findOrFail($validated['asignacion_id']);

        $conflicto = Horario::where('dia_semana', $validated['dia_semana'])
            ->where('hora_inicio', '<', $validated['hora_fin'])
            ->where('hora_fin', '>', $validated['hora_inicio'])
            ->whereHas('asignacion', function ($query) use ($asignacion) {
                $query->where('grupo_id', $asignacion->grupo_id)
                    ->orWhere('docente_id', $asignacion->docente_id);
            })
            ->exists();

        if ($conflicto) {
            return back()
                ->withErrors(['hora_inicio' => 'Ya existe una clase en ese horario para el grupo o el docente.'])
                ->withInput();
        }

        Horario::create($validated);

        return back()->with('status', 'Horario guardado correctamente.');
    }

    public function destroy(Horario $horario): RedirectResponse
    {
        $horario->delete();

        return back()->with('status', 'Horario eliminado.');
    }
}
