<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Grupo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GrupoController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.colegio.grupos', [
            'grupos' => Grupo::with(['curso.grado', 'curso.sede', 'curso.jornada', 'director'])
                ->orderBy('nombre')
                ->get(),
            'cursos' => Curso::with(['grado', 'sede', 'jornada'])->orderByDesc('anio_lectivo')->get(),
            'docentes' => User::where('role', UserRole::Docente)->orderBy('name')->get(),
            'editando' => $request->filled('editar') ? Grupo::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:grupos,id'],
            'curso_id' => ['required', 'exists:cursos,id'],
            'nombre' => [
                'required', 'string', 'max:255',
                Rule::unique('grupos')
                    ->where('curso_id', $request->input('curso_id'))
                    ->ignore($request->input('id')),
            ],
            'director_id' => ['nullable', 'exists:users,id'],
            'cupo_maximo' => ['nullable', 'integer', 'min:1'],
        ], [
            'nombre.unique' => 'Ya existe un grupo con ese nombre para el curso seleccionado.',
        ]);

        Grupo::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Grupo guardado correctamente.');
    }

    public function destroy(Grupo $grupo): RedirectResponse
    {
        $grupo->delete();

        return back()->with('status', 'Grupo eliminado.');
    }
}
