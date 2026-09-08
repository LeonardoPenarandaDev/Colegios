@extends('layouts.app')

@section('title', 'Acciones de mejora')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Acciones (correctivas, preventivas y de mejora)</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('sgc.acciones.store') }}" class="grid gap-4 sm:grid-cols-4">
                @csrf
                <div>
                    <label for="tipo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo</label>
                    <select id="tipo" name="tipo" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\AccionMejora::TIPOS as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3">
                    <label for="hallazgo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hallazgo</label>
                    <input id="hallazgo" name="hallazgo" type="text" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-4">
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción de la acción</label>
                    <textarea id="descripcion" name="descripcion" rows="2" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="responsable" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Responsable</label>
                    <input id="responsable" name="responsable" type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="fecha_compromiso" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha compromiso</label>
                    <input id="fecha_compromiso" name="fecha_compromiso" type="date"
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
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Hallazgo</th>
                        <th class="px-4 py-3">Responsable</th>
                        <th class="px-4 py-3">Compromiso</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($acciones as $accion)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $accion->tipo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $accion->hallazgo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $accion->responsable ?: '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $accion->fecha_compromiso?->format('d/m/Y') ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('sgc.acciones.actualizar-estado', $accion) }}">
                                    @csrf @method('PUT')
                                    <select name="estado" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        @foreach (\App\Models\AccionMejora::ESTADOS as $estado)
                                            <option value="{{ $estado }}" @selected($accion->estado === $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('sgc.acciones.destroy', $accion) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aún no hay acciones registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
