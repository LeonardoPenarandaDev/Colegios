@extends('layouts.app')

@section('title', 'Becados')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Becados</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('financiero.ingresos.becas.store') }}" class="grid gap-4 sm:grid-cols-4">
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
                <div>
                    <label for="porcentaje" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">% de descuento</label>
                    <input id="porcentaje" name="porcentaje" type="number" min="1" max="100" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="motivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Motivo</label>
                    <input id="motivo" name="motivo" type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-4">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Registrar beca
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">% Descuento</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($becas as $beca)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $beca->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $beca->porcentaje }}%</td>
                            <td class="px-4 py-3 text-slate-500">{{ $beca->motivo ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('financiero.ingresos.becas.toggle', $beca) }}">
                                    @csrf
                                    <button type="submit" class="rounded-full px-2 py-0.5 text-xs font-medium {{ $beca->activa ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $beca->activa ? 'Activa' : 'Inactiva' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.ingresos.becas.destroy', $beca) }}" onsubmit="return confirm('¿Eliminar esta beca?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay becas registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
