<?php

namespace App\Http\Controllers\Sgc;

use App\Http\Controllers\Controller;
use App\Models\Sugerencia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SugerenciaController extends Controller
{
    public function index(): View
    {
        return view('sgc.sugerencias', [
            'sugerencias' => Sugerencia::orderByDesc('fecha')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tipo' => ['required', 'in:'.implode(',', Sugerencia::TIPOS)],
            'nombre_sugerente' => ['nullable', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string'],
        ]);

        Sugerencia::create($validated);

        return back()->with('status', 'Sugerencia registrada correctamente.');
    }

    public function actualizarEstado(Request $request, Sugerencia $sugerencia): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', Sugerencia::ESTADOS)],
            'respuesta' => ['nullable', 'string'],
        ]);

        $sugerencia->update($validated);

        return back()->with('status', 'Sugerencia actualizada.');
    }

    public function destroy(Sugerencia $sugerencia): RedirectResponse
    {
        $sugerencia->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
