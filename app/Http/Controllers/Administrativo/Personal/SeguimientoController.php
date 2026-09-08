<?php

namespace App\Http\Controllers\Administrativo\Personal;

use App\Http\Controllers\Controller;
use App\Models\SeguimientoPersonal;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeguimientoController extends Controller
{
    public function index(string $rol, User $usuario): View
    {
        abort_unless(array_key_exists($rol, PersonalController::ROLES), 404);

        return view('administrativo.personal.seguimiento', [
            'rolSlug' => $rol,
            'rolLabel' => PersonalController::ROLES[$rol]['label'],
            'usuario' => $usuario,
            'seguimientos' => $usuario->seguimientos()->with('registradoPor')->orderByDesc('fecha')->get(),
        ]);
    }

    public function store(Request $request, string $rol, User $usuario): RedirectResponse
    {
        abort_unless(array_key_exists($rol, PersonalController::ROLES), 404);

        $validated = $request->validate([
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string'],
        ]);

        $usuario->seguimientos()->create([
            ...$validated,
            'registrado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Seguimiento registrado correctamente.');
    }

    public function destroy(string $rol, User $usuario, SeguimientoPersonal $seguimiento): RedirectResponse
    {
        abort_unless(array_key_exists($rol, PersonalController::ROLES), 404);

        $seguimiento->delete();

        return back()->with('status', 'Seguimiento eliminado.');
    }
}
