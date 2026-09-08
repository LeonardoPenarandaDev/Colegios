@extends('layouts.app')

@section('title', 'Control de acceso')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Control de acceso</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Activa o desactiva el acceso a la plataforma de cada estudiante.</p>

        <x-status-banner />

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Usuario</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($estudiantes as $estudiante)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $estudiante->user->username }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $estudiante->user->active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $estudiante->user->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('administrativo.estudiante.control-acceso.toggle', $estudiante) }}">
                                    @csrf
                                    <button type="submit" class="text-indigo-600 hover:underline">
                                        {{ $estudiante->user->active ? 'Desactivar' : 'Activar' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Ningún estudiante tiene todavía una cuenta de acceso.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
