@extends('layouts.app')

@section('title', 'Presupuesto de gastos')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Presupuesto de gastos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.egresos.presupuesto') }}" class="flex items-end gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($categorias->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Crea primero categorías de gasto en Configuración inicial.
                </p>
            @else
                <form method="POST" action="{{ route('financiero.egresos.presupuesto.store') }}" class="flex items-end gap-3">
                    @csrf
                    <input type="hidden" name="anio" value="{{ $anio }}">
                    <div class="flex-1">
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Categoría</label>
                        <select name="categoria_gasto_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Valor presupuestado</label>
                        <input name="valor_presupuestado" type="number" step="0.01" min="0" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="shrink-0 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Guardar
                    </button>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3">Presupuestado</th>
                        <th class="px-4 py-3">Ejecutado</th>
                        <th class="px-4 py-3">% Ejecución</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($presupuestos as $presupuesto)
                        @php
                            $ejecutado = (float) ($ejecutadoPorCategoria[$presupuesto->categoria_gasto_id] ?? 0);
                            $porcentaje = $presupuesto->valor_presupuestado > 0 ? round($ejecutado / $presupuesto->valor_presupuestado * 100) : 0;
                        @endphp
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $presupuesto->categoriaGasto->nombre }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($presupuesto->valor_presupuestado, 2) }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($ejecutado, 2) }}</td>
                            <td class="px-4 py-3 {{ $porcentaje > 100 ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">{{ $porcentaje }}%</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.egresos.presupuesto.destroy', $presupuesto) }}" onsubmit="return confirm('¿Eliminar este presupuesto?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No hay presupuesto definido para {{ $anio }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
