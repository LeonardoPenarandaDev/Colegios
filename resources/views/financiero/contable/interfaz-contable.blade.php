@extends('layouts.app')

@section('title', 'Interfaz contable')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Interfaz contable</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">
            Exporta todos los movimientos financieros (pagos recibidos, compras, nómina pagada y caja menor) de un año lectivo
            en formato CSV, listo para importar en un software contable externo.
        </p>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.contable.interfaz-contable') }}" class="mb-4 flex items-end gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>

            <a href="{{ route('financiero.contable.interfaz-contable.csv', ['anio' => $anio]) }}" class="inline-block rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                Descargar CSV de {{ $anio }}
            </a>
        </div>
    </div>
@endsection
