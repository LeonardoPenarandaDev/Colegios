<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\Grado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradoController extends Controller
{
    public const NIVELES = ['Preescolar', 'Primaria', 'Secundaria', 'Media'];

    public function index(Request $request): View
    {
        return view('academico.colegio.grados', [
            'grados' => Grado::orderBy('orden')->get(),
            'niveles' => self::NIVELES,
            'editando' => $request->filled('editar') ? Grado::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:grados,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'nivel' => ['required', 'in:'.implode(',', self::NIVELES)],
            'orden' => ['required', 'integer', 'min:0'],
        ]);

        Grado::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Grado guardado correctamente.');
    }

    public function destroy(Grado $grado): RedirectResponse
    {
        $grado->delete();

        return back()->with('status', 'Grado eliminado.');
    }
}
