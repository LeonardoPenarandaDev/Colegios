@extends('layouts.imprimible')

@section('title', 'Observador del alumno')

@section('documento')
    <h1 class="mb-2 text-center text-xl font-bold uppercase tracking-wide text-slate-800">Observador del alumno</h1>

    <div class="mb-6 grid grid-cols-2 gap-2 text-sm text-slate-600">
        <p><span class="font-semibold text-slate-700">Estudiante:</span> {{ $estudiante->nombreCompleto() }}</p>
        <p><span class="font-semibold text-slate-700">Documento:</span> {{ strtoupper($estudiante->tipo_documento) }} {{ $estudiante->numero_documento }}</p>
        @if ($matricula)
            <p><span class="font-semibold text-slate-700">Grado:</span> {{ $matricula->grupo->curso->grado->nombre }}</p>
            <p><span class="font-semibold text-slate-700">Grupo:</span> {{ $matricula->grupo->nombre }}</p>
        @endif
    </div>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <th class="py-2">Fecha</th>
                <th class="py-2">Tipo</th>
                <th class="py-2">Descripción</th>
                <th class="py-2">Medida pedagógica</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($faltas as $falta)
                <tr>
                    <td class="py-2 text-slate-500">{{ \Illuminate\Support\Carbon::parse($falta->fecha)->format('d/m/Y') }}</td>
                    <td class="py-2 text-slate-600">{{ $falta->tipo_falta }}</td>
                    <td class="py-2 text-slate-600">{{ $falta->descripcion }}</td>
                    <td class="py-2 text-slate-600">{{ $falta->medida_pedagogica ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-slate-400">Este estudiante no tiene faltas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
