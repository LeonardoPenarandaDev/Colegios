<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ClaveAccesoController extends Controller
{
    public function index(): View
    {
        return view('administrativo.estudiante.claves-acceso', [
            'estudiantes' => Estudiante::with('user')->orderBy('apellidos')->get(),
        ]);
    }

    public function crear(Request $request, Estudiante $estudiante): RedirectResponse
    {
        if ($estudiante->user_id) {
            return back()->withErrors(['acceso' => 'Este estudiante ya tiene una cuenta de acceso.']);
        }

        $validated = $request->validate([
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $username = $estudiante->numero_documento;
        $passwordElegida = $validated['password'] ?? null;
        $password = $passwordElegida ?: 'colegio'.random_int(1000, 9999);

        $user = User::create([
            'name' => $estudiante->nombreCompleto(),
            'username' => $username,
            'email' => Str::slug($username).'@estudiantes.colegios.test',
            'role' => UserRole::Estudiante,
            'password' => Hash::make($password),
        ]);

        $estudiante->update(['user_id' => $user->id]);

        $status = $passwordElegida
            ? "Acceso creado. Usuario: {$username} (la contraseña es la que definiste)."
            : "Acceso creado. Usuario: {$username} · Contraseña temporal: {$password}";

        return back()->with('status', $status);
    }

    public function restablecer(Estudiante $estudiante): RedirectResponse
    {
        if (! $estudiante->user_id) {
            return back()->withErrors(['acceso' => 'Este estudiante todavía no tiene una cuenta de acceso.']);
        }

        $password = 'colegio'.random_int(1000, 9999);

        $estudiante->user->forceFill(['password' => Hash::make($password)])->save();

        return back()->with('status', "Contraseña restablecida. Nueva contraseña temporal: {$password}");
    }
}
