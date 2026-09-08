<?php

namespace App\Http\Controllers\Varios;

use App\Http\Controllers\Controller;
use App\Models\Candidato;
use App\Models\Eleccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EleccionController extends Controller
{
    public function index(string $tipo): View
    {
        abort_unless(array_key_exists($tipo, Eleccion::TIPOS), 404);

        $eleccion = Eleccion::firstOrCreate(
            ['tipo' => $tipo, 'anio_lectivo' => now()->year],
            ['estado' => 'Abierta']
        );

        return view('varios.elecciones', [
            'tipoSlug' => $tipo,
            'tipoLabel' => Eleccion::TIPOS[$tipo],
            'eleccion' => $eleccion->load('candidatos'),
        ]);
    }

    public function agregarCandidato(Request $request, string $tipo): RedirectResponse
    {
        abort_unless(array_key_exists($tipo, Eleccion::TIPOS), 404);

        $eleccion = Eleccion::firstOrCreate(
            ['tipo' => $tipo, 'anio_lectivo' => now()->year],
            ['estado' => 'Abierta']
        );

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'propuesta' => ['nullable', 'string', 'max:255'],
        ]);

        $eleccion->candidatos()->create($validated);

        return back()->with('status', 'Candidato agregado correctamente.');
    }

    public function votar(Candidato $candidato): RedirectResponse
    {
        $candidato->increment('votos');

        return back()->with('status', 'Voto registrado.');
    }

    public function eliminarCandidato(Candidato $candidato): RedirectResponse
    {
        $candidato->delete();

        return back()->with('status', 'Candidato eliminado.');
    }
}
