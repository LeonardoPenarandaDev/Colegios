@extends('layouts.app')

@section('title', 'Sedes')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Sedes</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.colegio.sedes.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre</label>
                        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $editando->nombre ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="telefono" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Teléfono</label>
                        <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $editando->telefono ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="direccion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Dirección</label>
                    <input id="direccion" name="direccion" type="text" value="{{ old('direccion', $editando->direccion ?? '') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="principal" value="1" @checked(old('principal', $editando->principal ?? false)) class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    Es la sede principal
                </label>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar sede' : 'Agregar sede' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.colegio.sedes.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">
                            Cancelar
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Dirección</th>
                        <th class="px-4 py-3">Teléfono</th>
                        <th class="px-4 py-3">Principal</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sedes as $sede)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $sede->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sede->direccion ?: '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sede->telefono ?: '—' }}</td>
                            <td class="px-4 py-3">
                                @if ($sede->principal)
                                    <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700">Sí</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.colegio.sedes.index', ['editar' => $sede->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.colegio.sedes.destroy', $sede) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar esta sede?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay sedes registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
