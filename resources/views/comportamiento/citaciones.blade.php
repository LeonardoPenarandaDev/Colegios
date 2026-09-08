@extends('layouts.app')

@section('title', 'Citación del acudiente')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Citación del acudiente</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('comportamiento.citaciones.store') }}" class="space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="estudiante_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Estudiante</label>
                        <select id="estudiante_id" name="estudiante_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($estudiantes as $estudiante)
                                <option value="{{ $estudiante->id }}">{{ $estudiante->nombreCompleto() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="fecha_citacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input id="fecha_citacion" name="fecha_citacion" type="date" value="{{ now()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="hora_citacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hora</label>
                        <input id="hora_citacion" name="hora_citacion" type="time"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="motivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Motivo</label>
                    <textarea id="motivo" name="motivo" rows="2" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Citar
                </button>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($citaciones as $citacion)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $citacion->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($citacion->fecha_citacion)->format('d/m/Y') }}
                                @if ($citacion->hora_citacion)
                                    {{ substr($citacion->hora_citacion, 0, 5) }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Str::limit($citacion->motivo, 50) }}</td>
                            <td class="px-4 py-3">
                                @if ($citacion->atendida)
                                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Atendida</span>
                                @else
                                    <form method="POST" action="{{ route('comportamiento.citaciones.atender', $citacion) }}" class="inline">
                                        @csrf @method('PUT')
                                        <button type="submit" class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 hover:bg-amber-100">Pendiente — marcar atendida</button>
                                    </form>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('comportamiento.citaciones.imprimir', $citacion) }}" target="_blank" class="text-indigo-600 hover:underline">Imprimir</a>
                                <form method="POST" action="{{ route('comportamiento.citaciones.destroy', $citacion) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar esta citación?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay citaciones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
