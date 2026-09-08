@extends('layouts.app')

@section('title', 'Agenda / remisiones atendidas')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Agenda / remisiones atendidas</h1>

        <x-status-banner />

        <div class="mb-6">
            <p class="mb-3 text-sm font-semibold text-slate-700">Pendientes por atender</p>
            <div class="space-y-3">
                @forelse ($pendientes as $remision)
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                        <div class="mb-2 flex items-center justify-between">
                            <p class="font-medium text-slate-700">{{ $remision->estudiante->nombreCompleto() }}</p>
                            <p class="text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse($remision->fecha)->format('d/m/Y') }}</p>
                        </div>
                        <p class="mb-3 text-sm text-slate-600">{{ $remision->motivo }}</p>
                        <form method="POST" action="{{ route('comportamiento.remisiones.atender', $remision) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input type="text" name="observaciones_atencion" placeholder="Observaciones de la atención" required
                                class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <button type="submit" class="shrink-0 rounded-lg bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-700">
                                Marcar atendida
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                        No hay remisiones pendientes.
                    </p>
                @endforelse
            </div>
        </div>

        <div>
            <p class="mb-3 text-sm font-semibold text-slate-700">Atendidas</p>
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Estudiante</th>
                            <th class="px-4 py-3">Remitido por</th>
                            <th class="px-4 py-3">Fecha atención</th>
                            <th class="px-4 py-3">Observaciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($atendidas as $remision)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $remision->estudiante->nombreCompleto() }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $remision->remitidoPor->name ?? '—' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($remision->fecha_atencion)->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $remision->observaciones_atencion }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay remisiones atendidas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
