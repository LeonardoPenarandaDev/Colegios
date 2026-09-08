<?php

namespace App\Http\Controllers\Varios;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PazSalvoController extends Controller
{
    public function seleccionarPersonal(Request $request): View
    {
        $usuarioId = $request->query('usuario');

        if ($usuarioId) {
            $usuario = User::with('hojaVida')->findOrFail($usuarioId);

            return view('varios.paz-salvo.documento', [
                'colegio' => ColegioDato::actual(),
                'nombre' => $usuario->name,
                'identificacion' => $usuario->hojaVida
                    ? "{$usuario->hojaVida->tipo_documento} {$usuario->hojaVida->numero_documento}"
                    : null,
            ]);
        }

        return view('varios.paz-salvo.seleccionar-usuario', [
            'usuarios' => User::orderBy('name')->get(),
        ]);
    }

    public function seleccionarEstudiantes(Request $request): View
    {
        abort_if(in_array($request->user()->role, [UserRole::Estudiante, UserRole::Acudiente], true), 403, 'Este documento se tramita directamente en Secretaría.');

        $estudianteId = $request->query('estudiante');

        if ($estudianteId) {
            $estudiante = Estudiante::findOrFail($estudianteId);

            return view('varios.paz-salvo.documento', [
                'colegio' => ColegioDato::actual(),
                'nombre' => $estudiante->nombreCompleto(),
                'identificacion' => "{$estudiante->tipo_documento} {$estudiante->numero_documento}",
            ]);
        }

        return view('varios.paz-salvo.seleccionar-estudiante', [
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }
}
