@extends('layouts.app')

@section('title', $categoriaLabel)

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $categoriaLabel }}</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('comportamiento.actas.store', $categoriaSlug) }}" class="space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                        <input id="titulo" name="titulo" type="text" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="asistentes" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asistentes (uno por línea)</label>
                    <textarea id="asistentes" name="asistentes" rows="3" placeholder="Un nombre por línea, para generar una línea de firma por asistente al imprimir"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label for="desarrollo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Desarrollo de la reunión</label>
                    <textarea id="desarrollo" name="desarrollo" rows="4" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <div>
                    <label for="compromisos" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Compromisos</label>
                    <textarea id="compromisos" name="compromisos" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Guardar acta
                </button>
            </form>
        </div>

        <div class="space-y-3">
            @forelse ($actas as $acta)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-2 flex items-center justify-between">
                        <p class="font-medium text-slate-700">{{ $acta->titulo }}</p>
                        <div class="flex items-center gap-3">
                            <p class="text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($acta->fecha)->format('d/m/Y') }}</p>
                            <a href="{{ route('comportamiento.actas.imprimir', $acta) }}" target="_blank" class="text-xs text-indigo-600 hover:underline">🖨 Imprimir / PDF</a>
                            <form method="POST" action="{{ route('comportamiento.actas.destroy', $acta) }}" onsubmit="return confirm('¿Eliminar esta acta?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Eliminar</button>
                            </form>
                        </div>
                    </div>
                    @if ($acta->asistentes)
                        <p class="mb-1 text-xs text-slate-500"><span class="font-medium">Asistentes:</span> {{ $acta->asistentes }}</p>
                    @endif
                    <p class="text-sm text-slate-600">{{ $acta->desarrollo }}</p>
                    @if ($acta->compromisos)
                        <p class="mt-2 text-sm text-slate-600"><span class="font-medium text-slate-700">Compromisos:</span> {{ $acta->compromisos }}</p>
                    @endif
                    <p class="mt-2 text-xs text-slate-400">Registrada por {{ $acta->registradoPor->name ?? '—' }}</p>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                    Aún no hay actas registradas.
                </p>
            @endforelse
        </div>
    </div>
@endsection
