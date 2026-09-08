@extends('layouts.app')

@section('title', 'Consultar planillas')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Consultar planillas</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="GET" action="{{ route('academico.calificaciones.planillas.index') }}" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="asignacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asignación (área · grupo · docente)</label>
                    <select id="asignacion" name="asignacion" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $asignacionSeleccionada ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($asignaciones as $asignacion)
                            <option value="{{ $asignacion->id }}" @selected($asignacionSeleccionada?->id === $asignacion->id)>{{ $asignacion->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="periodo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Período</label>
                    <select id="periodo" name="periodo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $periodoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($periodos as $periodo)
                            <option value="{{ $periodo->id }}" @selected($periodoSeleccionado?->id === $periodo->id)>{{ $periodo->nombre }} ({{ $periodo->anio_lectivo }}) {{ $periodo->abierto ? '' : '· cerrado' }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @error('periodo_id')
            <p class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ $message }}</p>
        @enderror

        @if ($asignacionSeleccionada && $periodoSeleccionado)
            @if (! $periodoSeleccionado->abierto)
                <p class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Este período está deshabilitado para registrar notas. Puedes consultarlas pero no guardarlas hasta que se habilite en
                    <a href="{{ route('academico.calificaciones.periodos.index') }}" class="underline">Habilitar períodos</a>.
                </p>
            @endif

            <form method="POST" action="{{ route('academico.calificaciones.planillas.store') }}">
                @csrf
                <input type="hidden" name="asignacion_id" value="{{ $asignacionSeleccionada->id }}">
                <input type="hidden" name="periodo_id" value="{{ $periodoSeleccionado->id }}">

                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Estudiante</th>
                                <th class="px-4 py-3">Nota (0.0–5.0)</th>
                                <th class="px-4 py-3">Observación</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($matriculas as $matricula)
                                @php $calificacion = $calificaciones->get($matricula->id); @endphp
                                <tr>
                                    <td class="px-4 py-3 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                                    <td class="px-4 py-3">
                                        <input type="number" step="0.1" min="0" max="5" name="notas[{{ $matricula->id }}]"
                                            value="{{ old('notas.'.$matricula->id, $calificacion->valor ?? '') }}"
                                            class="w-24 rounded-lg border px-3 py-1.5 text-sm focus:outline-none focus:ring-1 {{ $calificacion && $calificacion->valor < $notaMinima ? 'border-rose-300 focus:border-rose-500 focus:ring-rose-500' : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-500' }}">
                                    </td>
                                    <td class="px-4 py-3">
                                        <input type="text" name="observaciones[{{ $matricula->id }}]" value="{{ old('observaciones.'.$matricula->id, $calificacion->observacion ?? '') }}"
                                            class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">No hay estudiantes matriculados en este grupo para el año {{ $periodoSeleccionado->anio_lectivo }}.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($matriculas->isNotEmpty())
                    <button type="submit" class="mt-4 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Guardar planilla
                    </button>
                @endif
            </form>
        @else
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona una asignación y un período para ver o registrar las notas.
            </p>
        @endif
    </div>
@endsection
