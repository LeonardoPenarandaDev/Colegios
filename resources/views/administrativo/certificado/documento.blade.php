@extends('layouts.imprimible')

@section('title', $titulo)

@section('documento')
    <h1 class="mb-6 text-center text-xl font-bold uppercase tracking-wide text-slate-800">{{ $titulo }}</h1>

    <p class="mb-6 text-justify leading-relaxed text-slate-700">
        {{ $colegio->nombre }}
        @if ($esValidacion)
            certifica, para efectos de validación de estudios, que
        @else
            certifica que
        @endif
        <strong>{{ $estudiante->nombreCompleto() }}</strong>, identificado(a) con {{ strtoupper($estudiante->tipo_documento) }} {{ $estudiante->numero_documento }}, cursó los siguientes grados y obtuvo los promedios que se relacionan a continuación:
    </p>

    @foreach ($filasPorAnio as $fila)
        <div class="mb-6">
            <p class="mb-2 text-sm font-semibold text-slate-700">
                {{ $fila['anio'] }} — {{ $fila['grado'] }} · Grupo {{ $fila['grupo'] }}
                <span class="ml-2 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-500">{{ $fila['estado'] }}</span>
            </p>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                        <th class="py-1">Área</th>
                        <th class="py-1">Promedio</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($fila['promedios'] as $area => $promedio)
                        <tr>
                            <td class="py-1.5 text-slate-700">{{ $area }}</td>
                            <td class="py-1.5 text-slate-600">{{ $promedio !== null ? number_format($promedio, 1) : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-1.5 text-slate-400">Sin calificaciones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endforeach

    <p class="mt-6 text-justify leading-relaxed text-slate-700">
        Se expide la presente a solicitud del interesado, a los {{ now()->format('d') }} días del mes de {{ now()->translatedFormat('F') }} de {{ now()->format('Y') }}.
    </p>

    <div class="mt-16 text-center">
        <p class="mx-auto w-64 border-t border-slate-400 pt-2 text-sm text-slate-600">Firma autorizada</p>
    </div>
@endsection
