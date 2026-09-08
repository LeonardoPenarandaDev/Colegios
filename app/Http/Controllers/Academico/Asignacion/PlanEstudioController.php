<?php

namespace App\Http\Controllers\Academico\Asignacion;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Grado;
use App\Models\PlanEstudio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlanEstudioController extends Controller
{
    public function index(Request $request): View
    {
        return view('academico.asignacion.plan-estudios', [
            'planes' => PlanEstudio::with(['grado', 'area'])->get()->sortBy([
                fn ($p) => $p->grado->orden,
                fn ($p) => $p->area->nombre,
            ]),
            'grados' => Grado::orderBy('orden')->get(),
            'areas' => Area::orderBy('nombre')->get(),
            'editando' => $request->filled('editar') ? PlanEstudio::find($request->integer('editar')) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'exists:plan_estudios,id'],
            'grado_id' => [
                'required', 'exists:grados,id',
                Rule::unique('plan_estudios')
                    ->where('area_id', $request->input('area_id'))
                    ->ignore($request->input('id')),
            ],
            'area_id' => ['required', 'exists:areas,id'],
            'intensidad_horaria' => ['required', 'integer', 'min:1', 'max:60'],
        ], [
            'grado_id.unique' => 'Ya existe un plan de estudios para ese grado y área.',
        ]);

        PlanEstudio::updateOrCreate(['id' => $validated['id'] ?? null], $validated);

        return back()->with('status', 'Plan de estudios guardado correctamente.');
    }

    public function destroy(PlanEstudio $planEstudio): RedirectResponse
    {
        $planEstudio->delete();

        return back()->with('status', 'Plan de estudios eliminado.');
    }
}
