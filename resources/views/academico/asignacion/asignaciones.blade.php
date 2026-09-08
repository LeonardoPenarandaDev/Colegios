@extends('layouts.app')

@section('title', 'Asignación académica')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Asignación académica</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Qué docente dicta cada área en cada grupo.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($grupos->isEmpty() || $areas->isEmpty() || $docentes->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Necesitas al menos un grupo, un área y un docente registrado para crear asignaciones.
                </p>
            @else
                <form method="POST" action="{{ route('academico.asignacion.asignaciones.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="grupo_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                            <select id="grupo_id" name="grupo_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($grupos as $grupo)
                                    <option value="{{ $grupo->id }}" @selected((string) old('grupo_id') === (string) $grupo->id)>{{ $grupo->curso->label() }} · {{ $grupo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="area_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Área</label>
                            <select id="area_id" name="area_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" @selected((string) old('area_id') === (string) $area->id)>{{ $area->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="docente_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Docente</label>
                            <select id="docente_id" name="docente_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($docentes as $docente)
                                    <option value="{{ $docente->id }}" @selected((string) old('docente_id') === (string) $docente->id)>{{ $docente->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @error('grupo_id')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Asignar
                    </button>
                </form>
            @endif
        </div>

        <div class="mb-4 flex gap-2">
            <a href="{{ route('academico.asignacion.asignaciones.index', ['vista' => 'curso']) }}"
                class="rounded-full px-4 py-1.5 text-sm font-medium {{ $vista === 'curso' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                Por curso
            </a>
            <a href="{{ route('academico.asignacion.asignaciones.index', ['vista' => 'docente']) }}"
                class="rounded-full px-4 py-1.5 text-sm font-medium {{ $vista === 'docente' ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">
                Por docente
            </a>
        </div>

        @php $grupos_por = $vista === 'docente' ? $porDocente : $porCurso; @endphp

        <div class="space-y-4">
            @forelse ($grupos_por as $encabezado => $items)
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700">
                        {{ $encabezado }}
                    </div>
                    <table class="w-full text-left text-sm">
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($items as $asignacion)
                                <tr>
                                    <td class="px-4 py-3 text-slate-600">
                                        @if ($vista === 'docente')
                                            {{ $asignacion->area->nombre }} — {{ $asignacion->grupo->curso->label() }} · {{ $asignacion->grupo->nombre }}
                                        @else
                                            {{ $asignacion->area->nombre }} — {{ $asignacion->docente->name }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('academico.asignacion.asignaciones.destroy', $asignacion) }}" onsubmit="return confirm('¿Eliminar esta asignación?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <p class="rounded-2xl border border-slate-200 bg-white px-4 py-6 text-center text-sm text-slate-400 shadow-sm">
                    Aún no hay asignaciones registradas.
                </p>
            @endforelse
        </div>
    </div>
@endsection
