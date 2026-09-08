@extends('layouts.app')

@section('title', 'Especialidades')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Especialidades</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.colegio.especialidades.store') }}" class="flex gap-3">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">
                <input name="nombre" type="text" value="{{ old('nombre', $editando->nombre ?? '') }}" required placeholder="Ej. Sistemas, Contabilidad..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <button type="submit" class="shrink-0 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    {{ $editando ? 'Actualizar' : 'Agregar' }}
                </button>
                @if ($editando)
                    <a href="{{ route('academico.colegio.especialidades.index') }}" class="shrink-0 self-center text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                @endif
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($especialidades as $especialidad)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $especialidad->nombre }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.colegio.especialidades.index', ['editar' => $especialidad->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.colegio.especialidades.destroy', $especialidad) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar esta especialidad?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-slate-400">Aún no hay especialidades registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
