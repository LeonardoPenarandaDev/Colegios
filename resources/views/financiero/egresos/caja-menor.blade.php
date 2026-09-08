@extends('layouts.app')

@section('title', 'Caja menor')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Caja menor</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('financiero.egresos.caja-menor.store') }}" class="grid gap-4 sm:grid-cols-4">
                @csrf
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                    <input name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo</label>
                    <select name="tipo" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\CajaMenor::TIPOS as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Valor</label>
                    <input name="valor" type="number" step="0.01" min="0.01" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Registrar
                    </button>
                </div>
                <div class="sm:col-span-4">
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Concepto</label>
                    <input name="concepto" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
            <p class="text-2xl font-semibold {{ $saldoActual >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">${{ number_format($saldoActual, 2) }}</p>
            <p class="text-xs text-slate-500">Saldo actual</p>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Concepto</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3">Saldo</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($movimientos as $movimiento)
                        <tr>
                            <td class="px-4 py-3 text-slate-500">{{ $movimiento->fecha->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $movimiento->concepto }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $movimiento->tipo === 'Entrada' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $movimiento->tipo }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($movimiento->valor, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-700">${{ number_format($movimiento->saldo_acumulado, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.egresos.caja-menor.destroy', $movimiento) }}" onsubmit="return confirm('¿Eliminar este movimiento?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aún no hay movimientos de caja menor.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
