@extends('layouts.app')

@section('title', 'Orden de compras')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Órdenes de compra</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($proveedores->isEmpty() || $categorias->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Primero registra al menos un proveedor activo y una categoría de gasto.
                </p>
            @else
                <form method="POST" action="{{ route('financiero.egresos.ordenes.store') }}" class="grid gap-4 sm:grid-cols-4">
                    @csrf
                    <div>
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Proveedor</label>
                        <select name="proveedor_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Categoría de gasto</label>
                        <select name="categoria_gasto_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Requisición (opcional)</label>
                        <select name="requisicion_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">-Ninguna-</option>
                            @foreach ($requisiciones as $req)
                                <option value="{{ $req->id }}">{{ $req->solicitante }} — {{ $req->fecha->format('d/m/Y') }}</option>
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
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                        <input name="descripcion" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            Generar orden
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Proveedor</th>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($ordenes as $orden)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $orden->proveedor->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $orden->categoriaGasto->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $orden->descripcion }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $orden->fecha->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($orden->valor, 2) }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('financiero.egresos.ordenes.actualizar-estado', $orden) }}">
                                    @csrf @method('PUT')
                                    <select name="estado" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        @foreach (\App\Models\OrdenCompra::ESTADOS as $estado)
                                            <option value="{{ $estado }}" @selected($orden->estado === $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.egresos.ordenes.destroy', $orden) }}" onsubmit="return confirm('¿Eliminar esta orden de compra?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Aún no hay órdenes de compra registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
