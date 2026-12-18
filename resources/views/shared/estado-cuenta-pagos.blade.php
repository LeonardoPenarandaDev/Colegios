{{--
    Estado de cuenta traído del sistema de pagos (app_pagos) vía App\Services\PagosApiClient.
    Recibe $estadoPagos = ['estado' => ..., 'datos' => ?array].
--}}
@use('App\Services\PagosApiClient')
@use('Illuminate\Support\Carbon')
@php
    $estado = $estadoPagos['estado'] ?? PagosApiClient::NO_DISPONIBLE;
    $datos = $estadoPagos['datos'] ?? null;
    $pesos = fn ($valor) => '$'.number_format((float) $valor, 0, ',', '.');
    $fecha = fn ($valor) => $valor ? Carbon::parse($valor)->format('d/m/Y') : '—';
    $etiquetas = [
        'paid' => ['Pagado', 'bg-emerald-50 text-emerald-700'],
        'partial' => ['Abonado', 'bg-amber-50 text-amber-700'],
        'pending' => ['Pendiente', 'bg-rose-50 text-rose-700'],
    ];
@endphp

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50 px-4 py-2">
        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Estado de cuenta — Matrícula y pensiones</span>
        @if ($estado === PagosApiClient::OK)
            <span class="text-xs text-slate-400">Actualizado {{ $fecha($datos['generated_at'] ?? null) }} {{ isset($datos['generated_at']) ? Carbon::parse($datos['generated_at'])->format('h:i a') : '' }}</span>
        @endif
    </div>

    @if ($estado === PagosApiClient::OK)
        @php $resumen = $datos['summary'] ?? []; @endphp

        <div class="grid grid-cols-2 gap-px bg-slate-100 sm:grid-cols-3">
            <div class="bg-white px-4 py-3">
                <div class="text-xs text-slate-500">Valor a pagar</div>
                <div class="text-base font-semibold text-slate-800">{{ $pesos($resumen['charged'] ?? 0) }}</div>
                @if (($resumen['discount'] ?? 0) > 0)
                    <div class="text-xs text-emerald-600">Incluye descuento de {{ $pesos($resumen['discount']) }}</div>
                @endif
            </div>
            <div class="bg-white px-4 py-3">
                <div class="text-xs text-slate-500">Pagado</div>
                <div class="text-base font-semibold text-emerald-700">{{ $pesos($resumen['paid'] ?? 0) }}</div>
            </div>
            <div class="col-span-2 bg-white px-4 py-3 sm:col-span-1">
                <div class="text-xs text-slate-500">Saldo pendiente</div>
                <div @class([
                    'text-base font-semibold',
                    'text-rose-700' => ($resumen['balance'] ?? 0) > 0,
                    'text-emerald-700' => ($resumen['balance'] ?? 0) <= 0,
                ])>{{ ($resumen['balance'] ?? 0) > 0 ? $pesos($resumen['balance']) : 'Al día' }}</div>
            </div>
        </div>

        @forelse ($datos['enrollments'] ?? [] as $matricula)
            @php [$texto, $clase] = $etiquetas[$matricula['status']] ?? [$matricula['status'], 'bg-slate-100 text-slate-500']; @endphp
            <div class="border-t border-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
                    <div>
                        <div class="text-sm font-medium text-slate-700">
                            {{ $matricula['course'] }}@if ($matricula['level'] && $matricula['level'] !== $matricula['course']) — {{ $matricula['level'] }}@endif
                        </div>
                        <div class="text-xs text-slate-400">Matrícula N.º {{ $matricula['enrollment_no'] }} · {{ $fecha($matricula['enrolled_at']) }}</div>
                    </div>
                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $clase }}">{{ $texto }}</span>
                </div>
                <div class="grid grid-cols-2 gap-2 px-4 pb-3 text-xs text-slate-600 sm:grid-cols-4">
                    <div>Valor: <span class="font-medium">{{ $pesos($matricula['original_fee']) }}</span></div>
                    <div>Descuento: <span class="font-medium">{{ $pesos($matricula['discount']) }}</span></div>
                    <div>Pagado: <span class="font-medium">{{ $pesos($matricula['paid']) }}</span></div>
                    <div>Saldo: <span class="font-medium">{{ $pesos(max(0, $matricula['balance'])) }}</span></div>
                </div>

                @if (! empty($matricula['payments']))
                    <div class="overflow-x-auto px-4 pb-4">
                        <table class="w-full text-left text-sm">
                            <thead class="text-xs uppercase tracking-wide text-slate-500">
                                <tr>
                                    <th class="py-1 pr-4">Fecha</th>
                                    <th class="py-1 pr-4">Recibo</th>
                                    <th class="py-1 pr-4">Observación</th>
                                    <th class="py-1 text-right">Valor</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($matricula['payments'] as $pago)
                                    <tr>
                                        <td class="py-2 pr-4 text-slate-500">{{ $fecha($pago['date']) }}</td>
                                        <td class="py-2 pr-4 text-slate-500">{{ $pago['receipt_no'] ?? '#'.$pago['receipt_id'] }}</td>
                                        <td class="py-2 pr-4 text-slate-600">{{ $pago['remarks'] ?: '—' }}</td>
                                        <td class="py-2 text-right font-medium text-slate-700">{{ $pesos($pago['amount']) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @empty
            <p class="border-t border-slate-100 px-4 py-6 text-center text-sm text-slate-400">No hay matrículas registradas en el sistema de pagos.</p>
        @endforelse

        @if (! empty($datos['miscellaneous_payments']))
            <div class="border-t border-slate-100 px-4 py-3">
                <div class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Otros pagos realizados</div>
                <ul class="divide-y divide-slate-100 text-sm">
                    @foreach ($datos['miscellaneous_payments'] as $pago)
                        <li class="flex justify-between py-2">
                            <span class="text-slate-600">{{ ucfirst($pago['concept']) }} <span class="text-xs text-slate-400">· {{ $fecha($pago['date']) }}</span></span>
                            <span class="font-medium text-slate-700">{{ $pesos($pago['amount']) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @else
        <p class="px-4 py-6 text-center text-sm text-slate-500">
            @switch($estado)
                @case(PagosApiClient::SIN_REGISTROS)
                    No hay registros de matrícula o pagos para este estudiante.
                    @break
                @case(PagosApiClient::SIN_DOCUMENTO)
                    El estudiante no tiene número de documento registrado. Solicita en Secretaría que lo actualicen.
                    @break
                @case(PagosApiClient::SIN_CONFIGURAR)
                    La consulta del estado de cuenta aún no está habilitada.
                    @break
                @default
                    No fue posible consultar el estado de cuenta en este momento. Intenta de nuevo más tarde.
            @endswitch
        </p>
    @endif
</div>
