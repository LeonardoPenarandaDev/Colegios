@extends('layouts.app')

@section('title', 'Certificado por grupo')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Certificado por grupo</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('administrativo.certificado.por-grupo') }}" class="flex items-end gap-3">
                <div class="flex-1">
                    <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                    <select id="grupo" name="grupo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $grupoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($grupos as $grupo)
                            <option value="{{ $grupo->id }}" @selected($grupoSeleccionado?->id === $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($grupoSeleccionado)
                    <button type="button" onclick="window.print()" class="shrink-0 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Imprimir
                    </button>
                @endif
            </form>
        </div>

        @if (! $grupoSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo.
            </p>
        @else
            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Estudiante</th>
                            <th class="px-4 py-3">Documento</th>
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
                                <td class="px-4 py-3 text-slate-500">{{ $fila['estudiante']->numero_documento }}</td>
                                @foreach ($areas as $area)
                                    <td class="px-4 py-3 text-slate-600">{{ $fila['notas']->get($area->id) !== null ? number_format($fila['notas']->get($area->id), 1) : '—' }}</td>
                                @endforeach
                                <td class="px-4 py-3 font-semibold text-slate-700">{{ $fila['promedio'] !== null ? number_format($fila['promedio'], 1) : '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ $areas->count() + 3 }}" class="px-4 py-6 text-center text-slate-400">No hay estudiantes matriculados en este grupo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
