@extends('layouts.app')

@section('title', 'Elección de '.$tipoLabel)

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Elección de {{ $tipoLabel }} — {{ $eleccion->anio_lectivo }}</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('varios.elecciones.candidatos.store', $tipoSlug) }}" class="grid gap-4 sm:grid-cols-3">
                @csrf
                <div>
                    <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Candidato</label>
                    <input id="nombre" name="nombre" type="text" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label for="propuesta" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Propuesta</label>
                    <input id="propuesta" name="propuesta" type="text"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Agregar candidato
                    </button>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Candidato</th>
                        <th class="px-4 py-3">Propuesta</th>
                        <th class="px-4 py-3">Votos</th>
                        <th class="px-4 py-3"></th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($eleccion->candidatos as $candidato)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $candidato->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $candidato->propuesta ?: '—' }}</td>
                            <td class="px-4 py-3 font-semibold text-indigo-600">{{ $candidato->votos }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('varios.elecciones.candidatos.votar', $candidato) }}">
                                    @csrf @method('PUT')
                                    <button type="submit" class="rounded-lg bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100">+1 voto</button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('varios.elecciones.candidatos.destroy', $candidato) }}" onsubmit="return confirm('¿Eliminar este candidato?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay candidatos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
