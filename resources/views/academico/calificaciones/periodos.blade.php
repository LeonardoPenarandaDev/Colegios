@extends('layouts.app')

@section('title', 'Habilitar períodos')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Habilitar períodos</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Los docentes solo pueden registrar notas en períodos habilitados.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.calificaciones.periodos.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-4">
                    <div>
                        <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre</label>
                        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $editando->nombre ?? '') }}" required placeholder="Período 1"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="anio_lectivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo</label>
                        <input id="anio_lectivo" name="anio_lectivo" type="number" value="{{ old('anio_lectivo', $editando->anio_lectivo ?? date('Y')) }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="orden" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Orden</label>
                        <input id="orden" name="orden" type="number" min="1" max="10" value="{{ old('orden', $editando->orden ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            {{ $editando ? 'Actualizar' : 'Agregar' }}
                        </button>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="fecha_inicio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha inicio</label>
                        <input id="fecha_inicio" name="fecha_inicio" type="date" value="{{ old('fecha_inicio', $editando->fecha_inicio ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="fecha_fin" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha fin</label>
                        <input id="fecha_fin" name="fecha_fin" type="date" value="{{ old('fecha_fin', $editando->fecha_fin ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                @error('orden')
                    <p class="text-xs text-rose-600">{{ $message }}</p>
                @enderror

                @if ($editando)
                    <a href="{{ route('academico.calificaciones.periodos.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar edición</a>
                @endif
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Período</th>
                        <th class="px-4 py-3">Año</th>
                        <th class="px-4 py-3">Fechas</th>
                        <th class="px-4 py-3">Notas</th>
                        <th class="px-4 py-3">Boletines</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($periodos as $periodo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $periodo->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $periodo->anio_lectivo }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                @if ($periodo->fecha_inicio)
                                    {{ \Illuminate\Support\Carbon::parse($periodo->fecha_inicio)->format('d/m/Y') }} – {{ \Illuminate\Support\Carbon::parse($periodo->fecha_fin)->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('academico.calificaciones.periodos.toggle', $periodo) }}">
                                    @csrf
                                    <button type="submit" class="rounded-full px-2 py-0.5 text-xs font-medium {{ $periodo->abierto ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $periodo->abierto ? 'Habilitado' : 'Deshabilitado' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('academico.calificaciones.periodos.toggle-boletin', $periodo) }}">
                                    @csrf
                                    <button type="submit" class="rounded-full px-2 py-0.5 text-xs font-medium {{ $periodo->boletin_habilitado ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $periodo->boletin_habilitado ? 'Habilitado' : 'Deshabilitado' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.calificaciones.periodos.index', ['editar' => $periodo->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.calificaciones.periodos.destroy', $periodo) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este período? También se eliminarán sus notas.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aún no hay períodos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
