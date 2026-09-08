@extends('layouts.app')

@section('title', 'Nómina')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Nómina — Docentes y administrativos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('financiero.egresos.nomina.store') }}" class="grid gap-4 sm:grid-cols-5">
                @csrf
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Empleado</label>
                    <select name="user_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="" disabled selected>-Seleccionar-</option>
                        @foreach ($usuarios as $usuario)
                            <option value="{{ $usuario->id }}">{{ $usuario->name }} ({{ $usuario->role->label() }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Mes</label>
                    <input name="mes" type="number" min="1" max="12" value="{{ now()->month }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año</label>
                    <input name="anio" type="number" value="{{ now()->year }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Salario base</label>
                    <input name="salario_base" type="number" step="0.01" min="0" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Deducciones</label>
                    <input name="deducciones" type="number" step="0.01" min="0" value="0" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Generar nómina
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Empleado</th>
                        <th class="px-4 py-3">Período</th>
                        <th class="px-4 py-3">Salario base</th>
                        <th class="px-4 py-3">Deducciones</th>
                        <th class="px-4 py-3">Neto</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($nominas as $nomina)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $nomina->user->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ str_pad($nomina->mes, 2, '0', STR_PAD_LEFT) }}/{{ $nomina->anio }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($nomina->salario_base, 2) }}</td>
                            <td class="px-4 py-3 text-slate-600">${{ number_format($nomina->deducciones, 2) }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-700">${{ number_format($nomina->neto(), 2) }}</td>
                            <td class="px-4 py-3">
                                @if ($nomina->estado === 'Pagada')
                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Pagada</span>
                                @else
                                    <form method="POST" action="{{ route('financiero.egresos.nomina.pagar', $nomina) }}">
                                        @csrf
                                        <button type="submit" class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 hover:bg-amber-100">Marcar pagada</button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.egresos.nomina.destroy', $nomina) }}" onsubmit="return confirm('¿Eliminar este registro de nómina?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Aún no hay nóminas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
