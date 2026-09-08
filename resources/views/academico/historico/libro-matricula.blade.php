@extends('layouts.imprimible')

@section('title', 'Libro de matrícula '.$anio)

@section('documento')
    <h1 class="mb-2 text-center text-xl font-bold uppercase tracking-wide text-slate-800">Libro de matrícula</h1>
    <p class="mb-6 text-center text-sm text-slate-500">
        {{ $grupo->curso->grado->nombre }} · Grupo {{ $grupo->nombre }} — Año lectivo {{ $anio }}
    </p>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <th class="py-2">#</th>
                <th class="py-2">Estudiante</th>
                <th class="py-2">Documento</th>
                <th class="py-2">Fecha de matrícula</th>
                <th class="py-2">Estado</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($matriculas as $i => $matricula)
                <tr>
                    <td class="py-2 text-slate-500">{{ $i + 1 }}</td>
                    <td class="py-2 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                    <td class="py-2 text-slate-600">{{ strtoupper($matricula->estudiante->tipo_documento) }} {{ $matricula->estudiante->numero_documento }}</td>
                    <td class="py-2 text-slate-600">{{ $matricula->fecha_matricula ? \Illuminate\Support\Carbon::parse($matricula->fecha_matricula)->format('d/m/Y') : '—' }}</td>
                    <td class="py-2 text-slate-600">{{ $matricula->estado }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-4 text-center text-slate-400">No hay matrículas registradas para este grupo en {{ $anio }}.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
