<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Remision;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RemisionController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.remisiones', [
            'remisiones' => Remision::with(['estudiante', 'remitidoPor'])->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'motivo' => ['required', 'string'],
        ]);

        Remision::create([
            ...$validated,
            'remitido_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Remisión registrada correctamente.');
    }

    public function atender(Request $request, Remision $remision): RedirectResponse
    {
        $validated = $request->validate([
            'observaciones_atencion' => ['required', 'string'],
        ]);

        $remision->update([
            'atendida' => true,
            'fecha_atencion' => now()->format('Y-m-d'),
            'observaciones_atencion' => $validated['observaciones_atencion'],
        ]);

        return back()->with('status', 'Remisión marcada como atendida.');
    }

    public function destroy(Remision $remision): RedirectResponse
    {
        $remision->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
