<?php

namespace App\Http\Controllers\Varios;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarnetController extends Controller
{
    public function mio(Request $request): View
    {
        if ($request->user()->role === UserRole::Estudiante) {
            $estudiante = Estudiante::where('user_id', $request->user()->id)->first();
            abort_unless($estudiante, 404, 'No se encontró un estudiante vinculado a esta cuenta.');

            return view('varios.carnet.estudiante', [
                'colegio' => ColegioDato::actual(),
                'estudiante' => $estudiante,
                'matricula' => $estudiante->matriculaVigente(),
            ]);
        }

        return view('varios.carnet.usuario', [
            'colegio' => ColegioDato::actual(),
            'persona' => $request->user(),
        ]);
    }

    public function seleccionarPersonal(Request $request): View
    {
        return $this->personalOUsuario($request, 'Carnet — Directivos/administrativos', 'varios.carnet.personal', [
            UserRole::Directivo, UserRole::Administrativo,
        ]);
    }

    public function seleccionarDocentes(Request $request): View
    {
        return $this->personalOUsuario($request, 'Carnet — Docentes', 'varios.carnet.docentes', [
            UserRole::Docente,
        ]);
    }

    private function personalOUsuario(Request $request, string $titulo, string $ruta, array $roles): View
    {
        $usuarioId = $request->query('usuario');

        if ($usuarioId) {
            $usuario = User::whereIn('role', $roles)->findOrFail($usuarioId);

            return view('varios.carnet.usuario', [
                'colegio' => ColegioDato::actual(),
                'persona' => $usuario,
            ]);
        }

        return view('varios.carnet.seleccionar-usuario', [
            'titulo' => $titulo,
            'ruta' => $ruta,
            'usuarios' => User::whereIn('role', $roles)->orderBy('name')->get(),
        ]);
    }

    public function seleccionarEstudiantes(Request $request): View
    {
        $estudianteId = $request->query('estudiante');

        if ($request->user()->role === UserRole::Acudiente) {
            $hijoIds = $request->user()->estudiantesACargo()->pluck('estudiantes.id');
            $estudianteId = $hijoIds->contains((int) $estudianteId) ? $estudianteId : $hijoIds->first();
        }

        if ($estudianteId) {
            $estudiante = Estudiante::findOrFail($estudianteId);

            return view('varios.carnet.estudiante', [
                'colegio' => ColegioDato::actual(),
                'estudiante' => $estudiante,
                'matricula' => $estudiante->matriculaVigente(),
            ]);
        }

        return view('varios.carnet.seleccionar-estudiante', [
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }
}
