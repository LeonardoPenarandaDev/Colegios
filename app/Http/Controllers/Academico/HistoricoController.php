<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Grupo;
use App\Models\Matricula;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoricoController extends Controller
{
    public function rendimientoFinal(Request $request): View
    {
        $grupoId = $request->query('grupo');
        $anio = (int) $request->query('anio', now()->year);

        $grupo = $grupoId ? Grupo::with(['curso.grado'])->find($grupoId) : null;
        $notaMinima = ColegioDato::actual()->nota_minima_aprobacion;
        $porArea = collect();
        $general = null;

        if ($grupo) {
            $periodoIds = Periodo::where('anio_lectivo', $anio)->pluck('id')->all();
            [$filas, $areas] = ReporteNotas::construir($grupo, $anio, $periodoIds, promedioPorArea: true);

            $porArea = $areas->map(function ($area) use ($filas, $notaMinima) {
                $notas = $filas->map(fn ($f) => $f['notas']->get($area->id))->filter(fn ($v) => $v !== null);
                $aprobados = $notas->filter(fn ($v) => $v >= $notaMinima)->count();

                return [
                    'area' => $area,
                    'promedio' => $notas->isNotEmpty() ? round($notas->avg(), 1) : null,
                    'aprobados' => $aprobados,
                    'reprobados' => $notas->count() - $aprobados,
                    'porcentaje' => $notas->isNotEmpty() ? round($aprobados / $notas->count() * 100) : 0,
                ];
            });

            $promedios = $filas->pluck('promedio')->filter(fn ($v) => $v !== null);
            $aprobadosGeneral = $promedios->filter(fn ($v) => $v >= $notaMinima)->count();

            $general = [
                'total' => $filas->count(),
                'conNota' => $promedios->count(),
                'aprobados' => $aprobadosGeneral,
                'reprobados' => $promedios->count() - $aprobadosGeneral,
                'porcentaje' => $promedios->isNotEmpty() ? round($aprobadosGeneral / $promedios->count() * 100) : 0,
                'promedioGeneral' => $promedios->isNotEmpty() ? round($promedios->avg(), 1) : null,
            ];
        }

        return view('academico.historico.rendimiento-final', [
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'grupoSeleccionado' => $grupo,
            'anio' => $anio,
            'porArea' => $porArea,
            'general' => $general,
        ]);
    }

    public function libroMatricula(Request $request): View
    {
        $grupoId = $request->query('grupo');
        $anio = (int) $request->query('anio', now()->year);

        $grupo = $grupoId
            ? Grupo::with(['curso.grado', 'matriculas' => fn ($q) => $q->where('anio_lectivo', $anio)->with('estudiante')])->find($grupoId)
            : null;

        if ($grupo) {
            return view('academico.historico.libro-matricula', [
                'colegio' => ColegioDato::actual(),
                'grupo' => $grupo,
                'anio' => $anio,
                'matriculas' => $grupo->matriculas->sortBy(fn ($m) => $m->estudiante->apellidos),
            ]);
        }

        return view('academico.historico.libro-matricula-seleccionar', [
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'anio' => $anio,
        ]);
    }

    public function libroDiplomas(): View
    {
        $graduados = Matricula::with(['estudiante', 'grupo.curso.grado'])
            ->where('estado', 'Graduado')
            ->get()
            ->sortByDesc('anio_lectivo')
            ->values();

        return view('academico.historico.libro-diplomas', [
            'colegio' => ColegioDato::actual(),
            'graduados' => $graduados,
        ]);
    }
}
