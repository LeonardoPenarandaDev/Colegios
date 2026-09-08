@extends('layouts.app')

@section('title', 'Tarjeta de invitación')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Tarjeta de invitación — Grado {{ $anio }}</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($graduados->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    No hay graduados registrados para {{ $anio }}.
                </p>
            @else
                <form method="GET" action="{{ route('administrativo.graduados.invitacion') }}" class="space-y-4">
                    <input type="hidden" name="anio" value="{{ $anio }}">

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                            <input id="fecha" name="fecha" type="date" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="hora" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora</label>
                            <input id="hora" name="hora" type="time"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="lugar" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Lugar</label>
                            <input id="lugar" name="lugar" type="text" required placeholder="Auditorio institucional"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>

                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Generar tarjeta
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
