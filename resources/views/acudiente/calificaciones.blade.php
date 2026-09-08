@extends('layouts.app')

@section('title', 'Calificaciones')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Calificaciones de {{ $hijoActual->nombreCompleto() }}</h1>

        @include('acudiente._selector-hijo')

        @if (! $matricula)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                No tiene una matrícula registrada en {{ $anio }}.
            </p>
        @else
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('acudiente.calificaciones') }}" class="flex items-end gap-3">
                    <input type="hidden" name="hijo" value="{{ $hijoActual->id }}">
                    <div class="flex-1">
                        <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Período</label>
                        <select name="periodo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled {{ ! $periodoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                            @foreach ($periodos as $periodo)
                                <option value="{{ $periodo->id }}" @selected($periodoSeleccionado?->id === $periodo->id)>{{ $periodo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>

            @if ($fila)
                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        {{ $periodoSeleccionado->nombre }}
                    </div>
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-2">Área</th>
                                <th class="px-4 py-2">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($areas as $area)
                                <tr>
                                    <td class="px-4 py-2 text-slate-700">{{ $area->nombre }}</td>
                                    <td class="px-4 py-2 text-slate-600">{{ $fila['notas']->get($area->id) !== null ? number_format($fila['notas']->get($area->id), 1) : '—' }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-slate-50 font-semibold">
                                <td class="px-4 py-2 text-slate-700">Promedio</td>
                                <td class="px-4 py-2 text-slate-700">{{ $fila['promedio'] !== null ? number_format($fila['promedio'], 1) : '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif

            @if ($filaConsolidada)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        Consolidado del año {{ $anio }}
                    </div>
                    <table class="w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-4 py-2">Área</th>
                                <th class="px-4 py-2">Promedio</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($areas as $area)
                                <tr>
                                    <td class="px-4 py-2 text-slate-700">{{ $area->nombre }}</td>
                                    <td class="px-4 py-2 text-slate-600">{{ $filaConsolidada['notas']->get($area->id) !== null ? number_format($filaConsolidada['notas']->get($area->id), 1) : '—' }}</td>
                                </tr>
                            @endforeach
                            <tr class="bg-slate-50 font-semibold">
                                <td class="px-4 py-2 text-slate-700">Promedio general</td>
                                <td class="px-4 py-2 text-slate-700">{{ $filaConsolidada['promedio'] !== null ? number_format($filaConsolidada['promedio'], 1) : '—' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
@endsection
