<?php

namespace App\Http\Controllers\Academico\Asignacion;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Asignacion;
use App\Models\Grupo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AsignacionController extends Controller
{
    public function index(Request $request): View
    {
        $vista = $request->query('vista') === 'docente' ? 'docente' : 'curso';

        $asignaciones = Asignacion::with(['grupo.curso.grado', 'grupo.curso.sede', 'grupo.curso.jornada', 'area', 'docente'])
            ->get();

        return view('academico.asignacion.asignaciones', [
            'vista' => $vista,
            'porCurso' => $asignaciones->groupBy(fn ($a) => $a->grupo->curso->label().' · '.$a->grupo->nombre),
            'porDocente' => $asignaciones->groupBy(fn ($a) => $a->docente->name),
            'grupos' => Grupo::with(['curso.grado', 'curso.sede', 'curso.jornada'])->orderBy('nombre')->get(),
            'areas' => Area::orderBy('nombre')->get(),
            'docentes' => User::where('role', UserRole::Docente)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'grupo_id' => [
                'required', 'exists:grupos,id',
                Rule::unique('asignaciones')->where('area_id', $request->input('area_id')),
            ],
            'area_id' => ['required', 'exists:areas,id'],
            'docente_id' => ['required', 'exists:users,id'],
        ], [
            'grupo_id.unique' => 'Esa área ya tiene un docente asignado en ese grupo.',
        ]);

        Asignacion::create($validated);

        return back()->with('status', 'Asignación guardada correctamente.');
    }

    public function destroy(Asignacion $asignacion): RedirectResponse
    {
        $asignacion->delete();

        return back()->with('status', 'Asignación eliminada.');
    }
}
