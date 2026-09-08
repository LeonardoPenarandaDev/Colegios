<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Enfermeria;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnfermeriaController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.enfermeria', [
            'visitas' => Enfermeria::with('estudiante')->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'motivo' => ['required', 'string', 'max:255'],
            'atencion_brindada' => ['nullable', 'string'],
            'remitido_a_casa' => ['nullable', 'boolean'],
        ]);

        $validated['remitido_a_casa'] = $request->boolean('remitido_a_casa');

        Enfermeria::create($validated);

        return back()->with('status', 'Visita registrada correctamente.');
    }

    public function destroy(Enfermeria $visita): RedirectResponse
    {
        $visita->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
