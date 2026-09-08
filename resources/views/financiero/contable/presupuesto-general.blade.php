@extends('layouts.app')

@section('title', 'Presupuesto general')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Presupuesto general — Ingresos vs. Egresos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.contable.presupuesto-general') }}" class="flex items-end gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
                <p class="text-2xl font-semibold text-emerald-600">${{ number_format($totalIngresos, 2) }}</p>
                <p class="text-xs text-slate-500">Total ingresos {{ $anio }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
                <p class="text-2xl font-semibold text-rose-600">${{ number_format($totalEgresos, 2) }}</p>
                <p class="text-xs text-slate-500">Total egresos {{ $anio }}</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 text-center shadow-sm">
                <p class="text-2xl font-semibold {{ $balance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">${{ number_format($balance, 2) }}</p>
                <p class="text-xs text-slate-500">Balance</p>
            </div>
        </div>
    </div>
@endsection
