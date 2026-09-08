@extends('layouts.app')

@section('title', 'Agenda de compromisos')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Agenda de compromisos</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('academico.recursos.compromisos.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div>
                    <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                    <input id="titulo" name="titulo" type="text" value="{{ old('titulo', $editando->titulo ?? '') }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('descripcion', $editando->descripcion ?? '') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="fecha" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha</label>
                        <input id="fecha" name="fecha" type="date" value="{{ old('fecha', $editando->fecha ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="estado" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Estado</label>
                        <select id="estado" name="estado" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            @foreach ($estados as $estado)
                                <option value="{{ $estado }}" @selected(old('estado', $editando->estado ?? 'Pendiente') === $estado)>{{ $estado }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="responsable_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Responsable</label>
                        <select id="responsable_id" name="responsable_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">Sin asignar</option>
                            @foreach ($usuarios as $usuario)
                                <option value="{{ $usuario->id }}" @selected((string) old('responsable_id', $editando->responsable_id ?? '') === (string) $usuario->id)>{{ $usuario->name }} ({{ $usuario->role->label() }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="grupo_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
                        <select id="grupo_id" name="grupo_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="">Sin asignar</option>
                            @foreach ($grupos as $grupo)
                                <option value="{{ $grupo->id }}" @selected((string) old('grupo_id', $editando->grupo_id ?? '') === (string) $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar' : 'Agregar' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('academico.recursos.compromisos.index') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Responsable</th>
                        <th class="px-4 py-3">Grupo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($compromisos as $compromiso)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $compromiso->titulo }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($compromiso->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $compromiso->responsable->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $compromiso->grupo ? $compromiso->grupo->curso->grado->nombre.' · '.$compromiso->grupo->nombre : '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $compromiso->estado === 'Cumplido' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $compromiso->estado }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('academico.recursos.compromisos.index', ['editar' => $compromiso->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('academico.recursos.compromisos.destroy', $compromiso) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este compromiso?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Aún no hay compromisos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
