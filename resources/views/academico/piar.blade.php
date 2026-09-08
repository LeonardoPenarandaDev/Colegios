@extends('layouts.app')

@section('title', 'P.I.A.R.')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">P.I.A.R. — Plan Individual de Ajustes Razonables</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.piar.store') }}" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-4">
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
                    <label for="diagnostico" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Diagnóstico</label>
                    <input id="diagnostico" name="diagnostico" type="text" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-4">
                    <label for="ajustes_razonables" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Ajustes razonables</label>
                    <textarea id="ajustes_razonables" name="ajustes_razonables" rows="3" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
                <div>
                    <label for="responsable" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Responsable</label>
                    <input id="responsable" name="responsable" type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="sm:col-span-2">
                    <label for="archivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Documento PIAR (opcional)</label>
                    <input id="archivo" name="archivo" type="file"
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
                        <th class="px-4 py-3">Diagnóstico</th>
                        <th class="px-4 py-3">Ajustes</th>
                        <th class="px-4 py-3">Responsable</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Documento</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($piars as $piar)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $piar->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $piar->diagnostico }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $piar->ajustes_razonables }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $piar->responsable ?: '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $piar->fecha->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                @if ($piar->archivo_path)
                                    <a href="{{ asset('storage/'.$piar->archivo_path) }}" target="_blank" class="text-indigo-600 hover:underline">Ver</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('academico.piar.destroy', $piar) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Aún no hay P.I.A.R. registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
