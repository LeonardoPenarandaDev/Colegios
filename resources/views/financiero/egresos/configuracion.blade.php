@extends('layouts.app')

@section('title', 'Configuración inicial — Egresos')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Configuración inicial — Categorías de gasto</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Los proveedores se administran en Compras &gt; Proveedores.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('financiero.egresos.categorias.store') }}" class="flex gap-3">
                @csrf
                <input name="nombre" type="text" required placeholder="Ej. Servicios públicos, Mantenimiento..."
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <button type="submit" class="shrink-0 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Agregar
                </button>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Categoría</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categorias as $categoria)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $categoria->nombre }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('financiero.egresos.categorias.destroy', $categoria) }}" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-slate-400">Aún no hay categorías de gasto registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
