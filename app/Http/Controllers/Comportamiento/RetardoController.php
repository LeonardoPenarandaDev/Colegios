<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Retardo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RetardoController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.retardos', [
            'retardos' => Retardo::with('estudiante')->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'hora_llegada' => ['nullable', 'date_format:H:i'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        Retardo::create($validated);

        return back()->with('status', 'Retardo registrado correctamente.');
    }

    public function destroy(Retardo $retardo): RedirectResponse
    {
        $retardo->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
