<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\CajaMenor;
use App\Models\Nomina;
use App\Models\OrdenCompra;
use App\Models\Pago;
use App\Models\Recibo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ContableController extends Controller
{
    private function egresosDelMes(int $anio, int $mes): float
    {
        $compras = OrdenCompra::where('estado', '!=', 'Anulada')
            ->whereYear('fecha', $anio)->whereMonth('fecha', $mes)->sum('valor');

        $nomina = Nomina::where('anio', $anio)->where('mes', $mes)->where('estado', 'Pagada')
            ->get()->sum(fn ($n) => $n->neto());

        $caja = CajaMenor::where('tipo', 'Salida')
            ->whereYear('fecha', $anio)->whereMonth('fecha', $mes)->sum('valor');

        return (float) $compras + (float) $nomina + (float) $caja;
    }

    public function tesoreria(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);

        $meses = [];
        $saldoAcumulado = 0;

        for ($mes = 1; $mes <= 12; $mes++) {
            $ingresos = (float) Pago::whereYear('fecha_pago', $anio)->whereMonth('fecha_pago', $mes)->sum('monto');
            $egresos = $this->egresosDelMes($anio, $mes);
            $neto = $ingresos - $egresos;
            $saldoAcumulado += $neto;

            $meses[] = [
                'mes' => $mes,
                'ingresos' => $ingresos,
                'egresos' => $egresos,
                'neto' => $neto,
                'saldoAcumulado' => $saldoAcumulado,
            ];
        }

        return view('financiero.contable.tesoreria', [
            'anio' => $anio,
            'meses' => $meses,
        ]);
    }

    public function presupuestoGeneral(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);

        $totalIngresos = (float) Pago::whereYear('fecha_pago', $anio)->sum('monto');

        $totalCompras = (float) OrdenCompra::where('estado', '!=', 'Anulada')->whereYear('fecha', $anio)->sum('valor');
        $totalNomina = (float) Nomina::where('anio', $anio)->where('estado', 'Pagada')->get()->sum(fn ($n) => $n->neto());
        $totalCaja = (float) CajaMenor::where('tipo', 'Salida')->whereYear('fecha', $anio)->sum('valor');
        $totalEgresos = $totalCompras + $totalNomina + $totalCaja;

        return view('financiero.contable.presupuesto-general', [
            'anio' => $anio,
            'totalIngresos' => $totalIngresos,
            'totalEgresos' => $totalEgresos,
            'balance' => $totalIngresos - $totalEgresos,
        ]);
    }

    public function reportesFinancieros(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);

        $ingresosPorConcepto = Recibo::with('conceptoCobro')
            ->where('anio_lectivo', $anio)
            ->get()
            ->groupBy(fn ($r) => $r->conceptoCobro->nombre)
            ->map(fn ($grupo) => $grupo->sum('valor_final'));

        $egresosPorCategoria = OrdenCompra::with('categoriaGasto')
            ->where('estado', '!=', 'Anulada')
            ->whereYear('fecha', $anio)
            ->get()
            ->groupBy(fn ($o) => $o->categoriaGasto->nombre)
            ->map(fn ($grupo) => $grupo->sum('valor'));

        $totalIngresos = $ingresosPorConcepto->sum();
        $totalEgresos = $egresosPorCategoria->sum();

        return view('financiero.contable.reportes', [
            'anio' => $anio,
            'ingresosPorConcepto' => $ingresosPorConcepto,
            'egresosPorCategoria' => $egresosPorCategoria,
            'totalIngresos' => $totalIngresos,
            'totalEgresos' => $totalEgresos,
            'resultado' => $totalIngresos - $totalEgresos,
        ]);
    }

    public function interfazContable(Request $request): View
    {
        return view('financiero.contable.interfaz-contable', [
            'anio' => (int) $request->query('anio', now()->year),
        ]);
    }

    public function descargarCsv(Request $request): Response
    {
        $anio = (int) $request->query('anio', now()->year);

        $filas = [['Fecha', 'Tipo', 'Detalle', 'Ingreso', 'Egreso']];

        foreach (Pago::with('recibo.estudiante')->whereYear('fecha_pago', $anio)->get() as $pago) {
            $filas[] = [
                $pago->fecha_pago->format('Y-m-d'),
                'Ingreso',
                'Pago de '.$pago->recibo->estudiante->nombreCompleto(),
                number_format((float) $pago->monto, 2, '.', ''),
                '',
            ];
        }

        foreach (OrdenCompra::with('proveedor')->where('estado', '!=', 'Anulada')->whereYear('fecha', $anio)->get() as $orden) {
            $filas[] = [
                $orden->fecha->format('Y-m-d'),
                'Egreso - Compra',
                $orden->proveedor->nombre.' — '.$orden->descripcion,
                '',
                number_format((float) $orden->valor, 2, '.', ''),
            ];
        }

        foreach (Nomina::with('user')->where('anio', $anio)->where('estado', 'Pagada')->get() as $nomina) {
            $filas[] = [
                $nomina->fecha_pago?->format('Y-m-d') ?? '',
                'Egreso - Nómina',
                $nomina->user->name.' — '.$nomina->mes.'/'.$nomina->anio,
                '',
                number_format($nomina->neto(), 2, '.', ''),
            ];
        }

        foreach (CajaMenor::where('tipo', 'Salida')->whereYear('fecha', $anio)->get() as $caja) {
            $filas[] = [
                $caja->fecha->format('Y-m-d'),
                'Egreso - Caja menor',
                $caja->concepto,
                '',
                number_format((float) $caja->valor, 2, '.', ''),
            ];
        }

        $csv = implode("\n", array_map(fn ($fila) => implode(',', array_map(fn ($v) => '"'.str_replace('"', '""', $v).'"', $fila)), $filas));

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="movimientos-contables-'.$anio.'.csv"',
        ]);
    }
}
