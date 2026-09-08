<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Grupo;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EstadisticaController extends Controller
{
    public const MODOS = ['rendimiento', 'graficas'];

    public function index(Request $request, string $modo): View
    {
        abort_unless(in_array($modo, self::MODOS), 404);

        $grupoId = $request->query('grupo');
        $periodoId = $request->query('periodo');

        $grupo = $grupoId ? Grupo::with(['curso.grado'])->find($grupoId) : null;
        $periodo = $periodoId ? Periodo::find($periodoId) : null;

        $notaMinima = ColegioDato::actual()->nota_minima_aprobacion;
        $porArea = collect();
        $general = null;

        if ($grupo && $periodo) {
            [$filas, $areas] = ReporteNotas::construir($grupo, $periodo->anio_lectivo, [$periodo->id]);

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

        return view('academico.estadisticas.'.$modo, [
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'periodos' => Periodo::orderByDesc('anio_lectivo')->orderBy('orden')->get(),
            'grupoSeleccionado' => $grupo,
            'periodoSeleccionado' => $periodo,
            'porArea' => $porArea,
            'general' => $general,
        ]);
    }
}
