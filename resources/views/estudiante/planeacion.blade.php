@extends('layouts.app')

@section('title', 'Planeación')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <h1 class="text-lg font-semibold text-slate-800">Planeación</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Calendario académico</p>
            @forelse ($calendario as $evento)
                <div class="mb-2 rounded-xl border border-slate-100 px-3 py-2.5 text-sm last:mb-0">
                    <p class="font-medium text-slate-700">{{ $evento->titulo }}</p>
                    <p class="text-xs text-slate-400">
                        {{ \Illuminate\Support\Carbon::parse($evento->fecha_inicio)->format('d/m/Y') }}
                        @if ($evento->fecha_fin) – {{ \Illuminate\Support\Carbon::parse($evento->fecha_fin)->format('d/m/Y') }} @endif
                    </p>
                    @if ($evento->descripcion)
                        <p class="mt-1 text-xs text-slate-500">{{ $evento->descripcion }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400">Aún no hay eventos en el calendario académico.</p>
            @endforelse
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Cronograma de actividades</p>
            @forelse ($cronograma as $evento)
                <div class="mb-2 rounded-xl border border-slate-100 px-3 py-2.5 text-sm last:mb-0">
                    <p class="font-medium text-slate-700">{{ $evento->titulo }}</p>
                    <p class="text-xs text-slate-400">
                        {{ \Illuminate\Support\Carbon::parse($evento->fecha_inicio)->format('d/m/Y') }}
                        @if ($evento->fecha_fin) – {{ \Illuminate\Support\Carbon::parse($evento->fecha_fin)->format('d/m/Y') }} @endif
                    </p>
                    @if ($evento->descripcion)
                        <p class="mt-1 text-xs text-slate-500">{{ $evento->descripcion }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400">Aún no hay actividades en el cronograma.</p>
            @endforelse
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Agenda de compromisos de mi grupo</p>
            @forelse ($compromisos as $compromiso)
                <div class="mb-2 flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2.5 text-sm last:mb-0">
                    <div>
                        <p class="font-medium text-slate-700">{{ $compromiso->titulo }}</p>
                        <p class="text-xs text-slate-400">{{ \Illuminate\Support\Carbon::parse($compromiso->fecha)->format('d/m/Y') }}</p>
                    </div>
                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $compromiso->estado === 'Cumplido' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $compromiso->estado }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-slate-400">Tu grupo no tiene compromisos registrados.</p>
            @endforelse
        </div>
    </div>
@endsection
