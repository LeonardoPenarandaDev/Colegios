@extends('layouts.app')

@section('title', 'Consultas — Egresos')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Consultas — Órdenes de compra por proveedor</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.egresos.consultas') }}" class="flex items-end gap-3">
                <div class="flex-1">
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Proveedor</label>
                    <select name="proveedor" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $proveedorSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}" @selected($proveedorSeleccionado?->id === $proveedor->id)>{{ $proveedor->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if (! $proveedorSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un proveedor.
            </p>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Fecha</th>
                            <th class="px-4 py-3">Categoría</th>
                            <th class="px-4 py-3">Descripción</th>
                            <th class="px-4 py-3">Valor</th>
                            <th class="px-4 py-3">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($ordenes as $orden)
                            <tr>
                                <td class="px-4 py-3 text-slate-500">{{ $orden->fecha->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $orden->categoriaGasto->nombre }}</td>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $orden->descripcion }}</td>
                                <td class="px-4 py-3 text-slate-600">${{ number_format($orden->valor, 2) }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $orden->estado }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Este proveedor no tiene órdenes de compra registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
