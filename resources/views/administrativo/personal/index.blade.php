@extends('layouts.app')

@section('title', $rolLabel)

@php
    $hv = $editando->hojaVida ?? null;
    $academico = fn (string $nivel, string $campo) => old("datos_academicos.$nivel.$campo", $hv->datos_academicos[$nivel][$campo] ?? '');
@endphp

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $rolLabel }}</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <form method="POST" action="{{ route('administrativo.personal.store', $rolSlug) }}" class="space-y-6">
                @csrf
                <input type="hidden" name="id" value="{{ $editando->id ?? '' }}">

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre completo</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $editando->name ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="email" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Correo electrónico</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $editando->email ?? '') }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                @unless ($editando)
                    <div class="rounded-xl border border-dashed border-slate-200 p-4">
                        <p class="mb-2 text-xs text-slate-500">
                            El usuario de acceso será el número de documento. Puedes elegir la contraseña ahora, o
                            dejar este campo en blanco para que el sistema genere una temporal.
                        </p>
                        <label for="password" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Contraseña (opcional)</label>
                        <input id="password" name="password" type="text" minlength="6" placeholder="Déjalo en blanco para generar una temporal"
                            class="w-full max-w-sm rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endunless

                {{-- Datos personales --}}
                <details open class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Datos personales
                    </summary>
                    <div class="space-y-4 p-4">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="tipo_documento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo doc.</label>
                                <select id="tipo_documento" name="tipo_documento" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    @foreach (['CC', 'CE', 'TI', 'RC', 'PA'] as $tipo)
                                        <option value="{{ $tipo }}" @selected(old('tipo_documento', $hv->tipo_documento ?? 'CC') === $tipo)>{{ $tipo }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="numero_documento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">N.º documento</label>
                                <input id="numero_documento" name="numero_documento" type="text" value="{{ old('numero_documento', $hv->numero_documento ?? '') }}" required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                @error('numero_documento') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="lugar_expedicion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Lugar de expedición</label>
                                <input id="lugar_expedicion" name="lugar_expedicion" type="text" value="{{ old('lugar_expedicion', $hv->lugar_expedicion ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="codigo_docente" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Código docente</label>
                                <input id="codigo_docente" name="codigo_docente" type="text" value="{{ old('codigo_docente', $hv->codigo_docente ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="fecha_nacimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha nacimiento</label>
                                <input id="fecha_nacimiento" name="fecha_nacimiento" type="date" value="{{ old('fecha_nacimiento', optional($hv?->fecha_nacimiento)->format('Y-m-d')) }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="lugar_nacimiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Lugar de nacimiento</label>
                                <input id="lugar_nacimiento" name="lugar_nacimiento" type="text" value="{{ old('lugar_nacimiento', $hv->lugar_nacimiento ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="genero" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Género</label>
                                <select id="genero" name="genero" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Seleccionar</option>
                                    <option value="F" @selected(old('genero', $hv->genero ?? '') === 'F')>Femenino</option>
                                    <option value="M" @selected(old('genero', $hv->genero ?? '') === 'M')>Masculino</option>
                                </select>
                            </div>
                            <div>
                                <label for="tipo_sangre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo de sangre</label>
                                <select id="tipo_sangre" name="tipo_sangre" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Seleccionar</option>
                                    @foreach (['O+', 'O-', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-'] as $rh)
                                        <option value="{{ $rh }}" @selected(old('tipo_sangre', $hv->tipo_sangre ?? '') === $rh)>{{ $rh }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="email_institucional" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Email institucional</label>
                                <input id="email_institucional" name="email_institucional" type="email" value="{{ old('email_institucional', $hv->email_institucional ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="direccion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Dirección</label>
                                <input id="direccion" name="direccion" type="text" value="{{ old('direccion', $hv->direccion ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="barrio" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Barrio</label>
                                <input id="barrio" name="barrio" type="text" value="{{ old('barrio', $hv->barrio ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="telefono" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Teléfono</label>
                                <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $hv->telefono ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="celular" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Celular</label>
                                <input id="celular" name="celular" type="text" value="{{ old('celular', $hv->celular ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                </details>

                {{-- Datos laborales --}}
                <details open class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Datos laborales
                    </summary>
                    <div class="space-y-4 p-4">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="sede_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Sede donde labora</label>
                                <select id="sede_id" name="sede_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Sin definir</option>
                                    @foreach ($sedes as $sede)
                                        <option value="{{ $sede->id }}" @selected((int) old('sede_id', $hv->sede_id ?? '') === $sede->id)>{{ $sede->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="cargo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Cargo</label>
                                <input id="cargo" name="cargo" type="text" value="{{ old('cargo', $hv->cargo ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="nivel_ensenanza" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nivel de enseñanza</label>
                                <select id="nivel_ensenanza" name="nivel_ensenanza" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Seleccionar</option>
                                    @foreach (['Preescolar', 'Básica primaria', 'Básica secundaria', 'Media'] as $nivel)
                                        <option value="{{ $nivel }}" @selected(old('nivel_ensenanza', $hv->nivel_ensenanza ?? '') === $nivel)>{{ $nivel }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="area_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Área</label>
                                <select id="area_id" name="area_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Sin definir</option>
                                    @foreach ($areas as $area)
                                        <option value="{{ $area->id }}" @selected((int) old('area_id', $hv->area_id ?? '') === $area->id)>{{ $area->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="asignatura_principal" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asignatura</label>
                                <input id="asignatura_principal" name="asignatura_principal" type="text" value="{{ old('asignatura_principal', $hv->asignatura_principal ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="jornada_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Jornada</label>
                                <select id="jornada_id" name="jornada_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                    <option value="">Sin definir</option>
                                    @foreach ($jornadas as $jornada)
                                        <option value="{{ $jornada->id }}" @selected((int) old('jornada_id', $hv->jornada_id ?? '') === $jornada->id)>{{ $jornada->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-6">
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="hidden" name="horario_extendido" value="0">
                                <input type="checkbox" name="horario_extendido" value="1" @checked(old('horario_extendido', $hv->horario_extendido ?? false)) class="rounded border-slate-300">
                                Cumple horario extendido en jornada contraria
                            </label>
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="hidden" name="jefe_area" value="0">
                                <input type="checkbox" name="jefe_area" value="1" @checked(old('jefe_area', $hv->jefe_area ?? false)) class="rounded border-slate-300">
                                Jefe de área
                            </label>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="caracter" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Carácter</label>
                                <input id="caracter" name="caracter" type="text" placeholder="Ej. Docente de aula, orientador..." value="{{ old('caracter', $hv->caracter ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="horario_atencion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Horario de atención a acudientes</label>
                                <input id="horario_atencion" name="horario_atencion" type="text" value="{{ old('horario_atencion', $hv->horario_atencion ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="turnos_disciplina" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Turnos de disciplina</label>
                            <input id="turnos_disciplina" name="turnos_disciplina" type="text" value="{{ old('turnos_disciplina', $hv->turnos_disciplina ?? '') }}"
                                class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="decreto_nombramiento" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Decreto de nombramiento</label>
                                <input id="decreto_nombramiento" name="decreto_nombramiento" type="text" value="{{ old('decreto_nombramiento', $hv->decreto_nombramiento ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="decreto_traslado" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Último decreto de traslado</label>
                                <input id="decreto_traslado" name="decreto_traslado" type="text" value="{{ old('decreto_traslado', $hv->decreto_traslado ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="escalafon" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Escalafón</label>
                                <input id="escalafon" name="escalafon" type="text" value="{{ old('escalafon', $hv->escalafon ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-4">
                            <div>
                                <label for="fecha_ingreso" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Fecha de ingreso</label>
                                <input id="fecha_ingreso" name="fecha_ingreso" type="date" value="{{ old('fecha_ingreso', optional($hv?->fecha_ingreso)->format('Y-m-d')) }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="experiencia_laboral_anios" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Experiencia (años)</label>
                                <input id="experiencia_laboral_anios" name="experiencia_laboral_anios" type="number" min="0" max="80" value="{{ old('experiencia_laboral_anios', $hv->experiencia_laboral_anios ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="tipo_vinculacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Tipo de vinculación</label>
                                <input id="tipo_vinculacion" name="tipo_vinculacion" type="text" placeholder="Planta, provisional, contrato..." value="{{ old('tipo_vinculacion', $hv->tipo_vinculacion ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                            <div>
                                <label for="eps" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">EPS</label>
                                <input id="eps" name="eps" type="text" value="{{ old('eps', $hv->eps ?? '') }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>
                        </div>
                    </div>
                </details>

                {{-- Datos académicos --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Datos académicos
                    </summary>
                    <div class="space-y-3 p-4">
                        <div class="overflow-hidden rounded-xl border border-slate-100">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-3 py-2">Nivel</th>
                                        <th class="px-3 py-2">Título</th>
                                        <th class="px-3 py-2">Institución</th>
                                        <th class="px-3 py-2">Año</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($nivelesAcademicos as $nivelKey => $nivelLabel)
                                        <tr>
                                            <td class="px-3 py-2 font-medium text-slate-600">{{ $nivelLabel }}</td>
                                            <td class="px-3 py-2"><input type="text" name="datos_academicos[{{ $nivelKey }}][titulo]" value="{{ $academico($nivelKey, 'titulo') }}" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm"></td>
                                            <td class="px-3 py-2"><input type="text" name="datos_academicos[{{ $nivelKey }}][institucion]" value="{{ $academico($nivelKey, 'institucion') }}" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm"></td>
                                            <td class="px-3 py-2 w-24"><input type="text" maxlength="4" name="datos_academicos[{{ $nivelKey }}][anio]" value="{{ $academico($nivelKey, 'anio') }}" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm"></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div>
                            <label for="otros_estudios_formales" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Otros estudios formales</label>
                            <textarea id="otros_estudios_formales" name="otros_estudios_formales" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('otros_estudios_formales', $hv->otros_estudios_formales ?? '') }}</textarea>
                        </div>

                        <div class="sm:max-w-xs">
                            <label for="maximo_nivel_educativo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Máximo nivel educativo alcanzado</label>
                            <select id="maximo_nivel_educativo" name="maximo_nivel_educativo" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                <option value="">Seleccionar</option>
                                @foreach ($nivelesAcademicos as $nivelKey => $nivelLabel)
                                    <option value="{{ $nivelLabel }}" @selected(old('maximo_nivel_educativo', $hv->maximo_nivel_educativo ?? '') === $nivelLabel)>{{ $nivelLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </details>

                {{-- Otros estudios --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Otros estudios
                    </summary>
                    <div class="space-y-4 p-4">
                        <div>
                            <label for="formacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Formación (requiere certificación)</label>
                            <textarea id="formacion" name="formacion" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('formacion', $hv->formacion ?? '') }}</textarea>
                        </div>
                        <div>
                            <label for="capacitacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Capacitación (no requiere certificación)</label>
                            <textarea id="capacitacion" name="capacitacion" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('capacitacion', $hv->capacitacion ?? '') }}</textarea>
                        </div>
                        <div>
                            <label for="habilidades" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Habilidades (talentos o destrezas)</label>
                            <textarea id="habilidades" name="habilidades" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('habilidades', $hv->habilidades ?? '') }}</textarea>
                        </div>
                    </div>
                </details>

                {{-- Entorno personal de aprendizaje --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Entorno personal de aprendizaje
                    </summary>
                    <div class="p-4">
                        <label for="blog_url" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Hipervínculo a blog o micromundo</label>
                        <input id="blog_url" name="blog_url" type="text" placeholder="https://..." value="{{ old('blog_url', $hv->blog_url ?? '') }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </details>

                {{-- Contactos de emergencia --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Contactos en caso de emergencia
                    </summary>
                    <div class="space-y-4 p-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <input type="text" name="contacto_emergencia_1_nombre" placeholder="Contacto 1: nombre y apellidos" value="{{ old('contacto_emergencia_1_nombre', $hv->contacto_emergencia_1_nombre ?? '') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input type="text" name="contacto_emergencia_1_celular" placeholder="Celular" value="{{ old('contacto_emergencia_1_celular', $hv->contacto_emergencia_1_celular ?? '') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <input type="text" name="contacto_emergencia_2_nombre" placeholder="Contacto 2: nombre y apellidos" value="{{ old('contacto_emergencia_2_nombre', $hv->contacto_emergencia_2_nombre ?? '') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <input type="text" name="contacto_emergencia_2_celular" placeholder="Celular" value="{{ old('contacto_emergencia_2_celular', $hv->contacto_emergencia_2_celular ?? '') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                    </div>
                </details>

                {{-- Permisos especiales --}}
                <details class="group rounded-xl border border-slate-200">
                    <summary class="cursor-pointer list-none rounded-xl bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Permisos especiales (publicación en la página web)
                    </summary>
                    <div class="grid gap-3 p-4 sm:grid-cols-3">
                        @foreach ($permisosEspeciales as $permisoKey => $permisoLabel)
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="permisos[]" value="{{ $permisoKey }}"
                                    @checked(collect(old('permisos', []))->isNotEmpty() ? in_array($permisoKey, old('permisos', []), true) : ($hv->{$permisoKey} ?? false))
                                    class="rounded border-slate-300">
                                {{ $permisoLabel }}
                            </label>
                        @endforeach
                    </div>
                </details>

                <div>
                    <label for="observaciones" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Observaciones</label>
                    <textarea id="observaciones" name="observaciones" rows="2"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('observaciones', $hv->observaciones ?? '') }}</textarea>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        {{ $editando ? 'Actualizar' : 'Registrar' }}
                    </button>
                    @if ($editando)
                        <a href="{{ route('administrativo.personal.index', $rolSlug) }}" class="rounded-lg px-5 py-2.5 text-sm font-medium text-slate-500 hover:text-slate-700">Cancelar</a>
                        <a href="{{ route('administrativo.personal.hoja-vida', [$rolSlug, $editando]) }}" target="_blank" class="ml-auto rounded-lg px-5 py-2.5 text-sm font-medium text-indigo-600 hover:text-indigo-700">🖨 Imprimir hoja de vida</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Documento</th>
                        <th class="px-4 py-3">Cargo</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $usuario->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $usuario->hojaVida->numero_documento ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $usuario->hojaVida->cargo ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('administrativo.personal.hoja-vida', [$rolSlug, $usuario]) }}" target="_blank" class="text-indigo-600 hover:underline">Hoja de vida</a>
                                <a href="{{ route('administrativo.personal.seguimiento.index', [$rolSlug, $usuario]) }}" class="ml-3 text-indigo-600 hover:underline">Seguimiento</a>
                                <a href="{{ route('administrativo.personal.index', [$rolSlug, 'editar' => $usuario->id]) }}" class="ml-3 text-indigo-600 hover:underline">Editar</a>
                                @if ($esDocentes)
                                    <form method="POST" action="{{ route('administrativo.personal.restablecer', [$rolSlug, $usuario]) }}" class="ml-3 inline" onsubmit="return confirm('¿Restablecer la contraseña de este docente?');">
                                        @csrf
                                        <button type="submit" class="text-indigo-600 hover:underline">Restablecer clave</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('administrativo.personal.destroy', [$rolSlug, $usuario]) }}" class="ml-3 inline" onsubmit="return confirm('¿Eliminar este registro? También se eliminará su cuenta de acceso.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay registros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
