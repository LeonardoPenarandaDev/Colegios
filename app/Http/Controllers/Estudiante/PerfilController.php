<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\Recibo;
use App\Services\PagosApiClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function index(Request $request, PagosApiClient $pagos): View
    {
        $estudiante = Estudiante::where('user_id', $request->user()->id)->first();
        abort_unless($estudiante, 404, 'No se encontró un estudiante vinculado a esta cuenta.');

        return view('estudiante.perfil', [
            'estudiante' => $estudiante,
            'estadoPagos' => $pagos->estadoDeCuenta($estudiante->numero_documento),
            'recibos' => Recibo::with(['conceptoCobro', 'pagos'])
                ->where('estudiante_id', $estudiante->id)
                ->orderByDesc('fecha_emision')
                ->get(),
        ]);
    }
}
