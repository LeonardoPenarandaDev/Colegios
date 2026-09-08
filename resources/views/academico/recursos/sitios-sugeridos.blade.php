@extends('layouts.app')

@section('title', 'Sitios sugeridos')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Sitios sugeridos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.recursos.sitios-sugeridos.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                        <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $editando->titulo ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="area_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Área (opcional)</label>
                        <select id="area_id" name="area_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">General</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}" @selected((string) old('area_id', $editando->area_id ?? '') === (string) $area->id)>{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="url" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">URL</label>
                    <input id="url" name="url" type="url" placeholder="https://" value="{{ old('url', $editando->url ?? '') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @error('url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('descripcion', $editando->descripcion ?? '') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar' : 'Agregar' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.recursos.sitios-sugeridos.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Área</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sitios as $sitio)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $sitio->titulo }}
                                @if ($sitio->descripcion)
                                    <p class="text-xs font-normal text-slate-400">{{ $sitio->descripcion }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $sitio->area->nombre ?? 'General' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ $sitio->url }}" target="_blank" class="text-indigo-600 hover:underline">Visitar</a>
                                <a href="{{ route('academico.recursos.sitios-sugeridos.index', ['editar' => $sitio->id]) }}" class="ml-3 text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.recursos.sitios-sugeridos.destroy', $sitio) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este sitio?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Aún no hay sitios sugeridos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
