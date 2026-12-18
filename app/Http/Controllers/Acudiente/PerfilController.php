<?php

namespace App\Http\Controllers\Acudiente;

use App\Http\Controllers\Controller;
use App\Models\Recibo;
use App\Services\PagosApiClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    use ResuelveHijoSeleccionado;

    public function index(Request $request, PagosApiClient $pagos): View
    {
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);

        return view('acudiente.perfil', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
            'estadoPagos' => $pagos->estadoDeCuenta($hijo->numero_documento),
            'recibos' => Recibo::with(['conceptoCobro', 'pagos'])
                ->where('estudiante_id', $hijo->id)
                ->orderByDesc('fecha_emision')
                ->get(),
        ]);
    }
}
