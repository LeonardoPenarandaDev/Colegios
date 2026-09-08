<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Disciplina;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisciplinaController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.disciplina', [
            'faltas' => Disciplina::with(['estudiante', 'registradoPor'])->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
            'tipos' => Disciplina::TIPOS_FALTA,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'tipo_falta' => ['required', 'in:'.implode(',', Disciplina::TIPOS_FALTA)],
            'descripcion' => ['required', 'string'],
            'medida_pedagogica' => ['nullable', 'string'],
        ]);

        Disciplina::create([
            ...$validated,
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Falta registrada correctamente.');
    }

    public function destroy(Disciplina $disciplina): RedirectResponse
    {
        $disciplina->delete();

        return back()->with('status', 'Registro eliminado.');
    }

    public function observador(Request $request): View
    {
        $estudianteId = $request->query('estudiante');
        $estudiante = $estudianteId ? Estudiante::with(['matriculas' => fn ($q) => $q->where('anio_lectivo', now()->year)->with('grupo.curso.grado')])->find($estudianteId) : null;

        if ($estudiante) {
            return view('comportamiento.observador', [
                'colegio' => ColegioDato::actual(),
                'estudiante' => $estudiante,
                'matricula' => $estudiante->matriculas->first(),
                'faltas' => Disciplina::where('estudiante_id', $estudiante->id)->orderBy('fecha')->get(),
            ]);
        }

        return view('comportamiento.observador-seleccionar', [
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }
}
