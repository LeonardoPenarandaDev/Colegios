<?php

namespace App\Http\Controllers;

use App\Models\Aviso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AvisoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'mensaje' => ['required', 'string', 'max:255'],
            'color' => ['required', 'in:'.implode(',', array_keys(Aviso::COLORES))],
            'orden' => ['nullable', 'integer', 'min:0'],
        ]);

        Aviso::create($validated);

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Aviso guardado correctamente.');
    }

    public function update(Request $request, Aviso $aviso): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'mensaje' => ['required', 'string', 'max:255'],
            'color' => ['required', 'in:'.implode(',', array_keys(Aviso::COLORES))],
            'orden' => ['nullable', 'integer', 'min:0'],
        ]);

        $aviso->update($validated);

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Aviso actualizado correctamente.');
    }

    public function destroy(Request $request, Aviso $aviso): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $aviso->delete();

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Aviso eliminado.');
    }
}
