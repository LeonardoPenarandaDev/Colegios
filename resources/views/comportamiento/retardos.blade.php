@extends('layouts.app')

@section('title', 'Retardos')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Retardos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('comportamiento.retardos.store') }}" class="grid gap-4 sm:grid-cols-4">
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
                    <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="hora_llegada" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora llegada</label>
                    <input id="hora_llegada" name="hora_llegada" type="time"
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
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Hora</th>
                        <th class="px-4 py-3">Observación</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($retardos as $retardo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $retardo->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($retardo->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $retardo->hora_llegada ? substr($retardo->hora_llegada, 0, 5) : '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $retardo->observacion ?: '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('comportamiento.retardos.destroy', $retardo) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay retardos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
