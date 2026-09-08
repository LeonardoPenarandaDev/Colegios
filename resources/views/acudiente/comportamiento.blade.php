@extends('layouts.app')

@section('title', 'Comportamiento')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <h1 class="text-lg font-semibold text-slate-800">Comportamiento de {{ $hijoActual->nombreCompleto() }}</h1>

        @include('acudiente._selector-hijo')

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Inasistencias</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($inasistencias as $inasistencia)
                        <tr>
                            <td class="w-28 px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($inasistencia->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $inasistencia->justificada ? 'Justificada' : 'Sin justificar' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $inasistencia->motivo_justificacion ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-400">No tiene inasistencias registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Retardos</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($retardos as $retardo)
                        <tr>
                            <td class="w-28 px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($retardo->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $retardo->hora_llegada ? substr($retardo->hora_llegada, 0, 5) : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $retardo->observacion ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-400">No tiene retardos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Disciplina</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($disciplina as $falta)
                        <tr>
                            <td class="w-28 px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($falta->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $falta->tipo_falta }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $falta->descripcion }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $falta->medida_pedagogica ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-400">No tiene faltas disciplinarias registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Citaciones</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($citaciones as $citacion)
                        <tr>
                            <td class="w-28 px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($citacion->fecha_citacion)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $citacion->motivo }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $citacion->atendida ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $citacion->atendida ? 'Atendida' : 'Pendiente' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-400">No tiene citaciones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Seguimiento académico</div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($seguimientos as $seguimiento)
                        <tr>
                            <td class="w-28 px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($seguimiento->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $seguimiento->tipo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $seguimiento->descripcion }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-400">No tiene seguimientos académicos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
