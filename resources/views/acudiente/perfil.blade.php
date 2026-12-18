@extends('layouts.app')

@section('title', 'Documentos y estado de cuenta')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <h1 class="text-lg font-semibold text-slate-800">Documentos y estado de cuenta de {{ $hijoActual->nombreCompleto() }}</h1>

        @include('acudiente._selector-hijo')

        <div class="grid gap-4 sm:grid-cols-2">
            <a href="{{ route('varios.carnet.estudiantes', ['estudiante' => $hijoActual->id]) }}" class="rounded-2xl border border-slate-200 bg-white p-4 text-center text-sm font-medium text-slate-700 shadow-sm hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                🪪 Carnet
            </a>
        </div>

        <p class="text-sm text-slate-500">
            ¿Necesitas una constancia de estudio, certificado o paz y salvo de {{ $hijoActual->nombreCompleto() }}?
            Esos documentos se solicitan directamente en Secretaría.
        </p>

        @include('shared.estado-cuenta-pagos', ['estadoPagos' => $estadoPagos])

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                Otros cobros de la institución
            </div>
            <table class="w-full text-left text-sm">
                <thead class="text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-2">Concepto</th>
                        <th class="px-4 py-2">Emisión</th>
                        <th class="px-4 py-2">Valor</th>
                        <th class="px-4 py-2">Pagado</th>
                        <th class="px-4 py-2">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recibos as $recibo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $recibo->conceptoCobro->nombre }} @if($recibo->periodo_referencia) <span class="text-slate-400">({{ $recibo->periodo_referencia }})</span> @endif</td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->fecha_emision->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($recibo->valor_final, 2) }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($recibo->pagos->sum('monto'), 2) }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-50 text-emerald-700' => $recibo->estado === 'Pagado',
                                    'bg-amber-50 text-amber-700' => $recibo->estado === 'Pendiente',
                                    'bg-slate-100 text-slate-500' => $recibo->estado === 'Anulado',
                                ])>{{ $recibo->estado }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No hay recibos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
