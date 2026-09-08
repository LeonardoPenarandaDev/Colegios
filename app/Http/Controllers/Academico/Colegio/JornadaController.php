<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\Jornada;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JornadaController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.colegio.jornadas', [
            'jornadas' => Jornada::orderBy('hora_inicio')->get(),
            'editando' => $request->filled('editar') ? Jornada::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:jornadas,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'hora_inicio' => ['nullable', 'date_format:H:i'],
            'hora_fin' => ['nullable', 'date_format:H:i'],
        ]);

        Jornada::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Jornada guardada correctamente.');
    }

    public function destroy(Jornada $jornada): RedirectResponse
    {
        $jornada->delete();

        return back()->with('status', 'Jornada eliminada.');
    }
}
