@extends('layouts.app')

@section('title', 'Seguimiento — '.$usuario->name)

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('administrativo.personal.index', $rolSlug) }}" class="mb-4 inline-block text-sm text-indigo-600 hover:underline">← Volver a {{ $rolLabel }}</a>
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Seguimiento de {{ $usuario->name }}</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('administrativo.personal.seguimiento.store', [$rolSlug, $usuario]) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha', now()->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('descripcion') }}</textarea>
                </div>

                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Registrar
                </button>
            </form>
        </div>

        <div class="space-y-3">
            @forelse ($seguimientos as $seguimiento)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="mb-1 flex items-center justify-between">
                        <p class="text-xs font-medium text-slate-500">{{ \Illuminate\Support\Carbon::parse($seguimiento->fecha)->format('d/m/Y') }}</p>
                        <form method="POST" action="{{ route('administrativo.personal.seguimiento.destroy', [$rolSlug, $usuario, $seguimiento]) }}" onsubmit="return confirm('¿Eliminar este seguimiento?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline">Eliminar</button>
                        </form>
                    </div>
                    <p class="text-sm text-slate-700">{{ $seguimiento->descripcion }}</p>
                    @if ($seguimiento->registradoPor)
                        <p class="mt-1 text-xs text-slate-400">Registrado por {{ $seguimiento->registradoPor->name }}</p>
                    @endif
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                    Aún no hay seguimientos registrados.
                </p>
            @endforelse
        </div>
    </div>
@endsection
