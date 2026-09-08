<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Desempeno;
use App\Models\Grado;
use App\Models\Periodo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesempenoController extends Controller
{
    public function editar(): View
    {
        return view('academico.desempenos.editar', [
            'desempenos' => Desempeno::with(['area', 'grado', 'periodo'])->latest()->get(),
            'areas' => Area::orderBy('nombre')->get(),
            'grados' => Grado::orderBy('orden')->get(),
            'periodos' => Periodo::where('anio_lectivo', now()->year)->orderBy('orden')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'area_id' => ['required', 'exists:areas,id'],
            'grado_id' => ['required', 'exists:grados,id'],
            'periodo_id' => ['required', 'exists:periodos,id'],
            'nivel' => ['required', 'in:'.implode(',', Desempeno::NIVELES)],
            'descripcion' => ['required', 'string'],
        ]);

        Desempeno::create($validated);

        return back()->with('status', 'Desempeño registrado correctamente.');
    }

    public function destroy(Desempeno $desempeno): RedirectResponse
    {
        $desempeno->delete();

        return back()->with('status', 'Desempeño eliminado.');
    }

    public function seguimiento(): View
    {
        $areas = Area::orderBy('nombre')->get();
        $grados = Grado::orderBy('orden')->get();
        $periodos = Periodo::where('anio_lectivo', now()->year)->orderBy('orden')->get();

        $conteos = Desempeno::whereIn('periodo_id', $periodos->pluck('id'))
            ->get()
            ->groupBy(fn ($d) => $d->area_id.'-'.$d->grado_id)
            ->map->count();

        return view('academico.desempenos.seguimiento', [
            'areas' => $areas,
            'grados' => $grados,
            'conteos' => $conteos,
            'totalPeriodos' => $periodos->count(),
        ]);
    }
}
