@extends('layouts.app')

@section('title', 'Grados')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Grados</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.colegio.grados.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre</label>
                        <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $editando->nombre ?? '') }}" required placeholder="Ej. Sexto"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="nivel" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nivel</label>
                        <select id="nivel" name="nivel" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled {{ old('nivel', $editando->nivel ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                            @foreach ($niveles as $nivel)
                                <option value="{{ $nivel }}" @selected(old('nivel', $editando->nivel ?? '') === $nivel)>{{ $nivel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="orden" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Orden</label>
                        <input id="orden" name="orden" type="number" min="0" value="{{ old('orden', $editando->orden ?? 0) }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar grado' : 'Agregar grado' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.colegio.grados.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Orden</th>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Nivel</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($grados as $grado)
                        <tr>
                            <td class="px-4 py-3 text-slate-500">{{ $grado->orden }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $grado->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $grado->nivel }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.colegio.grados.index', ['editar' => $grado->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.colegio.grados.destroy', $grado) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este grado?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay grados registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
