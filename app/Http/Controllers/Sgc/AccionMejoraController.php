<?php

namespace App\Http\Controllers\Sgc;

use App\Http\Controllers\Controller;
use App\Models\AccionMejora;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccionMejoraController extends Controller
{
    public function index(): View
    {
        return view('sgc.acciones', [
            'acciones' => AccionMejora::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tipo' => ['required', 'in:'.implode(',', AccionMejora::TIPOS)],
            'hallazgo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string'],
            'responsable' => ['nullable', 'string', 'max:255'],
            'fecha_compromiso' => ['nullable', 'date'],
        ]);

        AccionMejora::create($validated);

        return back()->with('status', 'Acción registrada correctamente.');
    }

    public function actualizarEstado(Request $request, AccionMejora $accion): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', AccionMejora::ESTADOS)],
        ]);

        $accion->update($validated);

        return back()->with('status', 'Estado actualizado.');
    }

    public function destroy(AccionMejora $accion): RedirectResponse
    {
        $accion->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
