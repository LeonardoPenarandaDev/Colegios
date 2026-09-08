<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Piar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PiarController extends Controller
{
    public function index(): View
    {
        return view('academico.piar', [
            'piars' => Piar::with('estudiante')->latest('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'diagnostico' => ['required', 'string', 'max:255'],
            'ajustes_razonables' => ['required', 'string'],
            'responsable' => ['nullable', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'archivo' => ['nullable', 'file', 'max:10240'],
        ]);

        if ($request->hasFile('archivo') && $request->file('archivo')->isValid()) {
            $validated['archivo_path'] = $request->file('archivo')->store('piar', 'public');
        }
        unset($validated['archivo']);

        Piar::create($validated);

        return back()->with('status', 'P.I.A.R. registrado correctamente.');
    }

    public function destroy(Piar $piar): RedirectResponse
    {
        if ($piar->archivo_path) {
            Storage::disk('public')->delete($piar->archivo_path);
        }
        $piar->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
