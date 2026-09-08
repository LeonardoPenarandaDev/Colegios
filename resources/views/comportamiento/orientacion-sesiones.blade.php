@extends('layouts.app')

@section('title', 'Registro de sesiones')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Registro de sesiones — Orientación escolar</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('comportamiento.orientacion.sesiones.store') }}" class="space-y-4">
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
                        <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="motivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Motivo</label>
                        <input id="motivo" name="motivo" type="text" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="notas" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Notas de la sesión</label>
                    <textarea id="notas" name="notas" rows="3"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Registrar sesión
                </button>
            </form>
        </div>

        <div class="mb-4">
            <a href="{{ route('comportamiento.orientacion.agenda') }}" class="text-sm font-medium text-indigo-600 hover:underline">
                Ver agenda / remisiones atendidas →
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Orientador</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sesiones as $sesion)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $sesion->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($sesion->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sesion->motivo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sesion->orientador->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('comportamiento.orientacion.sesiones.destroy', $sesion) }}" onsubmit="return confirm('¿Eliminar esta sesión?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay sesiones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
