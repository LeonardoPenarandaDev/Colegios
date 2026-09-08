@extends('layouts.app')

@section('title', $modoLabel)

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $modoLabel }}</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">
            @if ($modo === 'cuadro-honor')
                Los {{ $cupo }} estudiantes con mejor promedio del grupo en el período.
            @else
                Estudiantes con promedio igual o superior a {{ number_format($umbral, 1) }}.
            @endif
        </p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('academico.estimulos.index', $modo) }}" class="grid gap-4 sm:grid-cols-2">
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
        @else
            <div class="space-y-3">
                @forelse ($destacados as $i => $fila)
                    <div class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-lg">
                            🏅
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-slate-700">{{ $fila['estudiante']->nombreCompleto() }}</p>
                            @if ($modo === 'cuadro-honor')
                                <p class="text-xs text-slate-400">Puesto {{ $i + 1 }}</p>
                            @endif
                        </div>
                        <p class="text-lg font-semibold text-emerald-600">{{ number_format($fila['promedio'], 1) }}</p>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                        Ningún estudiante cumple el criterio todavía para este grupo y período.
                    </p>
                @endforelse
            </div>
        @endif
    </div>
@endsection
