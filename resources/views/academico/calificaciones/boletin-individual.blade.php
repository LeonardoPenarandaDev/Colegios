@extends('layouts.imprimible')

@section('title', 'Boletín — '.$estudiante->nombreCompleto())

@section('documento')
    <h1 class="mb-1 text-center text-xl font-bold uppercase tracking-wide text-slate-800">Boletín de calificaciones</h1>
    <p class="mb-8 text-center text-sm text-slate-500">{{ $periodo->nombre }} — Año lectivo {{ $periodo->anio_lectivo }}</p>

    <div class="mb-8 grid gap-4 rounded-xl border border-slate-100 bg-slate-50 p-4 text-sm sm:grid-cols-2">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Estudiante</p>
            <p class="font-medium text-slate-700">{{ $estudiante->nombreCompleto() }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Documento</p>
            <p class="font-medium text-slate-700">{{ strtoupper($estudiante->tipo_documento) }} {{ $estudiante->numero_documento }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Grado</p>
            <p class="font-medium text-slate-700">{{ $grupo->curso->grado->nombre }}</p>
        </div>
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Grupo</p>
            <p class="font-medium text-slate-700">{{ $grupo->nombre }}</p>
        </div>
    </div>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <th class="py-2">Área</th>
                <th class="py-2">Docente</th>
                <th class="py-2">Nota</th>
                <th class="py-2">Observación</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($filasAreas as $fila)
                <tr>
                    <td class="py-2 font-medium text-slate-700">{{ $fila['area'] }}</td>
                    <td class="py-2 text-slate-500">{{ $fila['docente'] }}</td>
                    <td class="py-2 {{ $fila['nota'] !== null && $fila['nota'] < $notaMinima ? 'font-semibold text-rose-600' : 'text-slate-600' }}">
                        {{ $fila['nota'] !== null ? number_format($fila['nota'], 1) : '—' }}
                    </td>
                    <td class="py-2 text-slate-500">{{ $fila['observacion'] ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-4 text-center text-slate-400">Este grupo no tiene asignaturas registradas.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="border-t border-slate-200 font-semibold">
                <td class="py-2 text-slate-700" colspan="2">Promedio general</td>
                <td class="py-2 {{ $promedio !== null && $promedio < $notaMinima ? 'text-rose-600' : 'text-slate-700' }}" colspan="2">
                    {{ $promedio !== null ? number_format($promedio, 1) : '—' }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="mt-16 flex justify-center gap-16">
        <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Director(a) de grupo</p>
        <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Coordinación académica</p>
    </div>
@endsection
