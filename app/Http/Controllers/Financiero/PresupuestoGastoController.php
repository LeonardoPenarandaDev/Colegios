<?php

namespace App\Http\Controllers\Financiero;

use App\Http\Controllers\Controller;
use App\Models\CategoriaGasto;
use App\Models\OrdenCompra;
use App\Models\PresupuestoGasto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PresupuestoGastoController extends Controller
{
    public function index(Request $request): View
    {
        $anio = (int) $request->query('anio', now()->year);

        $presupuestos = PresupuestoGasto::with('categoriaGasto')->where('anio', $anio)->get();

        $ejecutadoPorCategoria = OrdenCompra::where('estado', '!=', 'Anulada')
            ->whereYear('fecha', $anio)
            ->get()
            ->groupBy('categoria_gasto_id')
            ->map(fn ($grupo) => $grupo->sum('valor'));

        return view('financiero.egresos.presupuesto', [
            'anio' => $anio,
            'categorias' => CategoriaGasto::orderBy('nombre')->get(),
            'presupuestos' => $presupuestos,
            'ejecutadoPorCategoria' => $ejecutadoPorCategoria,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'categoria_gasto_id' => ['required', 'exists:categorias_gasto,id'],
            'anio' => ['required', 'integer'],
            'valor_presupuestado' => ['required', 'numeric', 'min:0'],
        ]);

        PresupuestoGasto::updateOrCreate(
            ['categoria_gasto_id' => $validated['categoria_gasto_id'], 'anio' => $validated['anio']],
            ['valor_presupuestado' => $validated['valor_presupuestado']]
        );

        return back()->with('status', 'Presupuesto guardado correctamente.');
    }

    public function destroy(PresupuestoGasto $presupuesto): RedirectResponse
    {
        $presupuesto->delete();

        return back()->with('status', 'Presupuesto eliminado.');
    }
}
