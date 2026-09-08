<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\CategoriaGasto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriaGastoController extends Controller
{
    public function index(): View
    {
        return view('financiero.egresos.configuracion', [
            'categorias' => CategoriaGasto::orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        CategoriaGasto::create($validated);

        return back()->with('status', 'Categoría de gasto guardada correctamente.');
    }

    public function destroy(CategoriaGasto $categoria): RedirectResponse
    {
        $categoria->delete();

        return back()->with('status', 'Categoría eliminada.');
    }
}
