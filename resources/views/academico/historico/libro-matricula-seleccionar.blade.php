@extends('layouts.app')

@section('title', 'Libro de matrícula')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Libro de matrícula</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($grupos->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Aún no hay grupos registrados.
                </p>
            @else
                <form method="GET" action="{{ route('academico.historico.libro-matricula') }}" class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                        <select id="grupo" name="grupo" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($grupos as $grupo)
                                <option value="{{ $grupo->id }}">{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="anio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo</label>
                        <input id="anio" name="anio" type="number" value="{{ $anio }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div class="sm:col-span-3">
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400 sm:w-auto sm:px-6">
                            Generar
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
