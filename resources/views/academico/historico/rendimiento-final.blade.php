@extends('layouts.app')

@section('title', 'Rendimiento final')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Rendimiento final (año lectivo completo)</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('academico.historico.rendimiento-final') }}" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                    <select id="grupo" name="grupo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $grupoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($grupos as $grupo)
                            <option value="{{ $grupo->id }}" @selected($grupoSeleccionado?->id === $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="anio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo</label>
                    <input id="anio" name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        @if (! $grupoSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo.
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
