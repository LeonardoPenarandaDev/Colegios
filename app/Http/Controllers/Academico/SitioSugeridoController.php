<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\SitioSugerido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SitioSugeridoController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.recursos.sitios-sugeridos', [
            'sitios' => SitioSugerido::with('area')->orderBy('titulo')->get(),
            'areas' => Area::orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? SitioSugerido::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:sitios_sugeridos,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'area_id' => ['nullable', 'exists:areas,id'],
        ]);

        SitioSugerido::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Sitio sugerido guardado correctamente.');
    }

    public function destroy(SitioSugerido $sitio): RedirectResponse
    {
        $sitio->delete();

        return back()->with('status', 'Sitio sugerido eliminado.');
    }
}
