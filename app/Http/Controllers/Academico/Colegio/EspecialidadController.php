<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\Especialidad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EspecialidadController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.colegio.especialidades', [
            'especialidades' => Especialidad::orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? Especialidad::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:especialidades,id'],
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        Especialidad::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Especialidad guardada correctamente.');
    }

    public function destroy(Especialidad $especialidad): RedirectResponse
    {
        $especialidad->delete();

        return back()->with('status', 'Especialidad eliminada.');
    }
}
