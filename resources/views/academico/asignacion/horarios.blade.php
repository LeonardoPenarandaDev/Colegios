@extends('layouts.app')

@section('title', 'Horario')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Horario</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($asignaciones->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Primero crea al menos una <a href="{{ route('academico.asignacion.asignaciones.index') }}" class="underline">asignación académica</a> (docente + área + grupo).
                </p>
            @else
                <form method="POST" action="{{ route('academico.asignacion.horarios.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="asignacion_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asignación (área · grupo · docente)</label>
                        <select id="asignacion_id" name="asignacion_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($asignaciones as $asignacion)
                                <option value="{{ $asignacion->id }}" @selected((string) old('asignacion_id') === (string) $asignacion->id)>{{ $asignacion->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="dia_semana" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Día</label>
                            <select id="dia_semana" name="dia_semana" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($dias as $dia)
                                    <option value="{{ $dia }}" @selected(old('dia_semana') === $dia)>{{ $dia }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="hora_inicio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora inicio</label>
                            <input id="hora_inicio" name="hora_inicio" type="time" value="{{ old('hora_inicio') }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="hora_fin" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora fin</label>
                            <input id="hora_fin" name="hora_fin" type="time" value="{{ old('hora_fin') }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>

                    @error('hora_inicio')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Agregar al horario
                    </button>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Día</th>
                        <th class="px-4 py-3">Hora</th>
                        <th class="px-4 py-3">Área</th>
                        <th class="px-4 py-3">Grupo</th>
                        <th class="px-4 py-3">Docente</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($horarios as $horario)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $horario->dia_semana }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ substr($horario->hora_inicio, 0, 5) }}–{{ substr($horario->hora_fin, 0, 5) }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $horario->asignacion->area->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $horario->asignacion->grupo->curso->grado->nombre }} · {{ $horario->asignacion->grupo->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $horario->asignacion->docente->name }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('academico.asignacion.horarios.destroy', $horario) }}" onsubmit="return confirm('¿Eliminar este horario?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aún no hay horarios registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
