<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\SeguimientoAcademico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeguimientoAcademicoController extends Controller
{
    public function index(string $tipo): View
    {
        abort_unless(array_key_exists($tipo, SeguimientoAcademico::TIPOS), 404);

        $label = SeguimientoAcademico::TIPOS[$tipo];

        return view('academico.seguimiento', [
            'tipoSlug' => $tipo,
            'tipoLabel' => $label,
            'seguimientos' => SeguimientoAcademico::with('estudiante')->where('tipo', $label)->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request, string $tipo): RedirectResponse
    {
        abort_unless(array_key_exists($tipo, SeguimientoAcademico::TIPOS), 404);

        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string'],
        ]);

        SeguimientoAcademico::create([...$validated, 'tipo' => SeguimientoAcademico::TIPOS[$tipo]]);

        return back()->with('status', 'Registro guardado correctamente.');
    }

    public function destroy(SeguimientoAcademico $seguimiento): RedirectResponse
    {
        $seguimiento->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
