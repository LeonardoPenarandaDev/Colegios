@extends('layouts.imprimible')

@section('title', $tipo['label'])

@section('documento')
    @php
        $grado = $matricula?->grupo?->curso?->grado?->nombre ?? '________';
        $grupo = $matricula?->grupo?->nombre ?? '________';
        $anio = $matricula?->anio_lectivo ?? now()->year;

        $texto = strtr($tipo['texto'], [
            ':estudiante' => $estudiante->nombreCompleto(),
            ':documento' => strtoupper($estudiante->tipo_documento).' '.$estudiante->numero_documento,
            ':grado' => $grado,
            ':grupo' => $grupo,
            ':anio' => $anio,
        ]);
    @endphp

    <h1 class="mb-8 text-center text-xl font-bold uppercase tracking-wide text-slate-800">{{ $tipo['label'] }}</h1>

    <p class="text-justify leading-relaxed text-slate-700">
        La Rectoría / Secretaría Académica de <strong>{{ $colegio->nombre }}</strong> {{ $texto }}
    </p>

    <p class="mt-6 text-justify leading-relaxed text-slate-700">
        Se expide la presente constancia a solicitud del interesado, a los {{ now()->format('d') }} días del mes de {{ now()->translatedFormat('F') }} de {{ now()->format('Y') }}.
    </p>

    <div class="mt-16 text-center">
        <p class="mx-auto w-64 border-t border-slate-400 pt-2 text-sm text-slate-600">Firma autorizada</p>
    </div>
@endsection
