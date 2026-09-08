<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\CategoriaGasto;
use App\Models\OrdenCompra;
use App\Models\Proveedor;
use App\Models\Requisicion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrdenCompraController extends Controller
{
    public function index(): View
    {
        return view('financiero.egresos.ordenes', [
            'ordenes' => OrdenCompra::with(['proveedor', 'categoriaGasto', 'requisicion'])->latest('fecha')->get(),
            'proveedores' => Proveedor::where('activo', true)->orderBy('nombre')->get(),
            'categorias' => CategoriaGasto::orderBy('nombre')->get(),
            'requisiciones' => Requisicion::where('estado', 'Aprobada')->orderByDesc('fecha')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'proveedor_id' => ['required', 'exists:proveedores,id'],
            'categoria_gasto_id' => ['required', 'exists:categorias_gasto,id'],
            'requisicion_id' => ['nullable', 'exists:requisiciones,id'],
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string'],
            'valor' => ['required', 'numeric', 'min:0'],
        ]);

        OrdenCompra::create($validated);

        return back()->with('status', 'Orden de compra generada correctamente.');
    }

    public function actualizarEstado(Request $request, OrdenCompra $orden): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', OrdenCompra::ESTADOS)],
        ]);

        $orden->update($validated);

        return back()->with('status', 'Estado actualizado.');
    }

    public function destroy(OrdenCompra $orden): RedirectResponse
    {
        $orden->delete();

        return back()->with('status', 'Orden de compra eliminada.');
    }
}
