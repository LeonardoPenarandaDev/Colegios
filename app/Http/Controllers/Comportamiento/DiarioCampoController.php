<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\DiarioCampo;
use App\Models\Grupo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiarioCampoController extends Controller
{
    public function index(Request $request): View
    {
        $docenteId = $request->user()->role->value === 'docente' ? $request->user()->id : null;

        return view('comportamiento.diario-campo', [
            'entradas' => DiarioCampo::with(['docente', 'grupo.curso.grado'])
                ->when($docenteId, fn ($q) => $q->where('docente_id', $docenteId))
                ->orderByDesc('fecha')
                ->get(),
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'grupo_id' => ['required', 'exists:grupos,id'],
            'fecha' => ['required', 'date'],
            'contenido' => ['required', 'string'],
        ]);

        DiarioCampo::create([
            ...$validated,
            'docente_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Entrada registrada correctamente.');
    }

    public function destroy(DiarioCampo $entrada): RedirectResponse
    {
        $entrada->delete();

        return back()->with('status', 'Entrada eliminada.');
    }
}
