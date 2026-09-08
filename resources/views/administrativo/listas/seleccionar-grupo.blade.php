@extends('layouts.app')

@section('title', $tituloLabel)

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $tituloLabel }}</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($grupos->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Aún no hay grupos registrados.
                </p>
            @else
                <form method="GET" action="{{ route('administrativo.listas.por-grupo', $tipoSlug) }}" class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                        <select id="grupo" name="grupo" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($grupos as $grupo)
                                <option value="{{ $grupo->id }}">{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="sm:col-span-2 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Generar
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
