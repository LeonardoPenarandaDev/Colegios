@extends('layouts.imprimible')

@section('title', 'Invitación de grado')

@section('documento')
    <div class="py-6 text-center">
        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Ceremonia de graduación</p>
        <p class="mt-4 text-2xl font-bold text-slate-800">{{ $colegio->nombre }}</p>
        <p class="mt-6 text-sm leading-relaxed text-slate-600">
            Tiene el honor de invitarlo(a) a la ceremonia de grado de la promoción {{ $anio }}
        </p>

        <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-xs uppercase text-slate-400">Fecha</p>
                <p class="font-semibold text-slate-700">{{ \Illuminate\Support\Carbon::parse($fecha)->translatedFormat('d \d\e F \d\e Y') }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-xs uppercase text-slate-400">Hora</p>
                <p class="font-semibold text-slate-700">{{ $hora ?: 'Por confirmar' }}</p>
            </div>
        </div>
        <div class="mt-4 rounded-xl bg-slate-50 p-3 text-sm">
            <p class="text-xs uppercase text-slate-400">Lugar</p>
            <p class="font-semibold text-slate-700">{{ $lugar }}</p>
        </div>

        <div class="mt-8 text-left">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Graduandos</p>
            <div class="grid grid-cols-2 gap-x-6 gap-y-1 text-sm text-slate-600">
                @foreach ($graduados as $matricula)
                    <p>{{ $matricula->estudiante->nombreCompleto() }}</p>
                @endforeach
            </div>
        </div>
    </div>
@endsection
