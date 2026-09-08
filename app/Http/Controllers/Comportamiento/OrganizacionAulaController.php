<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\Matricula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizacionAulaController extends Controller
{
    public function index(Request $request): View
    {
        $grupoId = $request->query('grupo');
        $grupo = $grupoId ? Grupo::with(['curso.grado'])->find($grupoId) : null;

        return view('comportamiento.organizacion-aula', [
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'grupoSeleccionado' => $grupo,
            'matriculas' => $grupo
                ? Matricula::with('estudiante')->where('grupo_id', $grupo->id)->where('anio_lectivo', now()->year)->where('estado', 'Activo')->get()->sortBy(fn ($m) => $m->estudiante->apellidos)
                : collect(),
        ]);
    }

    public function actualizarPuesto(Request $request, Matricula $matricula): RedirectResponse
    {
        $validated = $request->validate([
            'puesto' => ['nullable', 'string', 'max:50'],
        ]);

        $matricula->update($validated);

        return back()->with('status', 'Puesto actualizado correctamente.');
    }
}
