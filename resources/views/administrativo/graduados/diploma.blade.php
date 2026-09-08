@extends('layouts.imprimible')

@section('title', 'Diploma')

@section('documento')
    <div class="py-8 text-center">
        <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Diploma de bachiller</p>
        <p class="mt-6 text-sm text-slate-500">{{ $colegio->nombre }} otorga el presente diploma a</p>
        <p class="mt-4 text-3xl font-bold text-slate-800">{{ $matricula->estudiante->nombreCompleto() }}</p>
        <p class="mt-2 text-sm text-slate-500">identificado(a) con {{ strtoupper($matricula->estudiante->tipo_documento) }} {{ $matricula->estudiante->numero_documento }}</p>

        <p class="mx-auto mt-8 max-w-lg text-sm leading-relaxed text-slate-600">
            por haber cursado y aprobado satisfactoriamente todos los grados de la educación formal
            correspondientes a {{ $matricula->grupo->curso->grado->nombre }}, en el año lectivo {{ $matricula->anio_lectivo }},
            de acuerdo con las normas legales vigentes.
        </p>

        <div class="mt-16 flex justify-center gap-16">
            <p class="w-56 border-t border-slate-400 pt-2 text-sm text-slate-600">Rector(a)</p>
            <p class="w-56 border-t border-slate-400 pt-2 text-sm text-slate-600">Secretario(a) Académico</p>
        </div>
    </div>
@endsection
