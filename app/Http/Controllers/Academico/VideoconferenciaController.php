<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use App\Models\Videoconferencia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoconferenciaController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.recursos.videoconferencias', [
            'videoconferencias' => Videoconferencia::with(['asignacion.grupo.curso.grado', 'asignacion.area'])
                ->orderBy('fecha_hora')
                ->get(),
            'asignaciones' => Asignacion::with(['grupo.curso.grado', 'area', 'docente'])->get(),
            'editando' => $request->filled('editar') ? Videoconferencia::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:videoconferencias,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'fecha_hora' => ['required', 'date'],
            'enlace' => ['required', 'url', 'max:255'],
            'asignacion_id' => ['nullable', 'exists:asignaciones,id'],
        ]);

        Videoconferencia::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Videoconferencia guardada correctamente.');
    }

    public function destroy(Videoconferencia $videoconferencia): RedirectResponse
    {
        $videoconferencia->delete();

        return back()->with('status', 'Videoconferencia eliminada.');
    }
}
