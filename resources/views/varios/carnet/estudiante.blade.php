@extends('layouts.imprimible')

@section('title', 'Carnet institucional')

@section('documento')
    <div class="mx-auto flex max-w-sm flex-col items-center gap-4 rounded-2xl border-2 border-indigo-200 bg-gradient-to-b from-indigo-50 to-white p-6 text-center">
        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Carnet estudiantil</p>

        <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-white bg-indigo-100 text-2xl font-semibold text-indigo-700 shadow">
            {{ mb_substr($estudiante->nombres, 0, 1) }}{{ mb_substr($estudiante->apellidos, 0, 1) }}
        </div>

        <div>
            <p class="text-lg font-bold text-slate-800">{{ $estudiante->nombreCompleto() }}</p>
            <p class="text-sm text-slate-500">{{ $estudiante->tipo_documento }} {{ $estudiante->numero_documento }}</p>
            @if ($matricula)
                <p class="text-xs text-slate-400">{{ $matricula->grupo->curso->grado->nombre }} — Grupo {{ $matricula->grupo->nombre }}</p>
            @else
                <p class="text-xs text-slate-400">Sin matrícula activa en {{ now()->year }}</p>
            @endif
        </div>

        <img
            src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ urlencode($estudiante->numero_documento) }}"
            alt="Código QR"
            width="100"
            height="100"
            class="rounded-lg border border-slate-200">

        <p class="text-[10px] text-slate-400">Válido para el año lectivo {{ now()->year }}</p>
    </div>
@endsection
