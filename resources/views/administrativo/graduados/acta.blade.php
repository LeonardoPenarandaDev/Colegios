@extends('layouts.imprimible')

@section('title', 'Acta de grado '.$anio)

@section('documento')
    <h1 class="mb-6 text-center text-xl font-bold uppercase tracking-wide text-slate-800">Acta de grado {{ $anio }}</h1>

    <p class="mb-6 text-justify leading-relaxed text-slate-700">
        En las instalaciones de <strong>{{ $colegio->nombre }}</strong>, se deja constancia de que los siguientes
        estudiantes cumplieron satisfactoriamente los requisitos académicos y legales para obtener el título de
        bachiller correspondiente al año lectivo {{ $anio }}:
    </p>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <th class="py-2">#</th>
                <th class="py-2">Estudiante</th>
                <th class="py-2">Documento</th>
                <th class="py-2">Grado</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($graduados as $i => $matricula)
                <tr>
                    <td class="py-2 text-slate-500">{{ $i + 1 }}</td>
                    <td class="py-2 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                    <td class="py-2 text-slate-600">{{ strtoupper($matricula->estudiante->tipo_documento) }} {{ $matricula->estudiante->numero_documento }}</td>
                    <td class="py-2 text-slate-600">{{ $matricula->grupo->curso->grado->nombre }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-slate-400">No hay graduados registrados para {{ $anio }}.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-16 flex justify-center gap-16">
        <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Rector(a)</p>
        <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Secretario(a) Académico</p>
    </div>
@endsection
