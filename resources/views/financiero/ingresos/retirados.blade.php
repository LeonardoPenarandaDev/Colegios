@extends('layouts.app')

@section('title', 'Retirados — Cartera pendiente')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-2 text-lg font-semibold text-slate-800">Retirados — Cartera pendiente</h1>
        <p class="mb-6 text-sm text-slate-500">Recibos pendientes de estudiantes con matrícula en estado Retirado.</p>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Concepto</th>
                        <th class="px-4 py-3">Valor</th>
                        <th class="px-4 py-3">Fecha emisión</th>
                        <th class="px-4 py-3">Vence</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recibos as $recibo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $recibo->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->conceptoCobro->nombre }}</td>
                            <td class="px-4 py-3 font-semibold text-rose-600">${{ number_format($recibo->valor_final, 2) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->fecha_emision->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $recibo->fecha_vencimiento?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">No hay cartera pendiente de estudiantes retirados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
