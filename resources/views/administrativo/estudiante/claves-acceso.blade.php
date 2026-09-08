@extends('layouts.app')

@section('title', 'Claves de acceso')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Claves de acceso</h1>

        <x-status-banner />

        <p class="mb-4 text-sm text-slate-500">
            El usuario de acceso siempre es el número de documento del estudiante. Al crear el acceso puedes
            elegir la contraseña, o dejarla en blanco para que el sistema genere una temporal.
        </p>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Usuario</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($estudiantes as $estudiante)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $estudiante->user->username ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                @if ($estudiante->user_id)
                                    <form method="POST" action="{{ route('administrativo.estudiante.claves-acceso.restablecer', $estudiante) }}" onsubmit="return confirm('¿Restablecer la contraseña de este estudiante?');">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:underline">Restablecer contraseña</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('administrativo.estudiante.claves-acceso.crear', $estudiante) }}" class="flex items-center justify-end gap-1.5">
                                        @csrf
                                        <input type="text" name="password" minlength="6" placeholder="Contraseña (opcional)" class="w-40 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        <button type="submit" class="shrink-0 text-emerald-600 hover:underline">Crear acceso</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Aún no hay estudiantes registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
