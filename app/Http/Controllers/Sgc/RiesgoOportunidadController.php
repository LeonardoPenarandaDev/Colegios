<?php

namespace App\Http\Controllers\Sgc;

use App\Http\Controllers\Controller;
use App\Models\RiesgoOportunidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiesgoOportunidadController extends Controller
{
    public function index(): View
    {
        return view('sgc.riesgos', [
            'riesgos' => RiesgoOportunidad::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tipo' => ['required', 'in:'.implode(',', RiesgoOportunidad::TIPOS)],
            'proceso' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'impacto' => ['required', 'in:'.implode(',', RiesgoOportunidad::IMPACTOS)],
            'probabilidad' => ['required', 'in:'.implode(',', RiesgoOportunidad::PROBABILIDADES)],
            'acciones_mitigacion' => ['nullable', 'string'],
        ]);

        RiesgoOportunidad::create($validated);

        return back()->with('status', 'Registro guardado correctamente.');
    }

    public function actualizarEstado(Request $request, RiesgoOportunidad $riesgo): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', RiesgoOportunidad::ESTADOS)],
        ]);

        $riesgo->update($validated);

        return back()->with('status', 'Estado actualizado.');
    }

    public function destroy(RiesgoOportunidad $riesgo): RedirectResponse
    {
        $riesgo->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
