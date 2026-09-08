@extends('layouts.imprimible')

@section('title', 'Paz y salvo institucional')

@section('documento')
    <div class="text-center">
        <h2 class="mb-8 text-xl font-bold uppercase tracking-wide text-slate-800">Paz y salvo institucional</h2>
    </div>

    <p class="mb-6 text-justify text-sm leading-relaxed text-slate-700">
        {{ $colegio->nombre }} hace constar que
        <strong>{{ $nombre }}</strong>
        @if ($identificacion)
            , identificado(a) con {{ $identificacion }},
        @endif
        se encuentra a paz y salvo por todo concepto con la institución a la fecha de expedición del presente
        documento, no teniendo pendiente ninguna obligación económica, académica ni de entrega de elementos
        institucionales.
    </p>

    <p class="mb-10 text-sm text-slate-700">
        Se expide el presente paz y salvo a solicitud del interesado, en {{ now()->format('d/m/Y') }}.
    </p>

    <div class="mt-16 text-center text-sm text-slate-700">
        <p class="mx-auto w-64 border-t border-slate-400 pt-2">Firma autorizada</p>
    </div>
@endsection
