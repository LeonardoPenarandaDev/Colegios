@extends('layouts.app')

@section('title', 'Cursos')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Cursos</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Un curso es la oferta de un grado en una sede y jornada específicas para un año lectivo.</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($grados->isEmpty() || $sedes->isEmpty() || $jornadas->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Antes de crear cursos, registra al menos un <a href="{{ route('academico.colegio.grados.index') }}" class="underline">grado</a>,
                    una <a href="{{ route('academico.colegio.sedes.index') }}" class="underline">sede</a> y una
                    <a href="{{ route('academico.colegio.jornadas.index') }}" class="underline">jornada</a>.
                </p>
            @else
                <form method="POST" action="{{ route('academico.colegio.cursos.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                    <div class="grid gap-4 sm:grid-cols-4">
                        <div>
                            <label for="grado_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grado</label>
                            <select id="grado_id" name="grado_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled {{ old('grado_id', $editando->grado_id ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                                @foreach ($grados as $grado)
                                    <option value="{{ $grado->id }}" @selected((string) old('grado_id', $editando->grado_id ?? '') === (string) $grado->id)>{{ $grado->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="sede_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Sede</label>
                            <select id="sede_id" name="sede_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled {{ old('sede_id', $editando->sede_id ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                                @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" @selected((string) old('sede_id', $editando->sede_id ?? '') === (string) $sede->id)>{{ $sede->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="jornada_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Jornada</label>
                            <select id="jornada_id" name="jornada_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled {{ old('jornada_id', $editando->jornada_id ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                                @foreach ($jornadas as $jornada)
                                    <option value="{{ $jornada->id }}" @selected((string) old('jornada_id', $editando->jornada_id ?? '') === (string) $jornada->id)>{{ $jornada->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="anio_lectivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo</label>
                            <input id="anio_lectivo" name="anio_lectivo" type="number" value="{{ old('anio_lectivo', $editando->anio_lectivo ?? date('Y')) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>

                    @error('grado_id')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            {{ $editando ? 'Actualizar curso' : 'Agregar curso' }}
                        </button>
                        @if ($editando)
                            <a href="{{ route('academico.colegio.cursos.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                        @endif
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Grado</th>
                        <th class="px-4 py-3">Sede</th>
                        <th class="px-4 py-3">Jornada</th>
                        <th class="px-4 py-3">Año</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($cursos as $curso)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $curso->grado->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $curso->sede->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $curso->jornada->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $curso->anio_lectivo }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.colegio.cursos.index', ['editar' => $curso->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.colegio.cursos.destroy', $curso) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este curso? También se eliminarán sus grupos.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay cursos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
