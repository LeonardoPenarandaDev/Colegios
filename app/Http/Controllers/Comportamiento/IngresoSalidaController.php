<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\RegistroIngresoSalida;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngresoSalidaController extends Controller
{
    public function index(Request $request): View
    {
        $fecha = $request->query('fecha', now()->format('Y-m-d'));

        return view('comportamiento.ingreso-salida', [
            'fecha' => $fecha,
            'registros' => RegistroIngresoSalida::with('estudiante')->where('fecha', $fecha)->get()->sortBy(fn ($r) => $r->estudiante->apellidos),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'hora_entrada' => ['nullable', 'date_format:H:i'],
            'hora_salida' => ['nullable', 'date_format:H:i'],
            'observacion' => ['nullable', 'string', 'max:255'],
        ]);

        RegistroIngresoSalida::create($validated);

        return redirect()->route('comportamiento.ingreso-salida.index', ['fecha' => $validated['fecha']])
            ->with('status', 'Registro guardado correctamente.');
    }

    public function destroy(RegistroIngresoSalida $registro): RedirectResponse
    {
        $registro->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
