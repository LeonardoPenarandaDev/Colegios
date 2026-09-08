<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\Matricula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReubicarController extends Controller
{
    public function index(): View
    {
        return view('administrativo.estudiante.reubicar', [
            'matriculas' => Matricula::with(['estudiante', 'grupo.curso.grado', 'grupo.curso.sede', 'grupo.curso.jornada'])
                ->where('anio_lectivo', now()->year)
                ->where('estado', 'Activo')
                ->get(),
            'grupos' => Grupo::with(['curso.grado', 'curso.sede', 'curso.jornada'])->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, Matricula $matricula): RedirectResponse
    {
        $validated = $request->validate([
            'grupo_id' => ['required', 'exists:grupos,id'],
        ]);

        $matricula->update($validated);

        return back()->with('status', 'Estudiante reubicado correctamente.');
    }
}
