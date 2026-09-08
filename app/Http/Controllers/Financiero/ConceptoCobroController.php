<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\ConceptoCobro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConceptoCobroController extends Controller
{
    public function index(): View
    {
        return view('financiero.ingresos.configuracion', [
            'conceptos' => ConceptoCobro::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'periodicidad' => ['required', 'in:'.implode(',', ConceptoCobro::PERIODICIDADES)],
            'valor' => ['required', 'numeric', 'min:0'],
        ]);

        ConceptoCobro::create($validated);

        return back()->with('status', 'Concepto de cobro guardado correctamente.');
    }

    public function toggle(ConceptoCobro $concepto): RedirectResponse
    {
        $concepto->update(['activo' => ! $concepto->activo]);

        return back()->with('status', 'Concepto actualizado.');
    }

    public function destroy(ConceptoCobro $concepto): RedirectResponse
    {
        $concepto->delete();

        return back()->with('status', 'Concepto eliminado.');
    }
}
