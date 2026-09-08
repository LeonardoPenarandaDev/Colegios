<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\Devolucion;
use App\Models\OrdenCompra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DevolucionController extends Controller
{
    public function index(): View
    {
        return view('financiero.egresos.devoluciones', [
            'devoluciones' => Devolucion::with('ordenCompra.proveedor')->latest('fecha')->get(),
            'ordenes' => OrdenCompra::with('proveedor')->where('estado', 'Recibida')->orderByDesc('fecha')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'orden_compra_id' => ['required', 'exists:ordenes_compra,id'],
            'fecha' => ['required', 'date'],
            'motivo' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'numeric', 'min:0'],
        ]);

        Devolucion::create($validated);

        return back()->with('status', 'Devolución registrada correctamente.');
    }

    public function destroy(Devolucion $devolucion): RedirectResponse
    {
        $devolucion->delete();

        return back()->with('status', 'Devolución eliminada.');
    }
}
