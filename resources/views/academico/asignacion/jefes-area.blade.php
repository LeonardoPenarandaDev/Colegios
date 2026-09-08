@extends('layouts.app')

@section('title', 'Jefes de área')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Jefes de área</h1>

        <x-status-banner />

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Área</th>
                        <th class="px-4 py-3">Jefe de área</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($areas as $area)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $area->nombre }}</td>
                            <td class="px-4 py-3" colspan="2">
                                <form method="POST" action="{{ route('academico.asignacion.jefes-area.update', $area) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <select name="jefe_id" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                        <option value="">Sin asignar</option>
                                        @foreach ($docentes as $docente)
                                            <option value="{{ $docente->id }}" @selected($area->jefe_id === $docente->id)>{{ $docente->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700 hover:bg-indigo-100">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Aún no hay áreas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
