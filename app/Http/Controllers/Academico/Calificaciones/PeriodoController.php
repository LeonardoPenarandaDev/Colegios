<?php

namespace App\Http\Controllers\Academico\Calificaciones;

use App\Http\Controllers\Controller;
use App\Models\Periodo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeriodoController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.calificaciones.periodos', [
            'periodos' => Periodo::orderByDesc('anio_lectivo')->orderBy('orden')->get(),
            'editando' => $request->filled('editar') ? Periodo::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:periodos,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'anio_lectivo' => ['required', 'integer', 'min:2000', 'max:2100'],
            'orden' => [
                'required', 'integer', 'min:1', 'max:10',
                Rule::unique('periodos')
                    ->where('anio_lectivo', $request->input('anio_lectivo'))
                    ->ignore($request->input('id')),
            ],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
        ], [
            'orden.unique' => 'Ya existe un período con ese número de orden para ese año lectivo.',
        ]);

        Periodo::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Período guardado correctamente.');
    }

    public function toggle(Periodo $periodo): RedirectResponse
    {
        $periodo->update(['abierto' => ! $periodo->abierto]);

        return back()->with('status', $periodo->abierto ? 'Período habilitado para registrar notas.' : 'Período deshabilitado para registrar notas.');
    }

    public function toggleBoletin(Periodo $periodo): RedirectResponse
    {
        $periodo->update(['boletin_habilitado' => ! $periodo->boletin_habilitado]);

        return back()->with('status', $periodo->boletin_habilitado ? 'Boletines habilitados para este período.' : 'Boletines deshabilitados para este período.');
    }

    public function destroy(Periodo $periodo): RedirectResponse
    {
        $periodo->delete();

        return back()->with('status', 'Período eliminado.');
    }
}
