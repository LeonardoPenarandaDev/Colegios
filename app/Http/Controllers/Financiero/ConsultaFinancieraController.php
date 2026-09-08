<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Matricula;
use App\Models\Recibo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultaFinancieraController extends Controller
{
    public function retirados(): View
    {
        $estudiantesRetiradosIds = Matricula::where('estado', 'Retirado')->pluck('estudiante_id')->unique();

        $recibos = Recibo::with(['estudiante', 'conceptoCobro'])
            ->whereIn('estudiante_id', $estudiantesRetiradosIds)
            ->where('estado', 'Pendiente')
            ->latest('fecha_emision')
            ->get();

        return view('financiero.ingresos.retirados', [
            'recibos' => $recibos,
        ]);
    }

    public function consultas(Request $request): View
    {
        $estudianteId = $request->query('estudiante');
        $estudiante = $estudianteId ? Estudiante::find($estudianteId) : null;

        $recibos = collect();

        if ($estudiante) {
            $recibos = Recibo::with(['conceptoCobro', 'pagos'])
                ->where('estudiante_id', $estudiante->id)
                ->orderByDesc('fecha_emision')
                ->get();
        }

        return view('financiero.ingresos.consultas', [
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
            'estudianteSeleccionado' => $estudiante,
            'recibos' => $recibos,
        ]);
    }

    public function historico(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);

        $recibos = Recibo::with(['estudiante', 'conceptoCobro', 'pagos'])
            ->where('anio_lectivo', $anio)
            ->orderByDesc('fecha_emision')
            ->get();

        return view('financiero.ingresos.historico', [
            'anio' => $anio,
            'recibos' => $recibos,
            'totalFacturado' => $recibos->sum('valor_final'),
            'totalRecaudado' => $recibos->flatMap->pagos->sum('monto'),
        ]);
    }
}
