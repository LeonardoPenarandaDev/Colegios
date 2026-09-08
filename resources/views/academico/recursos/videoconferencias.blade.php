@extends('layouts.app')

@section('title', 'Videoconferencia')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Videoconferencia</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.recursos.videoconferencias.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div>
                    <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                    <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $editando->titulo ?? '') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="fecha_hora" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha y hora</label>
                        <input id="fecha_hora" name="fecha_hora" type="datetime-local" value="{{ old('fecha_hora', $editando ? \Illuminate\Support\Carbon::parse($editando->fecha_hora)->format('Y-m-d\TH:i') : '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="asignacion_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asignación (opcional)</label>
                        <select id="asignacion_id" name="asignacion_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">General / sin asignación</option>
                            @foreach ($asignaciones as $asignacion)
                                <option value="{{ $asignacion->id }}" @selected((string) old('asignacion_id', $editando->asignacion_id ?? '') === (string) $asignacion->id)>{{ $asignacion->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="enlace" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Enlace</label>
                    <input id="enlace" name="enlace" type="url" placeholder="https://" value="{{ old('enlace', $editando->enlace ?? '') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @error('enlace') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar' : 'Agregar' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.recursos.videoconferencias.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Fecha y hora</th>
                        <th class="px-4 py-3">Asignación</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($videoconferencias as $video)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $video->titulo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($video->fecha_hora)->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $video->asignacion?->label() ?? 'General' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ $video->enlace }}" target="_blank" class="text-indigo-600 hover:underline">Unirse</a>
                                <a href="{{ route('academico.recursos.videoconferencias.index', ['editar' => $video->id]) }}" class="ml-3 text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.recursos.videoconferencias.destroy', $video) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar esta videoconferencia?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay videoconferencias programadas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
