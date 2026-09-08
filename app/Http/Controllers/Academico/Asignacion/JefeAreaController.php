<?php

namespace App\Http\Controllers\Academico\Asignacion;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JefeAreaController extends Controller
{
    public function index(): View
    {
        return view('academico.asignacion.jefes-area', [
            'areas' => Area::with('jefe')->orderBy('nombre')->get(),
            'docentes' => User::where('role', UserRole::Docente)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Area $area): RedirectResponse
    {
        $validated = $request->validate([
            'jefe_id' => ['nullable', 'exists:users,id'],
        ]);

        $area->update($validated);

        return back()->with('status', 'Jefe de área actualizado correctamente.');
    }
}
