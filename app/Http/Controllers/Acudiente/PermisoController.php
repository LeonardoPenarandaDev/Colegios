<?php

namespace App\Http\Controllers\Acudiente;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermisoController extends Controller
{
    use ResuelveHijoSeleccionado;

    public function index(Request $request): View
    {
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);

        return view('acudiente.permisos', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
            'permisos' => Permiso::where('registrado_por_id', $request->user()->id)
                ->where('nombre_solicitante', $hijo->nombreCompleto())
                ->orderByDesc('fecha_inicio')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $hijo = $this->hijoSeleccionado($request);

        $validated = $request->validate([
            'motivo' => ['required', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
        ]);

        Permiso::create([
            ...$validated,
            'tipo_solicitante' => 'Estudiante',
            'nombre_solicitante' => $hijo->nombreCompleto(),
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Solicitud enviada correctamente.');
    }
}
