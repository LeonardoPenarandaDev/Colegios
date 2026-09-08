<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Grupo;
use App\Models\Matricula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MatriculaController extends Controller
{
    private function anioParaCategoria(string $categoria): ?int
    {
        return match ($categoria) {
            'actual' => (int) now()->year,
            'proximo' => (int) now()->year + 1,
            default => null,
        };
    }

    public function index(string $categoria): View
    {
        $anio = $this->anioParaCategoria($categoria);
        abort_if($anio === null, 404);

        return view('administrativo.estudiante.matricula', [
            'categoriaSlug' => $categoria,
            'anio' => $anio,
            'esProximoAnio' => $categoria === 'proximo',
            'matriculas' => Matricula::with(['estudiante', 'grupo.curso.grado', 'grupo.curso.sede', 'grupo.curso.jornada'])
                ->where('anio_lectivo', $anio)
                ->get(),
            'estudiantes' => Estudiante::whereDoesntHave('matriculas', fn ($q) => $q->where('anio_lectivo', $anio))
                ->orderBy('apellidos')
                ->get(),
            'grupos' => Grupo::with(['curso.grado', 'curso.sede', 'curso.jornada'])->orderBy('nombre')->get(),
            'estados' => Matricula::ESTADOS,
        ]);
    }

    public function store(Request $request, string $categoria): RedirectResponse
    {
        $anio = $this->anioParaCategoria($categoria);
        abort_if($anio === null, 404);

        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'grupo_id' => ['required', 'exists:grupos,id'],
            'fecha_matricula' => ['required', 'date'],
        ]);

        Matricula::create([
            ...$validated,
            'anio_lectivo' => $anio,
            'estado' => 'Activo',
        ]);

        return back()->with('status', 'Matrícula registrada correctamente.');
    }

    public function updateEstado(Request $request, Matricula $matricula): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', Matricula::ESTADOS)],
        ]);

        $matricula->update($validated);

        return back()->with('status', 'Estado de matrícula actualizado.');
    }

    public function destroy(Matricula $matricula): RedirectResponse
    {
        $matricula->delete();

        return back()->with('status', 'Matrícula eliminada.');
    }
}
