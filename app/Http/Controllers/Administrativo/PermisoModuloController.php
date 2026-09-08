<?php

namespace App\Http\Controllers\Administrativo;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\PermisoModulo;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermisoModuloController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->role === UserRole::Directivo, 403);

        return view('administrativo.permisos-modulo', [
            'modulos' => PermisoModulo::MODULOS,
            'usuarios' => User::where('role', UserRole::Administrativo)
                ->with('permisosModulo')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function toggle(Request $request, User $usuario): RedirectResponse
    {
        abort_unless($request->user()->role === UserRole::Directivo, 403);
        abort_unless($usuario->role === UserRole::Administrativo, 404);

        $validated = $request->validate([
            'modulo' => ['required', 'in:'.implode(',', array_keys(PermisoModulo::MODULOS))],
        ]);

        $existente = $usuario->permisosModulo()->where('modulo', $validated['modulo'])->first();

        if ($existente) {
            $existente->delete();

            return back()->with('status', 'Permiso revocado.');
        }

        $usuario->permisosModulo()->create([
            'modulo' => $validated['modulo'],
            'otorgado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Permiso otorgado.');
    }
}
