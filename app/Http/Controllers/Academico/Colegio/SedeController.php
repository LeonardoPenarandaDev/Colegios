<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\Sede;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SedeController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.colegio.sedes', [
            'sedes' => Sede::orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? Sede::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:sedes,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'principal' => ['nullable', 'boolean'],
        ]);

        $validated['principal'] = $request->boolean('principal');

        Sede::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Sede guardada correctamente.');
    }

    public function destroy(Sede $sede): RedirectResponse
    {
        $sede->delete();

        return back()->with('status', 'Sede eliminada.');
    }
}
