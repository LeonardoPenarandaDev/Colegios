@extends('layouts.app')

@section('title', 'Reportes financieros')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Reportes financieros — Estado de resultados</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.contable.reportes') }}" class="flex items-end gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Ingresos por concepto</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($ingresosPorConcepto as $concepto => $valor)
                        <tr>
                            <td class="px-4 py-2 text-slate-700">{{ $concepto }}</td>
                            <td class="px-4 py-2 text-right text-emerald-600">${{ number_format($valor, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-4 text-center text-slate-400">Sin ingresos registrados en {{ $anio }}.</td></tr>
                    @endforelse
                    <tr class="bg-slate-50 font-semibold">
                        <td class="px-4 py-2 text-slate-700">Total ingresos</td>
                        <td class="px-4 py-2 text-right text-emerald-700">${{ number_format($totalIngresos, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Egresos por categoría</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($egresosPorCategoria as $categoria => $valor)
                        <tr>
                            <td class="px-4 py-2 text-slate-700">{{ $categoria }}</td>
                            <td class="px-4 py-2 text-right text-rose-600">${{ number_format($valor, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-4 text-center text-slate-400">Sin egresos registrados en {{ $anio }}.</td></tr>
                    @endforelse
                    <tr class="bg-slate-50 font-semibold">
                        <td class="px-4 py-2 text-slate-700">Total egresos</td>
                        <td class="px-4 py-2 text-right text-rose-700">${{ number_format($totalEgresos, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
            <p class="text-2xl font-semibold {{ $resultado >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">${{ number_format($resultado, 2) }}</p>
            <p class="text-xs text-slate-500">Resultado neto (ingresos − egresos)</p>
        </div>
    </div>
@endsection
