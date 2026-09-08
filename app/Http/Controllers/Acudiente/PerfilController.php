<?php

namespace App\Http\Controllers\Acudiente;

use App\Http\Controllers\Controller;
use App\Models\Recibo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    use ResuelveHijoSeleccionado;

    public function index(Request $request): View
    {
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);

        return view('acudiente.perfil', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
            'recibos' => Recibo::with(['conceptoCobro', 'pagos'])
                ->where('estudiante_id', $hijo->id)
                ->orderByDesc('fecha_emision')
                ->get(),
        ]);
    }
}
