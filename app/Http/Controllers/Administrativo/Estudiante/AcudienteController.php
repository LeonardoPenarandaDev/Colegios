<?php

namespace App\Http\Controllers\Administrativo\Estudiante;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\DatosAcudiente;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AcudienteController extends Controller
{
    public function index(): View
    {
        return view('administrativo.estudiante.acudientes', [
            'estudiantes' => Estudiante::with('acudientesUsuarios.datosAcudiente')->orderBy('apellidos')->get(),
            'parentescos' => DatosAcudiente::PARENTESCOS,
            'nivelesEducativos' => DatosAcudiente::NIVELES_EDUCATIVOS,
        ]);
    }

    public function crear(Request $request, Estudiante $estudiante): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'documento' => ['required', 'string', 'max:50', 'unique:users,username'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'celular' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'nivel_educativo' => ['nullable', 'in:'.implode(',', DatosAcudiente::NIVELES_EDUCATIVOS)],
            'ocupacion' => ['nullable', 'string', 'max:255'],
            'parentesco' => ['nullable', 'in:'.implode(',', DatosAcudiente::PARENTESCOS)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $passwordElegida = $validated['password'] ?? null;
        $password = $passwordElegida ?: 'colegio'.random_int(1000, 9999);

        $acudiente = User::create([
            'name' => $validated['nombre'],
            'username' => $validated['documento'],
            'email' => Str::slug($validated['documento']).'@acudientes.colegios.test',
            'role' => UserRole::Acudiente,
            'password' => Hash::make($password),
        ]);

        $acudiente->datosAcudiente()->create([
            'tipo_documento' => 'CC',
            'numero_documento' => $validated['documento'],
            'telefono' => $validated['telefono'] ?? null,
            'celular' => $validated['celular'] ?? null,
            'direccion' => $validated['direccion'] ?? null,
            'nivel_educativo' => $validated['nivel_educativo'] ?? null,
            'ocupacion' => $validated['ocupacion'] ?? null,
        ]);

        $estudiante->acudientesUsuarios()->attach($acudiente->id, ['parentesco' => $validated['parentesco'] ?? null]);
        $estudiante->update(['acudiente_nombre' => $validated['nombre'], 'acudiente_telefono' => $validated['celular'] ?? $validated['telefono'] ?? $estudiante->acudiente_telefono]);

        $status = $passwordElegida
            ? "Acceso de acudiente creado. Usuario: {$validated['documento']} (la contraseña es la que definiste)."
            : "Acceso de acudiente creado. Usuario: {$validated['documento']} · Contraseña temporal: {$password}";

        return back()->with('status', $status);
    }

    public function vincularExistente(Request $request, Estudiante $estudiante): RedirectResponse
    {
        $validated = $request->validate([
            'documento_acudiente' => ['required', 'string'],
            'parentesco' => ['nullable', 'in:'.implode(',', DatosAcudiente::PARENTESCOS)],
        ]);

        $acudiente = User::where('username', $validated['documento_acudiente'])
            ->where('role', UserRole::Acudiente)
            ->first();

        if (! $acudiente) {
            return back()->withErrors(['documento_acudiente' => 'No existe una cuenta de acudiente con ese usuario/documento.']);
        }

        if ($estudiante->acudientesUsuarios()->where('acudiente_user_id', $acudiente->id)->exists()) {
            return back()->withErrors(['documento_acudiente' => 'Ese acudiente ya está vinculado a este estudiante.']);
        }

        $estudiante->acudientesUsuarios()->attach($acudiente->id, ['parentesco' => $validated['parentesco'] ?? null]);

        return back()->with('status', 'Acudiente vinculado correctamente.');
    }

    public function actualizarDatos(Request $request, User $acudiente): RedirectResponse
    {
        abort_unless($acudiente->role === UserRole::Acudiente, 404);

        $validated = $request->validate([
            'tipo_documento' => ['nullable', 'in:RC,TI,CC,CE,PA'],
            'numero_documento' => ['nullable', 'string', 'max:50'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'celular' => ['nullable', 'string', 'max:50'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'nivel_educativo' => ['nullable', 'in:'.implode(',', DatosAcudiente::NIVELES_EDUCATIVOS)],
            'ocupacion' => ['nullable', 'string', 'max:255'],
        ]);

        $acudiente->datosAcudiente()->updateOrCreate(['user_id' => $acudiente->id], $validated);

        return back()->with('status', 'Datos del acudiente actualizados.');
    }

    public function actualizarParentesco(Request $request, Estudiante $estudiante, User $acudiente): RedirectResponse
    {
        $validated = $request->validate([
            'parentesco' => ['nullable', 'in:'.implode(',', DatosAcudiente::PARENTESCOS)],
        ]);

        $estudiante->acudientesUsuarios()->updateExistingPivot($acudiente->id, ['parentesco' => $validated['parentesco'] ?? null]);

        return back()->with('status', 'Parentesco actualizado.');
    }

    public function desvincular(Estudiante $estudiante, User $acudiente): RedirectResponse
    {
        $estudiante->acudientesUsuarios()->detach($acudiente->id);

        return back()->with('status', 'Acudiente desvinculado de este estudiante.');
    }

    public function restablecer(User $acudiente): RedirectResponse
    {
        abort_unless($acudiente->role === UserRole::Acudiente, 404);

        $password = 'colegio'.random_int(1000, 9999);
        $acudiente->forceFill(['password' => Hash::make($password)])->save();

        return back()->with('status', "Contraseña restablecida. Nueva contraseña temporal: {$password}");
    }
}
