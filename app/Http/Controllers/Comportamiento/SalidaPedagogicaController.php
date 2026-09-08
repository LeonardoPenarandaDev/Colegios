<?php

namespace App\Http\Controllers\Comportamiento;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\SalidaPedagogica;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalidaPedagogicaController extends Controller
{
    public function index(): View
    {
        return view('comportamiento.salidas-pedagogicas', [
            'salidas' => SalidaPedagogica::with(['grupo.curso.grado', 'docenteResponsable'])->orderByDesc('fecha')->get(),
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'docentes' => User::where('role', UserRole::Docente)->orderBy('name')->get(),
            'estados' => SalidaPedagogica::ESTADOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'destino' => ['required', 'string'],
            'grupo_id' => ['required', 'exists:grupos,id'],
            'docente_responsable_id' => ['nullable', 'exists:users,id'],
            'fecha' => ['required', 'date'],
        ]);

        SalidaPedagogica::create($validated);

        return back()->with('status', 'Salida pedagógica registrada correctamente.');
    }

    public function actualizarEstado(Request $request, SalidaPedagogica $salida): RedirectResponse
    {
        $validated = $request->validate([
            'estado' => ['required', 'in:'.implode(',', SalidaPedagogica::ESTADOS)],
        ]);

        $salida->update($validated);

        return back()->with('status', 'Estado actualizado.');
    }

    public function destroy(SalidaPedagogica $salida): RedirectResponse
    {
        $salida->delete();

        return back()->with('status', 'Registro eliminado.');
    }
}
