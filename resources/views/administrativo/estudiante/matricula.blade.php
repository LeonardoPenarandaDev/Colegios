@extends('layouts.app')

@section('title', $esProximoAnio ? 'Matrícula próximo año' : 'Matrícula año actual')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">
            {{ $esProximoAnio ? 'Matrícula próximo año' : 'Matrícula año actual' }} ({{ $anio }})
        </h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($estudiantes->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Todos los estudiantes ya tienen matrícula para {{ $anio }}, o no hay estudiantes registrados. Ve a
                    <a href="{{ route('administrativo.estudiante.listar') }}" class="underline">Listar</a> para agregar uno.
                </p>
            @elseif ($grupos->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Antes de matricular, registra al menos un <a href="{{ route('academico.colegio.grupos.index') }}" class="underline">grupo</a>.
                </p>
            @else
                <form method="POST" action="{{ route('administrativo.estudiante.matricula.store', $categoriaSlug) }}" class="space-y-4">
                    @csrf

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="estudiante_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Estudiante</label>
                            <select id="estudiante_id" name="estudiante_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($estudiantes as $estudiante)
                                    <option value="{{ $estudiante->id }}">{{ $estudiante->nombreCompleto() }} ({{ $estudiante->numero_documento }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="grupo_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                            <select id="grupo_id" name="grupo_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($grupos as $grupo)
                                    <option value="{{ $grupo->id }}">{{ $grupo->curso->grado->nombre }} · {{ $grupo->curso->sede->nombre }} · {{ $grupo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="fecha_matricula" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha matrícula</label>
                            <input id="fecha_matricula" name="fecha_matricula" type="date" value="{{ old('fecha_matricula', now()->format('Y-m-d')) }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>

                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Matricular
                    </button>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Estudiante</th>
                        <th class="px-4 py-3">Grupo</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($matriculas as $matricula)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $matricula->estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $matricula->grupo->curso->grado->nombre }} · {{ $matricula->grupo->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($matricula->fecha_matricula)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <form method="POST" action="{{ route('administrativo.estudiante.matricula.update-estado', $matricula) }}" class="inline">
                                    @csrf @method('PUT')
                                    <select name="estado" onchange="this.form.submit()" class="rounded-full border-0 bg-slate-100 px-2 py-1 text-xs font-medium text-slate-700">
                                        @foreach ($estados as $estado)
                                            <option value="{{ $estado }}" @selected($matricula->estado === $estado)>{{ $estado }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('administrativo.estudiante.matricula.destroy', $matricula) }}" onsubmit="return confirm('¿Eliminar esta matrícula?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay matrículas para {{ $anio }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
