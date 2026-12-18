@extends('layouts.app')

@section('title', $categoriaLabel)

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $categoriaLabel }}</h1>

        @if ($puedeSubir)
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            @if ($extra === 'area' && $areas->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Antes de subir un plan, registra al menos un <a href="{{ route('academico.colegio.areas.index') }}" class="underline">área</a>.
                </p>
            @elseif ($extra === 'asignacion' && $asignaciones->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    @if (auth()->user()->role === \App\Enums\UserRole::Docente)
                        Aún no tienes asignaciones académicas. Pide a coordinación que te asigne tus materias y grupos.
                    @else
                        Antes de subir un plan de aula, crea al menos una <a href="{{ route('academico.asignacion.asignaciones.index') }}" class="underline">asignación académica</a>.
                    @endif
                </p>
            @else
                <form method="POST" action="{{ route('academico.documentos.store', $categoriaSlug) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    @if ($extra === 'area')
                        <div>
                            <label for="area_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Área</label>
                            <select id="area_id" name="area_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" @selected((string) old('area_id') === (string) $area->id)>{{ $area->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    @elseif ($extra === 'asignacion')
                        <div>
                            <label for="asignacion_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asignación (área · grupo · docente)</label>
                            <select id="asignacion_id" name="asignacion_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="" disabled selected>-Seleccionar-</option>
                                @foreach ($asignaciones as $asignacion)
                                    <option value="{{ $asignacion->id }}" @selected((string) old('asignacion_id') === (string) $asignacion->id)>{{ $asignacion->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div>
                        <label for="titulo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Título</label>
                        <input id="titulo" name="titulo" type="text" value="{{ old('titulo') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @error('titulo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="descripcion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Descripción (opcional)</label>
                        <textarea id="descripcion" name="descripcion" rows="3"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('descripcion') }}</textarea>
                    </div>

                    <div>
                        <label for="archivo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Archivo</label>
                        <input id="archivo" name="archivo" type="file" required
                            class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
                        @error('archivo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Subir {{ $tituloSingular }}
                    </button>
                </form>
            @endif
        </div>
        @else
            <div class="mb-4"><x-status-banner /></div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Título</th>
                        @if ($extra === 'area')
                            <th class="px-4 py-3">Área</th>
                        @elseif ($extra === 'asignacion')
                            <th class="px-4 py-3">Asignación</th>
                        @endif
                        <th class="px-4 py-3">Subido</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($documentos as $documento)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $documento->titulo }}
                                @if ($documento->descripcion)
                                    <p class="text-xs font-normal text-slate-400">{{ $documento->descripcion }}</p>
                                @endif
                            </td>
                            @if ($extra === 'area')
                                <td class="px-4 py-3 text-slate-500">{{ $documento->area->nombre ?? '—' }}</td>
                            @elseif ($extra === 'asignacion')
                                <td class="px-4 py-3 text-slate-500">{{ $documento->asignacion?->label() ?? '—' }}</td>
                            @endif
                            <td class="px-4 py-3 text-slate-500">{{ $documento->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ asset('storage/'.$documento->archivo_path) }}" target="_blank" class="text-indigo-600 hover:underline">Ver</a>
                                @if (\App\Http\Controllers\Academico\DocumentoController::puedeEliminar(auth()->user(), $documento))
                                    <form method="POST" action="{{ route('academico.documentos.destroy', $documento) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este documento?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay documentos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
