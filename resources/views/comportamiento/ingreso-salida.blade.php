@extends('layouts.app')

@section('title', 'Control de ingreso/salida')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Control de ingreso/salida</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="GET" action="{{ route('comportamiento.ingreso-salida.index') }}" class="mb-4">
                <label for="fecha_filtro" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                <input id="fecha_filtro" name="fecha" type="date" value="{{ $fecha }}" onchange="this.form.submit()"
                    class="w-full max-w-xs rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </form>

            <form method="POST" action="{{ route('comportamiento.ingreso-salida.store') }}" class="grid gap-4 sm:grid-cols-4">
                @csrf
                <input type="hidden" name="fecha" value="{{ $fecha }}">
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
                    <label for="hora_entrada" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora entrada</label>
                    <input id="hora_entrada" name="hora_entrada" type="time"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="hora_salida" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora salida</label>
                    <input id="hora_salida" name="hora_salida" type="time"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-3">
                    <label for="observacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Observación</label>
                    <input id="observacion" name="observacion" type="text"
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
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Entrada</th>
                        <th class="px-4 py-3">Salida</th>
                        <th class="px-4 py-3">Observación</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($registros as $registro)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $registro->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $registro->hora_entrada ? substr($registro->hora_entrada, 0, 5) : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $registro->hora_salida ? substr($registro->hora_salida, 0, 5) : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $registro->observacion ?: '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('comportamiento.ingreso-salida.destroy', $registro) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Sin registros para esta fecha.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
