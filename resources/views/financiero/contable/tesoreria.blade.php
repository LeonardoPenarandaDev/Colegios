@extends('layouts.app')

@section('title', 'Tesorería')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Tesorería — Flujo de caja</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Ingresos recaudados vs. egresos pagados por mes. La conciliación bancaria no está disponible (requiere integración con el banco).</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('financiero.contable.tesoreria') }}" class="flex items-end gap-3">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ $anio }}" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Mes</th>
                        <th class="px-4 py-3">Ingresos</th>
                        <th class="px-4 py-3">Egresos</th>
                        <th class="px-4 py-3">Neto del mes</th>
                        <th class="px-4 py-3">Saldo acumulado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $nombresMes = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']; @endphp
                    @foreach ($meses as $m)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $nombresMes[$m['mes'] - 1] }}</td>
                            <td class="px-4 py-3 text-emerald-600">${{ number_format($m['ingresos'], 2) }}</td>
                            <td class="px-4 py-3 text-rose-600">${{ number_format($m['egresos'], 2) }}</td>
                            <td class="px-4 py-3 {{ $m['neto'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">${{ number_format($m['neto'], 2) }}</td>
                            <td class="px-4 py-3 font-semibold {{ $m['saldoAcumulado'] >= 0 ? 'text-slate-700' : 'text-rose-600' }}">${{ number_format($m['saldoAcumulado'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
