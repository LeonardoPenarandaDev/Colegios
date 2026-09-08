<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AreaController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.colegio.areas', [
            'areas' => Area::orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? Area::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:areas,id'],
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        Area::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Área guardada correctamente.');
    }

    public function destroy(Area $area): RedirectResponse
    {
        $area->delete();

        return back()->with('status', 'Área eliminada.');
    }
}
