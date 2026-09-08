<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\CentroInteres;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CentroInteresController extends Controller
{
    public function index(Request $request): View
    {
        return view('administrativo.estudiante.centros-interes', [
            'centros' => CentroInteres::withCount('estudiantes')->orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? CentroInteres::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:centros_interes,id'],
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        CentroInteres::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Centro de interés guardado correctamente.');
    }

    public function destroy(CentroInteres $centro): RedirectResponse
    {
        $centro->delete();

        return back()->with('status', 'Centro de interés eliminado.');
    }
}
