@extends('layouts.imprimible')

@section('title', 'Carnet institucional')

@section('documento')
    <div class="mx-auto flex max-w-sm flex-col items-center gap-4 rounded-2xl border-2 border-indigo-200 bg-gradient-to-b from-indigo-50 to-white p-6 text-center">
        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Carnet institucional</p>

        @if ($persona->photoUrl())
            <img src="{{ $persona->photoUrl() }}" alt="Foto" class="h-24 w-24 rounded-full border-4 border-white object-cover shadow">
        @else
            <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-indigo-100 text-2xl font-semibold text-indigo-700 shadow">
                {{ $persona->initials() }}
            </div>
        @endif

        <div>
            <p class="text-lg font-bold text-slate-800">{{ $persona->name }}</p>
            <p class="text-sm text-slate-500">{{ $persona->role->label() }}</p>
            <p class="text-xs text-slate-400">Usuario: {{ $persona->username }}</p>
        </div>

        <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($persona->username) }}"
            alt="Código QR"
            width="100"
            height="100"
            class="rounded-lg border border-slate-200">

        <p class="text-[10px] text-slate-400">Válido para el año lectivo {{ now()->year }}</p>
    </div>
@endsection
