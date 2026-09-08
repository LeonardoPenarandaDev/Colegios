<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Citacion;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CitacionController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.citaciones', [
            'citaciones' => Citacion::with('estudiante')->orderByDesc('fecha_citacion')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'motivo' => ['required', 'string'],
            'fecha_citacion' => ['required', 'date'],
            'hora_citacion' => ['nullable', 'date_format:H:i'],
        ]);

        Citacion::create([
            ...$validated,
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Citación registrada correctamente.');
    }

    public function atender(Citacion $citacion): RedirectResponse
    {
        $citacion->update(['atendida' => true]);

        return back()->with('status', 'Citación marcada como atendida.');
    }

    public function destroy(Citacion $citacion): RedirectResponse
    {
        $citacion->delete();

        return back()->with('status', 'Registro eliminado.');
    }

    public function imprimir(Citacion $citacion): View
    {
        return view('comportamiento.citacion-documento', [
            'colegio' => ColegioDato::actual(),
            'citacion' => $citacion->load('estudiante'),
        ]);
    }
}
