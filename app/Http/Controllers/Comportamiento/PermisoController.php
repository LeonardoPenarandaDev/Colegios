<?php

namespace App\Http\Controllers\Comportamiento;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Permiso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermisoController extends Controller
{
    public function index(Request $request, string $tipo): View
    {
        abort_unless(in_array($tipo, Permiso::TIPOS_SOLICITANTE), 404);
        $esDocente = $this->soloPropias($request, $tipo);

        return view('comportamiento.permisos', [
            'tipo' => $tipo,
            'permisos' => Permiso::where('tipo_solicitante', $tipo)
                ->when($esDocente, fn ($q) => $q->where('registrado_por_id', $request->user()->id))
                ->orderByDesc('fecha_inicio')
                ->get(),
            'estados' => Permiso::ESTADOS,
            'puedeGestionar' => ! $esDocente,
        ]);
    }

    /**
     * Un docente solo radica y consulta sus propias solicitudes de permiso docente;
     * aprobar o eliminar queda para directivos y administrativos (middleware de ruta).
     */
    private function soloPropias(Request $request, string $tipo): bool
    {
        if ($request->user()->role !== UserRole::Docente) {
            return false;
        }

        abort_unless($tipo === 'Docente', 403);

        return true;
    }

    public function store(Request $request, string $tipo): RedirectResponse
    {
        abort_unless(in_array($tipo, Permiso::TIPOS_SOLICITANTE), 404);
        $this->soloPropias($request, $tipo);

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
