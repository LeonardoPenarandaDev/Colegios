<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\CajaMenor;
use App\Models\Nomina;
use App\Models\OrdenCompra;
use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultaEgresoController extends Controller
{
    public function consultas(Request $request): View
    {
        $proveedorId = $request->query('proveedor');

        $ordenes = collect();

        if ($proveedorId) {
            $ordenes = OrdenCompra::with(['proveedor', 'categoriaGasto'])
                ->where('proveedor_id', $proveedorId)
                ->orderByDesc('fecha')
                ->get();
        }

        return view('financiero.egresos.consultas', [
            'proveedores' => Proveedor::orderBy('nombre')->get(),
            'proveedorSeleccionado' => $proveedorId ? Proveedor::find($proveedorId) : null,
            'ordenes' => $ordenes,
        ]);
    }

    public function historico(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);

        $ordenes = OrdenCompra::with(['proveedor', 'categoriaGasto'])
            ->where('estado', '!=', 'Anulada')
            ->whereYear('fecha', $anio)
            ->get()
            ->map(fn ($o) => ['fecha' => $o->fecha, 'tipo' => 'Compra', 'detalle' => $o->proveedor->nombre.' — '.$o->descripcion, 'valor' => (float) $o->valor]);

        $nominas = Nomina::with('user')
            ->where('anio', $anio)
            ->where('estado', 'Pagada')
            ->get()
            ->map(fn ($n) => ['fecha' => $n->fecha_pago, 'tipo' => 'Nómina', 'detalle' => $n->user->name.' — '.$n->mes.'/'.$n->anio, 'valor' => $n->neto()]);

        $cajaMenor = CajaMenor::where('tipo', 'Salida')
            ->whereYear('fecha', $anio)
            ->get()
            ->map(fn ($c) => ['fecha' => $c->fecha, 'tipo' => 'Caja menor', 'detalle' => $c->concepto, 'valor' => (float) $c->valor]);

        $movimientos = $ordenes->concat($nominas)->concat($cajaMenor)->sortByDesc('fecha')->values();

        return view('financiero.egresos.historico', [
            'anio' => $anio,
            'movimientos' => $movimientos,
            'totalCompras' => $ordenes->sum('valor'),
            'totalNomina' => $nominas->sum('valor'),
            'totalCajaMenor' => $cajaMenor->sum('valor'),
            'totalGeneral' => $movimientos->sum('valor'),
        ]);
    }
}
