@extends('layouts.app')

@section('title', 'Devoluciones')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Devoluciones</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($ordenes->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    No hay órdenes de compra en estado "Recibida" para devolver.
                </p>
            @else
                <form method="POST" action="{{ route('financiero.egresos.devoluciones.store') }}" class="grid gap-4 sm:grid-cols-4">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Orden de compra</label>
                        <select name="orden_compra_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($ordenes as $orden)
                                <option value="{{ $orden->id }}">{{ $orden->proveedor->nombre }} — {{ $orden->fecha->format('d/m/Y') }} (${{ number_format($orden->valor, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Valor</label>
                        <input name="valor" type="number" step="0.01" min="0" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Motivo</label>
                        <input name="motivo" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            Registrar devolución
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Proveedor</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($devoluciones as $devolucion)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $devolucion->ordenCompra->proveedor->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $devolucion->fecha->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $devolucion->motivo }}</td>
                            <td class="px-4 py-3 font-semibold text-rose-600">${{ number_format($devolucion->valor, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.egresos.devoluciones.destroy', $devolucion) }}" onsubmit="return confirm('¿Eliminar esta devolución?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay devoluciones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
