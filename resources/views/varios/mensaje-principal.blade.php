@extends('layouts.app')

@section('title', 'Mensaje de la página principal')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Mensaje de la página principal</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('varios.mensaje-principal.update') }}" class="grid gap-4">
                @csrf @method('PUT')
                <div>
                    <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                    <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $mensaje->titulo) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="mensaje" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" rows="6"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('mensaje', $mensaje->mensaje) }}</textarea>
                </div>
                <div>
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
