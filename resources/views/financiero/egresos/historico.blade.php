@extends('layouts.app')

@section('title', 'Histórico — Egresos')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Histórico de egresos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.egresos.historico') }}" class="flex items-end gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="mb-6 grid gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                <p class="text-xl font-semibold text-slate-800">${{ number_format($totalCompras, 2) }}</p>
                <p class="text-xs text-slate-500">Compras</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                <p class="text-xl font-semibold text-slate-800">${{ number_format($totalNomina, 2) }}</p>
                <p class="text-xs text-slate-500">Nómina</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                <p class="text-xl font-semibold text-slate-800">${{ number_format($totalCajaMenor, 2) }}</p>
                <p class="text-xs text-slate-500">Caja menor</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                <p class="text-xl font-semibold text-rose-600">${{ number_format($totalGeneral, 2) }}</p>
                <p class="text-xs text-slate-500">Total egresos</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Detalle</th>
                        <th class="px-4 py-3">Valor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($movimientos as $mov)
                        <tr>
                            <td class="px-4 py-3 text-slate-500">{{ $mov['fecha'] ? \Illuminate\Support\Carbon::parse($mov['fecha'])->format('d/m/Y') : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $mov['tipo'] }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $mov['detalle'] }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($mov['valor'], 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">No hay egresos registrados para {{ $anio }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
