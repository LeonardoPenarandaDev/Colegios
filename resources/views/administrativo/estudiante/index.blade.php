@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Estudiantes</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('administrativo.estudiante.store') }}" class="space-y-6">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nombres" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombres</label>
                        <input id="nombres" name="nombres" type="text" value="{{ old('nombres', $editando->nombres ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="apellidos" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Apellidos</label>
                        <input id="apellidos" name="apellidos" type="text" value="{{ old('apellidos', $editando->apellidos ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                {{-- Identificación --}}
                <details open class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Identificación</summary>
                    <div class="grid gap-4 p-4 sm:grid-cols-3">
                        <div>
                            <label for="tipo_documento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo doc.</label>
                            <select id="tipo_documento" name="tipo_documento" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                @foreach ($tiposDocumento as $tipo)
                                    <option value="{{ $tipo }}" @selected(old('tipo_documento', $editando->tipo_documento ?? 'TI') === $tipo)>{{ $tipo }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="numero_documento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">N.º documento</label>
                            <input id="numero_documento" name="numero_documento" type="text" value="{{ old('numero_documento', $editando->numero_documento ?? '') }}" required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('numero_documento') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="fecha_expedicion_documento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha de expedición</label>
                            <input id="fecha_expedicion_documento" name="fecha_expedicion_documento" type="date" value="{{ old('fecha_expedicion_documento', optional($editando?->fecha_expedicion_documento)->format('Y-m-d')) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                </details>

                {{-- Nacimiento --}}
                <details open class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Nacimiento</summary>
                    <div class="grid gap-4 p-4 sm:grid-cols-3">
                        <div>
                            <label for="fecha_nacimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha nacimiento</label>
                            <input id="fecha_nacimiento" name="fecha_nacimiento" type="date" value="{{ old('fecha_nacimiento', optional($editando?->fecha_nacimiento)->format('Y-m-d')) }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label for="pais_nacimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">País de nacimiento</label>
                            <input id="pais_nacimiento" name="pais_nacimiento" type="text" value="{{ old('pais_nacimiento', $editando->pais_nacimiento ?? 'Colombia') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label for="genero" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Género</label>
                            <select id="genero" name="genero" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                <option value="">-Seleccionar-</option>
                                @foreach ($generos as $genero)
                                    <option value="{{ $genero }}" @selected(old('genero', $editando->genero ?? '') === $genero)>{{ $genero }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="departamento_nacimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Departamento de nacimiento</label>
                            <input id="departamento_nacimiento" name="departamento_nacimiento" type="text" value="{{ old('departamento_nacimiento', $editando->departamento_nacimiento ?? '') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label for="municipio_nacimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Municipio de nacimiento</label>
                            <input id="municipio_nacimiento" name="municipio_nacimiento" type="text" value="{{ old('municipio_nacimiento', $editando->municipio_nacimiento ?? '') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                </details>

                {{-- Residencia --}}
                <details open class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Residencia y contacto</summary>
                    <div class="space-y-4 p-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="direccion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Dirección</label>
                                <input id="direccion" name="direccion" type="text" value="{{ old('direccion', $editando->direccion ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="zona_residencia" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Zona</label>
                                <select id="zona_residencia" name="zona_residencia" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">-Seleccionar-</option>
                                    @foreach ($zonasResidencia as $zona)
                                        <option value="{{ $zona }}" @selected(old('zona_residencia', $editando->zona_residencia ?? '') === $zona)>{{ $zona }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="departamento_residencia" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Departamento</label>
                                <input id="departamento_residencia" name="departamento_residencia" type="text" value="{{ old('departamento_residencia', $editando->departamento_residencia ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="municipio_residencia" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Municipio</label>
                                <input id="municipio_residencia" name="municipio_residencia" type="text" value="{{ old('municipio_residencia', $editando->municipio_residencia ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="estrato" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Estrato</label>
                                <select id="estrato" name="estrato" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">-Seleccionar-</option>
                                    @foreach ($estratos as $estrato)
                                        <option value="{{ $estrato }}" @selected(old('estrato', $editando->estrato ?? '') === $estrato)>{{ $estrato }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="telefono" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Teléfono</label>
                                <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $editando->telefono ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email', $editando->email ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                </details>

                {{-- Salud --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Salud</summary>
                    <div class="grid gap-4 p-4 sm:grid-cols-2">
                        <div>
                            <label for="tipo_sangre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo de sangre (RH)</label>
                            <select id="tipo_sangre" name="tipo_sangre" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                <option value="">-Seleccionar-</option>
                                @foreach (['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'] as $rh)
                                    <option value="{{ $rh }}" @selected(old('tipo_sangre', $editando->tipo_sangre ?? '') === $rh)>{{ $rh }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="regimen_salud" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Régimen de salud</label>
                            <select id="regimen_salud" name="regimen_salud" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                <option value="">-Seleccionar-</option>
                                @foreach ($regimenesSalud as $regimen)
                                    <option value="{{ $regimen }}" @selected(old('regimen_salud', $editando->regimen_salud ?? '') === $regimen)>{{ $regimen }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="eps" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">EPS</label>
                            <input id="eps" name="eps" type="text" value="{{ old('eps', $editando->eps ?? '') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label for="sisben_nivel" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">SISBEN (nivel/grupo)</label>
                            <input id="sisben_nivel" name="sisben_nivel" type="text" value="{{ old('sisben_nivel', $editando->sisben_nivel ?? '') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                </details>

                {{-- Condiciones especiales (SIMAT) --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Condiciones especiales (SIMAT)</summary>
                    <div class="space-y-4 p-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="discapacidad" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Discapacidad</label>
                                <select id="discapacidad" name="discapacidad" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    @foreach ($discapacidades as $discapacidad)
                                        <option value="{{ $discapacidad }}" @selected(old('discapacidad', $editando->discapacidad ?? 'Ninguna') === $discapacidad)>{{ $discapacidad }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="discapacidad_otra" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">¿Cuál? (si eligió "Otra")</label>
                                <input id="discapacidad_otra" name="discapacidad_otra" type="text" value="{{ old('discapacidad_otra', $editando->discapacidad_otra ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <div>
                            <label for="talento_excepcional" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Capacidad o talento excepcional</label>
                            <select id="talento_excepcional" name="talento_excepcional" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm sm:max-w-sm">
                                @foreach ($talentosExcepcionales as $talento)
                                    <option value="{{ $talento }}" @selected(old('talento_excepcional', $editando->talento_excepcional ?? 'Ninguno') === $talento)>{{ $talento }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="etnia" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Pertenencia étnica</label>
                                <select id="etnia" name="etnia" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    @foreach ($etnias as $etnia)
                                        <option value="{{ $etnia }}" @selected(old('etnia', $editando->etnia ?? 'Ninguna') === $etnia)>{{ $etnia }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="nombre_comunidad_etnica" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Comunidad / resguardo / cabildo</label>
                                <input id="nombre_comunidad_etnica" name="nombre_comunidad_etnica" type="text" value="{{ old('nombre_comunidad_etnica', $editando->nombre_comunidad_etnica ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="hidden" name="victima_conflicto" value="0">
                            <input type="checkbox" name="victima_conflicto" value="1" @checked(old('victima_conflicto', $editando->victima_conflicto ?? false)) class="rounded border-slate-300">
                            Víctima del conflicto armado
                        </label>
                    </div>
                </details>

                {{-- Beneficios y trayectoria --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Beneficios y trayectoria escolar</summary>
                    <div class="space-y-4 p-4">
                        <div class="flex flex-wrap gap-6">
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="hidden" name="transporte_escolar" value="0">
                                <input type="checkbox" name="transporte_escolar" value="1" @checked(old('transporte_escolar', $editando->transporte_escolar ?? false)) class="rounded border-slate-300">
                                Transporte escolar
                            </label>
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="hidden" name="restaurante_escolar" value="0">
                                <input type="checkbox" name="restaurante_escolar" value="1" @checked(old('restaurante_escolar', $editando->restaurante_escolar ?? false)) class="rounded border-slate-300">
                                Restaurante escolar
                            </label>
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="hidden" name="internado" value="0">
                                <input type="checkbox" name="internado" value="1" @checked(old('internado', $editando->internado ?? false)) class="rounded border-slate-300">
                                Internado
                            </label>
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="hidden" name="repitente" value="0">
                                <input type="checkbox" name="repitente" value="1" @checked(old('repitente', $editando->repitente ?? false)) class="rounded border-slate-300">
                                Repitente
                            </label>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="institucion_procedencia" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Institución educativa de procedencia</label>
                                <input id="institucion_procedencia" name="institucion_procedencia" type="text" value="{{ old('institucion_procedencia', $editando->institucion_procedencia ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="con_quien_vive" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">¿Con quién vive?</label>
                                <select id="con_quien_vive" name="con_quien_vive" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">-Seleccionar-</option>
                                    @foreach ($conQuienVive as $opcion)
                                        <option value="{{ $opcion }}" @selected(old('con_quien_vive', $editando->con_quien_vive ?? '') === $opcion)>{{ $opcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </details>

                <p class="text-xs text-slate-400">
                    Los acudientes (padre, madre o tutor legal) se administran desde
                    <a href="{{ route('administrativo.estudiante.acudientes.index') }}" class="text-indigo-600 hover:underline">Acudientes</a>,
                    donde también se capturan sus datos socioeconómicos.
                </p>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar estudiante' : 'Agregar estudiante' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('administrativo.estudiante.listar') }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                    @endif
                </div>
            </form>
        </div>

        <form method="GET" action="{{ route('administrativo.estudiante.listar') }}" class="mb-4">
            <input type="text" name="q" value="{{ $busqueda }}" placeholder="Buscar por nombre o documento..."
                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Documento</th>
                        <th class="px-4 py-3">Grupo {{ now()->year }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($estudiantes as $estudiante)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $estudiante->nombreCompleto() }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $estudiante->tipo_documento }} {{ $estudiante->numero_documento }}</td>
                            <td class="px-4 py-3 text-slate-500">
                                @if ($estudiante->matriculas->first())
                                    {{ $estudiante->matriculas->first()->grupo->nombre ?? '—' }}
                                @else
                                    <span class="text-amber-600">Sin matricular</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('administrativo.estudiante.listar', ['editar' => $estudiante->id]) }}" class="text-indigo-600 hover:underline">Editar</a>
                                <form method="POST" action="{{ route('administrativo.estudiante.destroy', $estudiante) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este estudiante?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">No se encontraron estudiantes.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
