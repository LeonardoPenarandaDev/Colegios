@extends('layouts.app')

@section('title', 'Histórico — Ingresos')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Histórico de ingresos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.ingresos.historico') }}" class="flex items-end gap-3">
                <div>
                    <label for="anio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo</label>
                    <input id="anio" name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-semibold text-slate-800">${{ number_format($totalFacturado, 2) }}</p>
                <p class="text-xs text-slate-500">Total facturado</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                <p class="text-2xl font-semibold text-emerald-600">${{ number_format($totalRecaudado, 2) }}</p>
                <p class="text-xs text-slate-500">Total recaudado</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Concepto</th>
                        <th class="px-4 py-3">Emisión</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recibos as $recibo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $recibo->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->conceptoCobro->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->fecha_emision->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($recibo->valor_final, 2) }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-50 text-emerald-700' => $recibo->estado === 'Pagado',
                                    'bg-amber-50 text-amber-700' => $recibo->estado === 'Pendiente',
                                    'bg-slate-100 text-slate-500' => $recibo->estado === 'Anulado',
                                ])>{{ $recibo->estado }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No hay recibos registrados para {{ $anio }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
