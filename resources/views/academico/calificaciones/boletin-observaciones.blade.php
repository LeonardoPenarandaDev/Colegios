@extends('layouts.app')

@section('title', 'Comportamiento y observaciones del boletín')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-1 text-lg font-semibold text-slate-800">Comportamiento y observaciones del boletín</h1>
        <p class="mb-6 text-sm text-slate-500">Lo registra el director de grupo por estudiante y período. Aparece en el boletín en la fila de Comportamiento y en el recuadro de observación.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="GET" action="{{ route('academico.calificaciones.boletines.observaciones') }}" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                    <select id="grupo" name="grupo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $grupoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($grupos as $grupo)
                            <option value="{{ $grupo->id }}" @selected($grupoSeleccionado?->id === $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                        @endforeach
                    </select>
                    @if ($grupos->isEmpty())
                        <p class="mt-1 text-xs text-slate-400">No eres director(a) de ningún grupo.</p>
                    @endif
                </div>
                <div>
                    <label for="periodo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Período</label>
                    <select id="periodo" name="periodo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $periodoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($periodos as $periodo)
                            <option value="{{ $periodo->id }}" @selected($periodoSeleccionado?->id === $periodo->id)>{{ $periodo->nombre }} ({{ $periodo->anio_lectivo }})</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if ($errors->any())
            <p class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ $errors->first() }}</p>
        @endif

        @if ($grupoSeleccionado && $periodoSeleccionado)
            <form method="POST" action="{{ route('academico.calificaciones.boletines.observaciones.store') }}">
                @csrf
                <input type="hidden" name="grupo_id" value="{{ $grupoSeleccionado->id }}">
                <input type="hidden" name="periodo_id" value="{{ $periodoSeleccionado->id }}">

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Estudiante</th>
                                <th class="px-4 py-3">Comportamiento (0.0–5.0)</th>
                                <th class="px-4 py-3">Observación del director de grupo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($matriculas as $matricula)
                                @php $registro = $registradas->get($matricula->id); @endphp
                                <tr class="align-top">
                                    <td class="px-4 py-3 font-medium text-slate-700">{{ $matricula->estudiante->apellidos }} {{ $matricula->estudiante->nombres }}</td>
                                    <td class="px-4 py-3">
                                        <input type="number" step="0.1" min="0" max="5" name="comportamiento[{{ $matricula->id }}]"
                                            value="{{ old('comportamiento.'.$matricula->id, $registro->nota_comportamiento ?? '') }}"
                                            class="w-24 rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    </td>
                                    <td class="px-4 py-3">
                                        <textarea name="observacion[{{ $matricula->id }}]" rows="2" maxlength="2000"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('observacion.'.$matricula->id, $registro->observacion ?? '') }}</textarea>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">No hay estudiantes activos en este grupo para el año {{ $periodoSeleccionado->anio_lectivo }}.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($matriculas->isNotEmpty())
                    <button type="submit" class="mt-4 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Guardar
                    </button>
                @endif
            </form>
        @else
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo y un período.
            </p>
        @endif
    </div>
@endsection
