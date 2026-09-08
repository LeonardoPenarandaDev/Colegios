@extends('layouts.app')

@section('title', 'Configuración inicial — Ingresos')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Configuración inicial — Conceptos de cobro</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('financiero.ingresos.conceptos.store') }}" class="grid gap-4 sm:grid-cols-4">
                @csrf
                <div class="sm:col-span-2">
                    <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Concepto</label>
                    <input id="nombre" name="nombre" type="text" placeholder="Ej. Matrícula, Pensión..." required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="periodicidad" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Periodicidad</label>
                    <select id="periodicidad" name="periodicidad" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\ConceptoCobro::PERIODICIDADES as $p)
                            <option value="{{ $p }}">{{ $p }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="valor" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Valor</label>
                    <input id="valor" name="valor" type="number" step="0.01" min="0" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-4">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Agregar concepto
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Concepto</th>
                        <th class="px-4 py-3">Periodicidad</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($conceptos as $concepto)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $concepto->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $concepto->periodicidad }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($concepto->valor, 2) }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('financiero.ingresos.conceptos.toggle', $concepto) }}">
                                    @csrf
                                    <button type="submit" class="rounded-full px-2 py-0.5 text-xs font-medium {{ $concepto->activo ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $concepto->activo ? 'Activo' : 'Inactivo' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.ingresos.conceptos.destroy', $concepto) }}" onsubmit="return confirm('¿Eliminar este concepto?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay conceptos de cobro registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
