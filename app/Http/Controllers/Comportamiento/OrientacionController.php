<?php

namespace App\Http\Controllers\Comportamiento;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Remision;
use App\Models\SesionOrientacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrientacionController extends Controller
{
    public function sesiones(): View
    {
        return view('comportamiento.orientacion-sesiones', [
            'sesiones' => SesionOrientacion::with(['estudiante', 'orientador'])->orderByDesc('fecha')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function storeSesion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'fecha' => ['required', 'date'],
            'motivo' => ['required', 'string', 'max:255'],
            'notas' => ['nullable', 'string'],
        ]);

        SesionOrientacion::create([
            ...$validated,
            'orientador_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Sesión registrada correctamente.');
    }

    public function destroySesion(SesionOrientacion $sesion): RedirectResponse
    {
        $sesion->delete();

        return back()->with('status', 'Sesión eliminada.');
    }

    public function agenda(): View
    {
        return view('comportamiento.orientacion-agenda', [
            'pendientes' => Remision::with('estudiante')->where('atendida', false)->orderBy('fecha')->get(),
            'atendidas' => Remision::with(['estudiante', 'remitidoPor'])->where('atendida', true)->orderByDesc('fecha_atencion')->get(),
        ]);
    }
}
