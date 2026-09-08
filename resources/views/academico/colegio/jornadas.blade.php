@extends('layouts.app')

@section('title', 'Jornadas')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Jornadas</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.colegio.jornadas.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre</label>
                        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $editando->nombre ?? '') }}" required placeholder="Mañana, Tarde, Única..."
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="hora_inicio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora inicio</label>
                        <input id="hora_inicio" name="hora_inicio" type="time" value="{{ old('hora_inicio', $editando ? substr($editando->hora_inicio, 0, 5) : '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="hora_fin" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora fin</label>
                        <input id="hora_fin" name="hora_fin" type="time" value="{{ old('hora_fin', $editando ? substr($editando->hora_fin, 0, 5) : '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar jornada' : 'Agregar jornada' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.colegio.jornadas.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Hora inicio</th>
                        <th class="px-4 py-3">Hora fin</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($jornadas as $jornada)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $jornada->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $jornada->hora_inicio ? substr($jornada->hora_inicio, 0, 5) : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $jornada->hora_fin ? substr($jornada->hora_fin, 0, 5) : '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.colegio.jornadas.index', ['editar' => $jornada->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.colegio.jornadas.destroy', $jornada) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar esta jornada?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay jornadas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
