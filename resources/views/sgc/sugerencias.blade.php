@extends('layouts.app')

@section('title', 'Buzón de sugerencias')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Buzón de sugerencias</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('sgc.sugerencias.store') }}" class="grid gap-4 sm:grid-cols-4">
                @csrf
                <div>
                    <label for="tipo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo</label>
                    <select id="tipo" name="tipo" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach (\App\Models\Sugerencia::TIPOS as $tipo)
                            <option value="{{ $tipo }}">{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="nombre_sugerente" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre (opcional)</label>
                    <input id="nombre_sugerente" name="nombre_sugerente" type="text" placeholder="Anónimo"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ now()->format('Y-m-d') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Registrar
                    </button>
                </div>
                <div class="sm:col-span-4">
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"></textarea>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Respuesta</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sugerencias as $sugerencia)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $sugerencia->tipo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sugerencia->fecha->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sugerencia->nombre_sugerente ?: 'Anónimo' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $sugerencia->descripcion }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('sgc.sugerencias.actualizar-estado', $sugerencia) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <select name="estado" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                        @foreach (\App\Models\Sugerencia::ESTADOS as $estado)
                                            <option value="{{ $estado }}" @selected($sugerencia->estado === $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-slate-500">
                                <form method="POST" action="{{ route('sgc.sugerencias.actualizar-estado', $sugerencia) }}" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="estado" value="{{ $sugerencia->estado }}">
                                    <input type="text" name="respuesta" value="{{ $sugerencia->respuesta }}" placeholder="Respuesta..."
                                        class="w-40 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                    <button type="submit" class="text-indigo-600 hover:underline">Guardar</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('sgc.sugerencias.destroy', $sugerencia) }}" onsubmit="return confirm('¿Eliminar este registro?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Aún no hay sugerencias registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
