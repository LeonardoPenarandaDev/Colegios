@extends('layouts.app')

@section('title', 'Asistencia a capacitación')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Asistencia a capacitación</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Genera una planilla en blanco para que directivos, administrativos y docentes firmen su asistencia.</p>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('administrativo.listas.asistencia-capacitacion') }}" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="tema" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tema de la capacitación</label>
                    <input id="tema" name="tema" type="text" required placeholder="Ej. Manejo del SIEE"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                    <input id="fecha" name="fecha" type="date" required value="{{ now()->format('Y-m-d') }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <button type="submit" class="sm:col-span-2 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Generar planilla
                </button>
            </form>
        </div>
    </div>
@endsection
