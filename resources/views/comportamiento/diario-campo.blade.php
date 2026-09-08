@extends('layouts.app')

@section('title', 'Diario de campo')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Diario de campo</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('comportamiento.diario-campo.store') }}" class="space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="grupo_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                        <select id="grupo_id" name="grupo_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($grupos as $grupo)
                                <option value="{{ $grupo->id }}">{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="contenido" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Contenido</label>
                    <textarea id="contenido" name="contenido" rows="4" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Registrar entrada
                </button>
            </form>
        </div>

        <div class="space-y-3">
            @forelse ($entradas as $entrada)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="font-medium text-slate-700">{{ $entrada->grupo->curso->grado->nombre }} · {{ $entrada->grupo->nombre }}</p>
                        <div class="flex items-center gap-3">
                            <p class="text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($entrada->fecha)->format('d/m/Y') }}</p>
                            <form method="POST" action="{{ route('comportamiento.diario-campo.destroy', $entrada) }}" onsubmit="return confirm('¿Eliminar esta entrada?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Eliminar</button>
                            </form>
                        </div>
                    </div>
                    <p class="text-sm text-slate-600">{{ $entrada->contenido }}</p>
                    <p class="mt-2 text-xs text-slate-400">{{ $entrada->docente->name }}</p>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                    Aún no hay entradas registradas.
                </p>
            @endforelse
        </div>
    </div>
@endsection
