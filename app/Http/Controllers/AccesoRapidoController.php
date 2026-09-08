<?php

namespace App\Http\Controllers;

use App\Models\AccesoRapido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccesoRapidoController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $validated = $request->validate([
            'icono' => ['required', 'string', 'max:10'],
            'etiqueta' => ['required', 'string', 'max:255'],
            'href' => ['required', 'string', 'max:255'],
            'orden' => ['nullable', 'integer', 'min:0'],
        ]);

        AccesoRapido::create($validated);

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Acceso rápido guardado correctamente.');
    }

    public function update(Request $request, AccesoRapido $accesoRapido): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $validated = $request->validate([
            'icono' => ['required', 'string', 'max:10'],
            'etiqueta' => ['required', 'string', 'max:255'],
            'href' => ['required', 'string', 'max:255'],
            'orden' => ['nullable', 'integer', 'min:0'],
        ]);

        $accesoRapido->update($validated);

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Acceso rápido actualizado correctamente.');
    }

    public function destroy(Request $request, AccesoRapido $accesoRapido): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $accesoRapido->delete();

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Acceso rápido eliminado.');
    }
}
