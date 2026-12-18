@extends('layouts.app')

@section('title', $modoLabel)

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $modoLabel }}</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('academico.calificaciones.boletines.index', $modo) }}" class="grid gap-4 sm:grid-cols-2">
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

        @if (! $grupoSeleccionado || ! $periodoSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo y un período.
            </p>
        @elseif ($bloqueado)
            <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                Los boletines de este período todavía no están habilitados. Ve a
                <a href="{{ route('academico.calificaciones.periodos.index') }}" class="underline">Habilitar períodos</a> para activarlos.
            </p>
        @elseif ($modo === 'generar')
            @php
                $paramsPdf = ['grupo' => $grupoSeleccionado->id, 'periodo' => $periodoSeleccionado->id];
            @endphp

            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-semibold text-slate-800">Revisión antes de generar</h2>
                        <p class="mt-1 text-xs text-slate-500">
                            {{ $grupoSeleccionado->curso->grado->nombre }} · {{ $grupoSeleccionado->nombre }} — {{ $periodoSeleccionado->nombre }} ({{ $periodoSeleccionado->anio_lectivo }}) · {{ $filas->count() }} estudiantes
                        </p>
                    </div>
                    @if ($filas->isNotEmpty())
                        <a href="{{ route('academico.calificaciones.boletines.pdf', $paramsPdf) }}" target="_blank" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            ⬇ Descargar PDF del grupo
                        </a>
                    @endif
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @if ($faltantes->isEmpty())
                        <p class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">✓ Todas las áreas tienen las notas del período completas.</p>
                    @else
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800">
                            <p class="font-medium">Notas pendientes en este período:</p>
                            <ul class="mt-1 list-disc pl-5 text-xs">
                                @foreach ($faltantes as $f)
                                    <li>{{ $f['area'] }} ({{ $f['docente'] }}): faltan {{ $f['faltan'] }}</li>
                                @endforeach
                            </ul>
                            <p class="mt-1 text-xs">Puedes generar igual; esas áreas saldrán sin nota.</p>
                        </div>
                    @endif

                    <div class="rounded-lg border px-3 py-2 text-sm {{ $observacionesRegistradas >= $filas->count() && $filas->isNotEmpty() ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-slate-200 bg-slate-50 text-slate-600' }}">
                        Comportamiento y observación del director de grupo: <b>{{ $observacionesRegistradas }} de {{ $filas->count() }}</b> estudiantes.
                        <a href="{{ route('academico.calificaciones.boletines.observaciones', $paramsPdf) }}" class="block text-xs font-medium text-indigo-600 hover:underline">Registrar / editar →</a>
                    </div>

                    @if ($areasSinDesempenos->isNotEmpty())
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-800 sm:col-span-2">
                            Sin desempeños en el catálogo para {{ $grupoSeleccionado->curso->grado->nombre }} en este período:
                            <b>{{ $areasSinDesempenos->implode(', ') }}</b>. Esas áreas saldrán solo con la nota.
                            <a href="{{ route('academico.desempenos.editar') }}" class="text-xs font-medium text-indigo-600 hover:underline">Registrar desempeños →</a>
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Estudiante</th>
                            <th class="px-4 py-3">Promedio</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($filas as $fila)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $fila['estudiante']->nombreCompleto() }}</td>
                                <td class="px-4 py-3 font-semibold {{ $fila['promedio'] !== null && $fila['promedio'] < $notaMinima ? 'text-rose-600' : 'text-slate-700' }}">
                                    {{ $fila['promedio'] !== null ? number_format($fila['promedio'], 1) : '—' }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('academico.calificaciones.boletines.pdf', $paramsPdf + ['estudiante' => $fila['estudiante']->id]) }}" target="_blank" class="rounded-lg border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50">
                                        Boletín PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">No hay estudiantes matriculados en este grupo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Estudiante</th>
                            @foreach ($areas as $area)
                                <th class="px-4 py-3">{{ $area->nombre }}</th>
                            @endforeach
                            <th class="px-4 py-3">Promedio</th>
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
