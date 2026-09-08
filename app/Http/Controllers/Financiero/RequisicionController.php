<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\Requisicion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequisicionController extends Controller
{
    public function index(): View
    {
        return view('financiero.egresos.requisiciones', [
            'requisiciones' => Requisicion::latest('fecha')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'solicitante' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string'],
            'valor_estimado' => ['nullable', 'numeric', 'min:0'],
        ]);

        Requisicion::create($validated);

        return back()->with('status', 'Requisición registrada correctamente.');
    }

    public function actualizarEstado(Request $request, Requisicion $requisicion): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', Requisicion::ESTADOS)],
        ]);

        $requisicion->update($validated);

        return back()->with('status', 'Estado actualizado.');
    }

    public function destroy(Requisicion $requisicion): RedirectResponse
    {
        $requisicion->delete();

        return back()->with('status', 'Requisición eliminada.');
    }
}
