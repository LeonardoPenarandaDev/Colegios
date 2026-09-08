<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Compromiso;
use App\Models\Grupo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompromisoController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.recursos.compromisos', [
            'compromisos' => Compromiso::with(['responsable', 'grupo.curso.grado'])->orderBy('fecha')->get(),
            'usuarios' => User::orderBy('name')->get(),
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'estados' => Compromiso::ESTADOS,
            'editando' => $request->filled('editar') ? Compromiso::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:compromisos,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'fecha' => ['required', 'date'],
            'responsable_id' => ['nullable', 'exists:users,id'],
            'grupo_id' => ['nullable', 'exists:grupos,id'],
            'estado' => ['required', 'in:'.implode(',', Compromiso::ESTADOS)],
        ]);

        Compromiso::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Compromiso guardado correctamente.');
    }

    public function destroy(Compromiso $compromiso): RedirectResponse
    {
        $compromiso->delete();

        return back()->with('status', 'Compromiso eliminado.');
    }
}
