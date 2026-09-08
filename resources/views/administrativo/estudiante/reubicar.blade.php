@extends('layouts.app')

@section('title', 'Reubicar estudiantes')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Reubicar estudiantes</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Cambia el grupo asignado a un estudiante en su matrícula del año {{ now()->year }}.</p>

        <x-status-banner />

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Grupo actual</th>
                        <th class="px-4 py-3">Nuevo grupo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($matriculas as $matricula)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $matricula->grupo->curso->grado->nombre }} · {{ $matricula->grupo->nombre }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('administrativo.estudiante.reubicar.update', $matricula) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <select name="grupo_id" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                        @foreach ($grupos as $grupo)
                                            <option value="{{ $grupo->id }}" @selected($matricula->grupo_id === $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-100">Reubicar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">No hay matrículas activas para reubicar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
