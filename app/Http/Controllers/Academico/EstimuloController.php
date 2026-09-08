<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Grupo;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EstimuloController extends Controller
{
    public const MODOS = [
        'cuadro-honor' => 'Cuadro de honor',
        'mencion-honor' => 'Mención de honor',
    ];

    private const CUPO_CUADRO_HONOR = 3;
    private const UMBRAL_MENCION_HONOR = 4.5;

    public function index(Request $request, string $modo): View
    {
        abort_unless(array_key_exists($modo, self::MODOS), 404);

        $grupoId = $request->query('grupo');
        $periodoId = $request->query('periodo');

        $grupo = $grupoId ? Grupo::with(['curso.grado'])->find($grupoId) : null;
        $periodo = $periodoId ? Periodo::find($periodoId) : null;

        $destacados = collect();

        if ($grupo && $periodo) {
            [$filas] = ReporteNotas::construir($grupo, $periodo->anio_lectivo, [$periodo->id]);

            $conPromedio = $filas->filter(fn ($fila) => $fila['promedio'] !== null)
                ->sortByDesc('promedio')
                ->values();

            $destacados = $modo === 'cuadro-honor'
                ? $conPromedio->take(self::CUPO_CUADRO_HONOR)
                : $conPromedio->filter(fn ($fila) => $fila['promedio'] >= self::UMBRAL_MENCION_HONOR);
        }

        return view('academico.estimulos.index', [
            'modo' => $modo,
            'modoLabel' => self::MODOS[$modo],
            'umbral' => self::UMBRAL_MENCION_HONOR,
            'cupo' => self::CUPO_CUADRO_HONOR,
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'periodos' => Periodo::orderByDesc('anio_lectivo')->orderBy('orden')->get(),
            'grupoSeleccionado' => $grupo,
            'periodoSeleccionado' => $periodo,
            'destacados' => $destacados,
        ]);
    }
}
