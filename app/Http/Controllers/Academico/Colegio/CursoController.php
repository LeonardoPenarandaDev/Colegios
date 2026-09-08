<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Grado;
use App\Models\Jornada;
use App\Models\Sede;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CursoController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.colegio.cursos', [
            'cursos' => Curso::with(['grado', 'sede', 'jornada'])
                ->orderByDesc('anio_lectivo')
                ->get(),
            'grados' => Grado::orderBy('orden')->get(),
            'sedes' => Sede::orderBy('nombre')->get(),
            'jornadas' => Jornada::orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? Curso::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:cursos,id'],
            'grado_id' => [
                'required', 'exists:grados,id',
                Rule::unique('cursos')
                    ->where('sede_id', $request->input('sede_id'))
                    ->where('jornada_id', $request->input('jornada_id'))
                    ->where('anio_lectivo', $request->input('anio_lectivo'))
                    ->ignore($request->input('id')),
            ],
            'sede_id' => ['required', 'exists:sedes,id'],
            'jornada_id' => ['required', 'exists:jornadas,id'],
            'anio_lectivo' => ['required', 'integer', 'min:2000', 'max:2100'],
        ], [
            'grado_id.unique' => 'Ya existe un curso con esa combinación de grado, sede, jornada y año.',
        ]);

        Curso::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Curso guardado correctamente.');
    }

    public function destroy(Curso $curso): RedirectResponse
    {
        $curso->delete();

        return back()->with('status', 'Curso eliminado.');
    }
}
