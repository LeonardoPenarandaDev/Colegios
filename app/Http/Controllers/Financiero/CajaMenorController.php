<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\CajaMenor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CajaMenorController extends Controller
{
    public function index(): View
    {
        $movimientos = CajaMenor::orderBy('fecha')->orderBy('id')->get();

        $saldo = 0;
        $movimientos = $movimientos->map(function ($m) use (&$saldo) {
            $saldo += $m->tipo === 'Entrada' ? (float) $m->valor : -(float) $m->valor;
            $m->saldo_acumulado = $saldo;

            return $m;
        })->reverse();

        return view('financiero.egresos.caja-menor', [
            'movimientos' => $movimientos,
            'saldoActual' => $saldo,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'fecha' => ['required', 'date'],
            'concepto' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'in:'.implode(',', CajaMenor::TIPOS)],
            'valor' => ['required', 'numeric', 'min:0.01'],
        ]);

        CajaMenor::create($validated);

        return back()->with('status', 'Movimiento registrado correctamente.');
    }

    public function destroy(CajaMenor $movimiento): RedirectResponse
    {
        $movimiento->delete();

        return back()->with('status', 'Movimiento eliminado.');
    }
}
