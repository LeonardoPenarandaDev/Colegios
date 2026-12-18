@extends('layouts.app')

@section('title', 'Solicitud de permiso — '.$tipo)

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Solicitud de permiso — {{ $tipo }}</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('comportamiento.permisos.store', $tipo) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="nombre_solicitante" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre</label>
                    <input id="nombre_solicitante" name="nombre_solicitante" type="text" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="motivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Motivo</label>
                    <textarea id="motivo" name="motivo" rows="2" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="fecha_inicio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha inicio</label>
                        <input id="fecha_inicio" name="fecha_inicio" type="date" value="{{ now()->format('Y-m-d') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="fecha_fin" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha fin (opcional)</label>
                        <input id="fecha_fin" name="fecha_fin" type="date"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Solicitar
                </button>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Fechas</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permisos as $permiso)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $permiso->nombre_solicitante }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Str::limit($permiso->motivo, 40) }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($permiso->fecha_inicio)->format('d/m/Y') }}
                                @if ($permiso->fecha_fin)
                                    – {{ \Illuminate\Support\Carbon::parse($permiso->fecha_fin)->format('d/m/Y') }}
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if (! $puedeGestionar)
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">{{ $permiso->estado }}</span>
                                @else
                                <form method="POST" action="{{ route('comportamiento.permisos.estado', $permiso) }}" class="inline">
                                    @csrf @method('PUT')
                                    <select name="estado" onchange="this.form.submit()" class="rounded-full border-0 bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">
                                        @foreach ($estados as $estado)
                                            <option value="{{ $estado }}" @selected($permiso->estado === $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($puedeGestionar)
                                <form method="POST" action="{{ route('comportamiento.permisos.destroy', $permiso) }}" onsubmit="return confirm('¿Eliminar esta solicitud?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay solicitudes registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
