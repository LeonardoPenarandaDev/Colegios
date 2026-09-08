<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ControlAccesoController extends Controller
{
    public function index(): View
    {
        return view('administrativo.estudiante.control-acceso', [
            'estudiantes' => Estudiante::with('user')->whereNotNull('user_id')->orderBy('apellidos')->get(),
        ]);
    }

    public function toggle(Estudiante $estudiante): RedirectResponse
    {
        if (! $estudiante->user) {
            return back()->withErrors(['acceso' => 'Este estudiante no tiene una cuenta de acceso.']);
        }

        $estudiante->user->update(['active' => ! $estudiante->user->active]);

        return back()->with('status', $estudiante->user->active ? 'Acceso activado.' : 'Acceso desactivado.');
    }
}
