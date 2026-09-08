@extends('layouts.app')

@section('title', 'Generar recibos')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Generar recibos</h1>

        @if (session('pago_impreso_id'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                Pago registrado.
                <a href="{{ route('financiero.ingresos.pagos.imprimir', session('pago_impreso_id')) }}" target="_blank" class="font-semibold underline">Imprimir comprobante (80mm)</a>
            </div>
        @endif

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($conceptos->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Primero crea al menos un concepto de cobro en Configuración inicial.
                </p>
            @else
                <form method="POST" action="{{ route('financiero.ingresos.recibos.store') }}" class="grid gap-4 sm:grid-cols-4">
                    @csrf
                    <div class="sm:col-span-2">
                        <label for="estudiante_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Estudiante</label>
                        <select id="estudiante_id" name="estudiante_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($estudiantes as $estudiante)
                                <option value="{{ $estudiante->id }}">{{ $estudiante->nombreCompleto() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="concepto_cobro_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Concepto</label>
                        <select id="concepto_cobro_id" name="concepto_cobro_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($conceptos as $concepto)
                                <option value="{{ $concepto->id }}">{{ $concepto->nombre }} (${{ number_format($concepto->valor, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="anio_lectivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo</label>
                        <input id="anio_lectivo" name="anio_lectivo" type="number" value="{{ now()->year }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="periodo_referencia" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Referencia (ej. mes)</label>
                        <input id="periodo_referencia" name="periodo_referencia" type="text" placeholder="Ej. Enero"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="fecha_emision" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha emisión</label>
                        <input id="fecha_emision" name="fecha_emision" type="date" value="{{ now()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="fecha_vencimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha vencimiento</label>
                        <input id="fecha_vencimiento" name="fecha_vencimiento" type="date"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            Generar recibo
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Concepto</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3">Vence</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Registrar pago</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recibos as $recibo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $recibo->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ $recibo->conceptoCobro->nombre }}
                                @if ($recibo->periodo_referencia)
                                    <span class="text-slate-400">({{ $recibo->periodo_referencia }})</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                ${{ number_format($recibo->valor_final, 2) }}
                                @if ($recibo->descuento_porcentaje > 0)
                                    <span class="text-xs text-emerald-600">(-{{ $recibo->descuento_porcentaje }}%)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-50 text-emerald-700' => $recibo->estado === 'Pagado',
                                    'bg-amber-50 text-amber-700' => $recibo->estado === 'Pendiente',
                                    'bg-slate-100 text-slate-500' => $recibo->estado === 'Anulado',
                                ])>{{ $recibo->estado }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @if ($recibo->estado === 'Pendiente')
                                    <form method="POST" action="{{ route('financiero.ingresos.recibos.pagar', $recibo) }}" class="flex flex-wrap items-center gap-1.5">
                                        @csrf
                                        <input type="date" name="fecha_pago" value="{{ now()->format('Y-m-d') }}" required class="w-32 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <input type="number" step="0.01" name="monto" value="{{ $recibo->valor_final }}" required class="w-24 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <select name="metodo_pago" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                            @foreach ($metodos as $metodo)
                                                <option value="{{ $metodo }}">{{ $metodo }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="pagado_por" placeholder="Pagado por" value="{{ $recibo->estudiante->acudiente_nombre }}" class="w-32 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <input type="text" name="observacion" placeholder="Observación (opcional)" class="w-36 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <button type="submit" class="rounded-lg bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">Pagar</button>
                                    </form>
                                @elseif ($recibo->pagos->isNotEmpty())
                                    <a href="{{ route('financiero.ingresos.pagos.imprimir', $recibo->pagos->last()) }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:underline">🖨 Imprimir recibo</a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.ingresos.recibos.destroy', $recibo) }}" onsubmit="return confirm('¿Eliminar este recibo?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Aún no hay recibos generados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
