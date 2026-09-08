<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(): View
    {
        return view('financiero.egresos.proveedores', [
            'proveedores' => Proveedor::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'nit' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'contacto' => ['nullable', 'string', 'max:255'],
        ]);

        Proveedor::create($validated);

        return back()->with('status', 'Proveedor guardado correctamente.');
    }

    public function toggle(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update(['activo' => ! $proveedor->activo]);

        return back()->with('status', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->delete();

        return back()->with('status', 'Proveedor eliminado.');
    }
}
