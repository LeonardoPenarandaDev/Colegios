@extends('layouts.app')

@section('title', 'Plan de estudios')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Plan de estudios</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Define cuántas horas semanales recibe cada área en cada grado.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($grados->isEmpty() || $areas->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Antes de definir el plan de estudios, registra al menos un
                    <a href="{{ route('academico.colegio.grados.index') }}" class="underline">grado</a> y un
                    <a href="{{ route('academico.colegio.areas.index') }}" class="underline">área</a>.
                </p>
            @else
                <form method="POST" action="{{ route('academico.asignacion.plan-estudios.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="grado_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grado</label>
                            <select id="grado_id" name="grado_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled {{ old('grado_id', $editando->grado_id ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                                @foreach ($grados as $grado)
                                    <option value="{{ $grado->id }}" @selected((string) old('grado_id', $editando->grado_id ?? '') === (string) $grado->id)>{{ $grado->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="area_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Área</label>
                            <select id="area_id" name="area_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled {{ old('area_id', $editando->area_id ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" @selected((string) old('area_id', $editando->area_id ?? '') === (string) $area->id)>{{ $area->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="intensidad_horaria" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Horas/semana</label>
                            <input id="intensidad_horaria" name="intensidad_horaria" type="number" min="1" max="60" value="{{ old('intensidad_horaria', $editando->intensidad_horaria ?? '') }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>

                    @error('grado_id')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            {{ $editando ? 'Actualizar' : 'Agregar' }}
                        </button>
                        @if ($editando)
                            <a href="{{ route('academico.asignacion.plan-estudios.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                        @endif
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Grado</th>
                        <th class="px-4 py-3">Área</th>
                        <th class="px-4 py-3">Horas/semana</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($planes as $plan)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $plan->grado->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $plan->area->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $plan->intensidad_horaria }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.asignacion.plan-estudios.index', ['editar' => $plan->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.asignacion.plan-estudios.destroy', $plan) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este plan?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay planes de estudio registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
