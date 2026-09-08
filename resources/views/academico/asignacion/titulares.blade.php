@extends('layouts.app')

@section('title', 'Titulares de grupo')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Titulares de grupo</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Docente director/titular a cargo de cada grupo.</p>

        <x-status-banner />

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Grupo</th>
                        <th class="px-4 py-3">Curso</th>
                        <th class="px-4 py-3">Titular</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($grupos as $grupo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $grupo->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $grupo->curso->label() }}</td>
                            <td class="px-4 py-3" colspan="2">
                                <form method="POST" action="{{ route('academico.asignacion.titulares.update', $grupo) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <select name="director_id" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                        <option value="">Sin asignar</option>
                                        @foreach ($docentes as $docente)
                                            <option value="{{ $docente->id }}" @selected($grupo->director_id === $docente->id)>{{ $docente->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-100">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay grupos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
