@extends('layouts.app')

@section('title', 'Consolidados')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Consolidados</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Promedio por área de todos los períodos del año lectivo.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('academico.calificaciones.consolidados') }}" class="grid gap-4 sm:grid-cols-2">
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
        @elseif ($periodos->isEmpty())
            <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                No hay períodos registrados para el año {{ $anio }}.
            </p>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Estudiante</th>
                            @foreach ($areas as $area)
                                <th class="px-4 py-3">{{ $area->nombre }}</th>
                            @endforeach
                            <th class="px-4 py-3">Promedio general</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($filas as $fila)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $fila['estudiante']->nombreCompleto() }}</td>
                                @foreach ($areas as $area)
                                    @php $nota = $fila['notas']->get($area->id); @endphp
                                    <td class="px-4 py-3 {{ $nota !== null && $nota < $notaMinima ? 'text-rose-600 font-medium' : 'text-slate-600' }}">
                                        {{ $nota !== null ? number_format($nota, 1) : '—' }}
                                    </td>
                                @endforeach
                                <td class="px-4 py-3 font-semibold {{ $fila['promedio'] !== null && $fila['promedio'] < $notaMinima ? 'text-rose-600' : 'text-slate-700' }}">
                                    {{ $fila['promedio'] !== null ? number_format($fila['promedio'], 1) : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ $areas->count() + 2 }}" class="px-4 py-6 text-center text-slate-400">No hay estudiantes matriculados en este grupo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
