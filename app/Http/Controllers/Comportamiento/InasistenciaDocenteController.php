<?php

namespace App\Http\Controllers\Comportamiento;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\InasistenciaDocente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InasistenciaDocenteController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.inasistencias-docentes', [
            'inasistencias' => InasistenciaDocente::with('user')->orderByDesc('fecha')->get(),
            'docentes' => User::where('role', UserRole::Docente)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'fecha' => ['required', 'date'],
            'motivo' => ['nullable', 'string', 'max:255'],
            'justificada' => ['nullable', 'boolean'],
        ]);

        $validated['justificada'] = $request->boolean('justificada');

        InasistenciaDocente::create($validated);

        return back()->with('status', 'Inasistencia registrada correctamente.');
    }

    public function destroy(InasistenciaDocente $inasistencia): RedirectResponse
    {
        $inasistencia->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
