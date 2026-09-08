@extends('layouts.app')

@section('title', 'Consultas — Estado de cuenta')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Consultas — Estado de cuenta</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.ingresos.consultas') }}" class="flex items-end gap-3">
                <div class="flex-1">
                    <label for="estudiante" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Estudiante</label>
                    <select id="estudiante" name="estudiante" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled {{ ! $estudianteSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                        @foreach ($estudiantes as $estudiante)
                            <option value="{{ $estudiante->id }}" @selected($estudianteSeleccionado?->id === $estudiante->id)>{{ $estudiante->nombreCompleto() }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if (! $estudianteSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un estudiante.
            </p>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Concepto</th>
                            <th class="px-4 py-3">Emisión</th>
                            <th class="px-4 py-3">Valor</th>
                            <th class="px-4 py-3">Pagado</th>
                            <th class="px-4 py-3">Estado</th>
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
                            <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Este estudiante no tiene recibos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
