@extends('layouts.app')

@section('title', 'Desempeños/DBA — Editar')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Desempeños / DBA</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($periodos->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Aún no hay períodos creados para el año lectivo {{ now()->year }}. Créalos en Calificaciones &gt; Habilitar.
                </p>
            @else
                <form method="POST" action="{{ route('academico.desempenos.store') }}" class="grid gap-4 sm:grid-cols-4">
                    @csrf
                    <div>
                        <label for="area_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Área</label>
                        <select id="area_id" name="area_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="grado_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grado</label>
                        <select id="grado_id" name="grado_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($grados as $grado)
                                <option value="{{ $grado->id }}">{{ $grado->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="periodo_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Período</label>
                        <select id="periodo_id" name="periodo_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($periodos as $periodo)
                                <option value="{{ $periodo->id }}">{{ $periodo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="nivel" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nivel</label>
                        <select id="nivel" name="nivel" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            @foreach (\App\Models\Desempeno::NIVELES as $nivel)
                                <option value="{{ $nivel }}">{{ $nivel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción del desempeño / D.B.A.</label>
                        <textarea id="descripcion" name="descripcion" rows="2" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            Guardar
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Área</th>
                        <th class="px-4 py-3">Grado</th>
                        <th class="px-4 py-3">Período</th>
                        <th class="px-4 py-3">Nivel</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($desempenos as $desempeno)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $desempeno->area->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $desempeno->grado->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $desempeno->periodo->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $desempeno->nivel }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $desempeno->descripcion }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('academico.desempenos.destroy', $desempeno) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aún no hay desempeños registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
