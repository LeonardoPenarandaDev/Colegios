@extends('layouts.imprimible')

@section('title', 'Libro de diplomas')

@section('documento')
    <h1 class="mb-6 text-center text-xl font-bold uppercase tracking-wide text-slate-800">Libro de diplomas</h1>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <th class="py-2">#</th>
                <th class="py-2">Estudiante</th>
                <th class="py-2">Documento</th>
                <th class="py-2">Grado</th>
                <th class="py-2">Año lectivo</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($graduados as $i => $matricula)
                <tr>
                    <td class="py-2 text-slate-500">{{ $i + 1 }}</td>
                    <td class="py-2 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                    <td class="py-2 text-slate-600">{{ strtoupper($matricula->estudiante->tipo_documento) }} {{ $matricula->estudiante->numero_documento }}</td>
                    <td class="py-2 text-slate-600">{{ $matricula->grupo->curso->grado->nombre }}</td>
                    <td class="py-2 text-slate-600">{{ $matricula->anio_lectivo }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-4 text-center text-slate-400">Aún no hay graduados registrados.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
