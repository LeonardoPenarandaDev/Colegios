@extends('layouts.app')

@section('title', $categoriaLabel)

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $categoriaLabel }}</h1>

        <x-status-banner />

        @unless (in_array(auth()->user()->role, [\App\Enums\UserRole::Estudiante, \App\Enums\UserRole::Acudiente]))
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="POST" action="{{ route('academico.planeacion.store', $categoriaSlug) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div>
                    <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                    <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $editando->titulo ?? '') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('descripcion', $editando->descripcion ?? '') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="fecha_inicio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha inicio</label>
                        <input id="fecha_inicio" name="fecha_inicio" type="date" value="{{ old('fecha_inicio', $editando->fecha_inicio ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="fecha_fin" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha fin (opcional)</label>
                        <input id="fecha_fin" name="fecha_fin" type="date" value="{{ old('fecha_fin', $editando->fecha_fin ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="responsable_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Responsable</label>
                        <select id="responsable_id" name="responsable_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">Sin asignar</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" @selected((string) old('responsable_id', $editando->responsable_id ?? '') === (string) $usuario->id)>{{ $usuario->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @error('fecha_fin')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar' : 'Agregar' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.planeacion.index', $categoriaSlug) }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>
        @endunless

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Fechas</th>
                        <th class="px-4 py-3">Responsable</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($eventos as $evento)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $evento->titulo }}
                                @if ($evento->descripcion)
                                    <p class="text-xs font-normal text-slate-400">{{ $evento->descripcion }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($evento->fecha_inicio)->format('d/m/Y') }}
                                @if ($evento->fecha_fin)
                                    – {{ \Illuminate\Support\Carbon::parse($evento->fecha_fin)->format('d/m/Y') }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $evento->responsable->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                @unless (in_array(auth()->user()->role, [\App\Enums\UserRole::Estudiante, \App\Enums\UserRole::Acudiente]))
                                    <a href="{{ route('academico.planeacion.index', [$categoriaSlug, 'editar' => $evento->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                    <form method="POST" action="{{ route('academico.planeacion.destroy', $evento) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este evento?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay eventos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
