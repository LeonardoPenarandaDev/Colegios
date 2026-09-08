@extends('layouts.app')

@section('title', 'Grupos')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Grupos</h1>
        <p class="mb-6 -mt-4 text-sm text-slate-500">Un grupo es la sección concreta donde se matriculan los estudiantes dentro de un curso (ej. 601, 602).</p>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($cursos->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Antes de crear grupos, registra al menos un <a href="{{ route('academico.colegio.cursos.index') }}" class="underline">curso</a>.
                </p>
            @else
                <form method="POST" action="{{ route('academico.colegio.grupos.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                    <div class="grid gap-4 sm:grid-cols-4">
                        <div class="sm:col-span-2">
                            <label for="curso_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Curso</label>
                            <select id="curso_id" name="curso_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled {{ old('curso_id', $editando->curso_id ?? '') === '' ? 'selected' : '' }}>-Seleccionar-</option>
                                @foreach ($cursos as $curso)
                                    <option value="{{ $curso->id }}" @selected((string) old('curso_id', $editando->curso_id ?? '') === (string) $curso->id)>{{ $curso->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre</label>
                            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $editando->nombre ?? '') }}" required placeholder="Ej. 601"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="cupo_maximo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Cupo máximo</label>
                            <input id="cupo_maximo" name="cupo_maximo" type="number" min="1" value="{{ old('cupo_maximo', $editando->cupo_maximo ?? '') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label for="director_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Docente director de grupo</label>
                        <select id="director_id" name="director_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">Sin asignar</option>
                            @foreach ($docentes as $docente)
                                <option value="{{ $docente->id }}" @selected((string) old('director_id', $editando->director_id ?? '') === (string) $docente->id)>{{ $docente->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    @error('nombre')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    <div class="flex gap-3">
                        <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                            {{ $editando ? 'Actualizar grupo' : 'Agregar grupo' }}
                        </button>
                        @if ($editando)
                            <a href="{{ route('academico.colegio.grupos.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                        @endif
                    </div>
                </form>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Grupo</th>
                        <th class="px-4 py-3">Curso</th>
                        <th class="px-4 py-3">Director</th>
                        <th class="px-4 py-3">Cupo</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($grupos as $grupo)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $grupo->nombre }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $grupo->curso->label() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $grupo->director->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $grupo->cupo_maximo ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.colegio.grupos.index', ['editar' => $grupo->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.colegio.grupos.destroy', $grupo) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este grupo?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Aún no hay grupos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
