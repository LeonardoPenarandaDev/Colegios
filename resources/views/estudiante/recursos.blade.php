@extends('layouts.app')

@section('title', 'Recursos')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <h1 class="text-lg font-semibold text-slate-800">Recursos</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Guías, talleres y plan de aula</p>
            @forelse ($documentos as $documento)
                <div class="mb-2 flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2.5 text-sm last:mb-0">
                    <div>
                        <p class="font-medium text-slate-700">{{ $documento->titulo }}</p>
                        <p class="text-xs text-slate-400">{{ $documento->categoria }} · {{ $documento->asignacion->area->nombre }}</p>
                    </div>
                    <a href="{{ asset('storage/'.$documento->archivo_path) }}" target="_blank" class="shrink-0 rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Descargar</a>
                </div>
            @empty
                <p class="text-sm text-slate-400">Aún no hay guías o talleres para tus asignaturas.</p>
            @endforelse
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Videoconferencias</p>
            @forelse ($videoconferencias as $video)
                <div class="mb-2 flex items-center justify-between rounded-xl border border-slate-100 px-3 py-2.5 text-sm last:mb-0">
                    <div>
                        <p class="font-medium text-slate-700">{{ $video->titulo }}</p>
                        <p class="text-xs text-slate-400">{{ $video->asignacion->area->nombre }} · {{ \Illuminate\Support\Carbon::parse($video->fecha_hora)->format('d/m/Y H:i') }}</p>
                    </div>
                    <a href="{{ $video->enlace }}" target="_blank" class="shrink-0 rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Unirme</a>
                </div>
            @empty
                <p class="text-sm text-slate-400">Aún no hay videoconferencias programadas.</p>
            @endforelse
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Sitios sugeridos</p>
            @forelse ($sitiosSugeridos as $sitio)
                <div class="mb-2 rounded-xl border border-slate-100 px-3 py-2.5 text-sm last:mb-0">
                    <a href="{{ $sitio->url }}" target="_blank" class="font-medium text-indigo-600 hover:underline">{{ $sitio->titulo }}</a>
                    @if ($sitio->descripcion)
                        <p class="text-xs text-slate-400">{{ $sitio->descripcion }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-400">Aún no hay sitios sugeridos.</p>
            @endforelse
        </div>
    </div>
@endsection
