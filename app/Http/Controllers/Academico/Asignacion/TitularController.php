<?php

namespace App\Http\Controllers\Academico\Asignacion;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TitularController extends Controller
{
    public function index(): View
    {
        return view('academico.asignacion.titulares', [
            'grupos' => Grupo::with(['curso.grado', 'curso.sede', 'curso.jornada', 'director'])->orderBy('nombre')->get(),
            'docentes' => User::where('role', UserRole::Docente)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Grupo $grupo): RedirectResponse
    {
        $validated = $request->validate([
            'director_id' => ['nullable', 'exists:users,id'],
        ]);

        $grupo->update($validated);

        return back()->with('status', 'Titular actualizado correctamente.');
    }
}
