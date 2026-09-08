<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\ConceptoCobro;
use App\Models\Estudiante;
use App\Models\Pago;
use App\Models\Recibo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReciboController extends Controller
{
    public function index(): View
    {
        return view('financiero.ingresos.recibos', [
            'recibos' => Recibo::with(['estudiante', 'conceptoCobro', 'pagos'])->latest('fecha_emision')->get(),
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
            'conceptos' => ConceptoCobro::where('activo', true)->orderBy('nombre')->get(),
            'metodos' => Pago::METODOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'estudiante_id' => ['required', 'exists:estudiantes,id'],
            'concepto_cobro_id' => ['required', 'exists:conceptos_cobro,id'],
            'anio_lectivo' => ['required', 'integer'],
            'periodo_referencia' => ['nullable', 'string', 'max:255'],
            'fecha_emision' => ['required', 'date'],
            'fecha_vencimiento' => ['nullable', 'date', 'after_or_equal:fecha_emision'],
        ]);

        $concepto = ConceptoCobro::findOrFail($validated['concepto_cobro_id']);

        $beca = \App\Models\Beca::where('estudiante_id', $validated['estudiante_id'])->where('activa', true)->first();
        $descuento = $beca?->porcentaje ?? 0;
        $valorFinal = round($concepto->valor * (100 - $descuento) / 100, 2);

        Recibo::create([
            ...$validated,
            'valor_base' => $concepto->valor,
            'descuento_porcentaje' => $descuento,
            'valor_final' => $valorFinal,
            'estado' => 'Pendiente',
        ]);

        return back()->with('status', 'Recibo generado correctamente.');
    }

    public function pagar(Request $request, Recibo $recibo): RedirectResponse
    {
        $validated = $request->validate([
            'fecha_pago' => ['required', 'date'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'metodo_pago' => ['required', 'in:'.implode(',', Pago::METODOS)],
            'pagado_por' => ['nullable', 'string', 'max:255'],
            'observacion' => ['nullable', 'string', 'max:500'],
        ]);

        $pago = Pago::create([
            ...$validated,
            'recibo_id' => $recibo->id,
            'registrado_por_id' => $request->user()->id,
        ]);

        $totalPagado = $recibo->pagos()->sum('monto');

        if ($totalPagado >= $recibo->valor_final) {
            $recibo->update(['estado' => 'Pagado']);
        }

        return redirect()
            ->route('financiero.ingresos.recibos.index')
            ->with('status', 'Pago registrado correctamente.')
            ->with('pago_impreso_id', $pago->id);
    }

    public function destroy(Recibo $recibo): RedirectResponse
    {
        $recibo->delete();

        return back()->with('status', 'Recibo eliminado.');
    }

    public function imprimirPago(Pago $pago): View
    {
        $pago->load(['recibo.estudiante', 'recibo.conceptoCobro', 'registradoPor']);

        return view('financiero.ingresos.comprobante-pago', [
            'colegio' => ColegioDato::actual(),
            'pago' => $pago,
        ]);
    }
}
