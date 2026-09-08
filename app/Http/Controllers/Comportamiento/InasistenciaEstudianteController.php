<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\InasistenciaEstudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InasistenciaEstudianteController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.inasistencias-estudiantes', [
            'inasistencias' => InasistenciaEstudiante::with('estudiante')->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
        ]);

        InasistenciaEstudiante::create($validated);

        return back()->with('status', 'Inasistencia registrada correctamente.');
    }

    public function justificar(Request $request, InasistenciaEstudiante $inasistencia): RedirectResponse
    {
        $validated = $request->validate([
            'motivo_justificacion' => ['required', 'string'],
        ]);

        $inasistencia->update([
            'justificada' => true,
            'motivo_justificacion' => $validated['motivo_justificacion'],
        ]);

        return back()->with('status', 'Inasistencia justificada correctamente.');
    }

    public function destroy(InasistenciaEstudiante $inasistencia): RedirectResponse
    {
        $inasistencia->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
