@extends('layouts.imprimible')

@section('title', 'Citación')

@section('documento')
    <h1 class="mb-8 text-center text-xl font-bold uppercase tracking-wide text-slate-800">Citación al acudiente</h1>

    <p class="text-justify leading-relaxed text-slate-700">
        Por medio de la presente, se cita al acudiente del(la) estudiante <strong>{{ $citacion->estudiante->nombreCompleto() }}</strong>,
        identificado(a) con {{ strtoupper($citacion->estudiante->tipo_documento) }} {{ $citacion->estudiante->numero_documento }},
        para una reunión el día <strong>{{ \Illuminate\Support\Carbon::parse($citacion->fecha_citacion)->translatedFormat('d \d\e F \d\e Y') }}</strong>
        @if ($citacion->hora_citacion)
            a las <strong>{{ substr($citacion->hora_citacion, 0, 5) }}</strong>
        @endif
        en las instalaciones de {{ $colegio->nombre }}, con el siguiente motivo:
    </p>

    <p class="mt-4 rounded-lg bg-slate-50 p-4 text-sm text-slate-700">{{ $citacion->motivo }}</p>

    <p class="mt-6 text-justify leading-relaxed text-slate-700">
        Se agradece su puntual asistencia, dada la importancia del asunto a tratar.
    </p>

    <div class="mt-16 flex justify-center gap-16">
        <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Firma responsable</p>
        <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Firma acudiente (recibido)</p>
    </div>
@endsection
