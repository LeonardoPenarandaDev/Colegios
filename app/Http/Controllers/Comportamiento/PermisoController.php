<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Permiso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermisoController extends Controller
{
    public function index(string $tipo): View
    {
        abort_unless(in_array($tipo, Permiso::TIPOS_SOLICITANTE), 404);

        return view('comportamiento.permisos', [
            'tipo' => $tipo,
            'permisos' => Permiso::where('tipo_solicitante', $tipo)->orderByDesc('fecha_inicio')->get(),
            'estados' => Permiso::ESTADOS,
        ]);
    }

    public function store(Request $request, string $tipo): RedirectResponse
    {
        abort_unless(in_array($tipo, Permiso::TIPOS_SOLICITANTE), 404);

        $validated = $request->validate([
            'nombre_solicitante' => ['required', 'string', 'max:255'],
            'motivo' => ['required', 'string'],
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
        ]);

        Permiso::create([
            ...$validated,
            'tipo_solicitante' => $tipo,
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Solicitud registrada correctamente.');
    }

    public function actualizarEstado(Request $request, Permiso $permiso): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', Permiso::ESTADOS)],
        ]);

        $permiso->update($validated);

        return back()->with('status', 'Estado de la solicitud actualizado.');
    }

    public function destroy(Permiso $permiso): RedirectResponse
    {
        $permiso->delete();

        return back()->with('status', 'Solicitud eliminada.');
    }
}
