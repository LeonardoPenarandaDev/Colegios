<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermisoController extends Controller
{
    public function index(Request $request): View
    {
        return view('estudiante.permisos', [
            'permisos' => Permiso::where('registrado_por_id', $request->user()->id)
                ->where('tipo_solicitante', 'Estudiante')
                ->orderByDesc('fecha_inicio')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
        ]);

        Permiso::create([
            ...$validated,
            'tipo_solicitante' => 'Estudiante',
            'nombre_solicitante' => $request->user()->name,
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Solicitud enviada correctamente.');
    }
}
