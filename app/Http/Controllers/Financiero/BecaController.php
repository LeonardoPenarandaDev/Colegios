<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\Beca;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BecaController extends Controller
{
    public function index(): View
    {
        return view('financiero.ingresos.becados', [
            'becas' => Beca::with('estudiante')->latest()->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'porcentaje' => ['required', 'integer', 'min:1', 'max:100'],
            'motivo' => ['nullable', 'string', 'max:255'],
        ]);

        Beca::create($validated);

        return back()->with('status', 'Beca registrada correctamente.');
    }

    public function toggle(Beca $beca): RedirectResponse
    {
        $beca->update(['activa' => ! $beca->activa]);

        return back()->with('status', 'Beca actualizada.');
    }

    public function destroy(Beca $beca): RedirectResponse
    {
        $beca->delete();

        return back()->with('status', 'Beca eliminada.');
    }
}
