@extends('layouts.app')

@section('title', 'Mapa de riesgo y oportunidad')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Mapa de riesgo y oportunidad</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('sgc.riesgos.store') }}" class="grid gap-4 sm:grid-cols-4">
                @csrf
                <div>
                    <label for="tipo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo</label>
                    <select id="tipo" name="tipo" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\RiesgoOportunidad::TIPOS as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label for="proceso" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Proceso</label>
                    <input id="proceso" name="proceso" type="text" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-4">
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <label for="impacto" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Impacto</label>
                    <select id="impacto" name="impacto" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\RiesgoOportunidad::IMPACTOS as $nivel)
                            <option value="{{ $nivel }}" @selected($nivel === 'Medio')>{{ $nivel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="probabilidad" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Probabilidad</label>
                    <select id="probabilidad" name="probabilidad" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\RiesgoOportunidad::PROBABILIDADES as $nivel)
                            <option value="{{ $nivel }}" @selected($nivel === 'Media')>{{ $nivel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="acciones_mitigacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Acciones de mitigación</label>
                    <input id="acciones_mitigacion" name="acciones_mitigacion" type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Registrar
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Proceso</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3">Impacto</th>
                        <th class="px-4 py-3">Probabilidad</th>
                        <th class="px-4 py-3">Mitigación</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($riesgos as $riesgo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $riesgo->tipo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $riesgo->proceso }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $riesgo->descripcion }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $riesgo->impacto }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $riesgo->probabilidad }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $riesgo->acciones_mitigacion ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('sgc.riesgos.actualizar-estado', $riesgo) }}">
                                    @csrf @method('PUT')
                                    <select name="estado" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        @foreach (\App\Models\RiesgoOportunidad::ESTADOS as $estado)
                                            <option value="{{ $estado }}" @selected($riesgo->estado === $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('sgc.riesgos.destroy', $riesgo) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-slate-400">Aún no hay riesgos u oportunidades registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
