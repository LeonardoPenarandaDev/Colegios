@extends('layouts.app')

@section('title', 'Solicitud de permiso')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Solicitud de permiso para {{ $hijoActual->nombreCompleto() }}</h1>

        @include('acudiente._selector-hijo')

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('acudiente.permisos.store') }}" class="grid gap-4 sm:grid-cols-3">
                @csrf
                <input type="hidden" name="hijo" value="{{ $hijoActual->id }}">
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha inicio</label>
                    <input type="date" name="fecha_inicio" value="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha fin (opcional)</label>
                    <input type="date" name="fecha_fin" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Enviar solicitud
                    </button>
                </div>
                <div class="sm:col-span-3">
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Motivo</label>
                    <textarea name="motivo" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permisos as $permiso)
                        <tr>
                            <td class="px-4 py-3 text-slate-500">
                                {{ \Illuminate\Support\Carbon::parse($permiso->fecha_inicio)->format('d/m/Y') }}
                                @if ($permiso->fecha_fin) – {{ \Illuminate\Support\Carbon::parse($permiso->fecha_fin)->format('d/m/Y') }} @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $permiso->motivo }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-emerald-50 text-emerald-700' => $permiso->estado === 'Aprobado',
                                    'bg-amber-50 text-amber-700' => $permiso->estado === 'Pendiente',
                                    'bg-rose-50 text-rose-700' => $permiso->estado === 'Rechazado',
                                ])>{{ $permiso->estado }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Aún no has enviado solicitudes para este estudiante.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
