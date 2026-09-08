@extends('layouts.app')

@section('title', 'Rendimiento')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Rendimiento</h1>

        @include('academico.estadisticas._filtro')

        @if (! $grupoSeleccionado || ! $periodoSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo y un período.
            </p>
        @else
            <div class="mb-6 grid gap-4 sm:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <p class="text-2xl font-semibold text-slate-800">{{ $general['conNota'] }}</p>
                    <p class="text-xs text-slate-500">Con nota</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <p class="text-2xl font-semibold text-emerald-600">{{ $general['aprobados'] }}</p>
                    <p class="text-xs text-slate-500">Aprobados</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <p class="text-2xl font-semibold text-rose-600">{{ $general['reprobados'] }}</p>
                    <p class="text-xs text-slate-500">Reprobados</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-4 text-center shadow-sm">
                    <p class="text-2xl font-semibold text-indigo-600">{{ $general['porcentaje'] }}%</p>
                    <p class="text-xs text-slate-500">Aprobación</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Área</th>
                            <th class="px-4 py-3">Promedio</th>
                            <th class="px-4 py-3">Aprobados</th>
                            <th class="px-4 py-3">Reprobados</th>
                            <th class="px-4 py-3">% Aprobación</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($porArea as $fila)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $fila['area']->nombre }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $fila['promedio'] !== null ? number_format($fila['promedio'], 1) : '—' }}</td>
                                <td class="px-4 py-3 text-emerald-600">{{ $fila['aprobados'] }}</td>
                                <td class="px-4 py-3 text-rose-600">{{ $fila['reprobados'] }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $fila['porcentaje'] }}%</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No hay áreas con calificaciones para este grupo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
