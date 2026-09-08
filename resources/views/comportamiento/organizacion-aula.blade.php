@extends('layouts.app')

@section('title', 'Organización del aula')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Organización del aula</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Asigna el puesto de cada estudiante dentro del salón.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="GET" action="{{ route('comportamiento.organizacion-aula.index') }}">
                <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                <select id="grupo" name="grupo" onchange="this.form.submit()" class="w-full max-w-sm rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <option value="" disabled {{ ! $grupoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                    @foreach ($grupos as $grupo)
                        <option value="{{ $grupo->id }}" @selected($grupoSeleccionado?->id === $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if (! $grupoSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo.
            </p>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Estudiante</th>
                            <th class="px-4 py-3">Puesto</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($matriculas as $matricula)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('comportamiento.organizacion-aula.puesto', $matricula) }}" class="flex items-center gap-2">
                                        @csrf @method('PUT')
                                        <input type="text" name="puesto" value="{{ $matricula->puesto }}" placeholder="Ej. Fila 2, puesto 3"
                                            class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                        <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-100">Guardar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="px-4 py-6 text-center text-slate-400">No hay estudiantes matriculados en este grupo.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
