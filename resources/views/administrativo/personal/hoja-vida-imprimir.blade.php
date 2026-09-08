@extends('layouts.imprimible')

@section('title', 'Hoja de vida — '.$usuario->name)

@php
    $hv = $usuario->hojaVida;
@endphp

@section('documento')
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-base font-bold uppercase tracking-wide text-slate-800">Hoja de vida — {{ $rolLabel }}</h1>
        @if ($usuario->photo_path)
            <img src="{{ asset('storage/'.$usuario->photo_path) }}" alt="Foto" class="h-20 w-20 rounded-lg object-cover">
        @endif
    </div>

    @unless ($hv)
        <p class="text-sm text-slate-400">Aún no hay una hoja de vida registrada para {{ $usuario->name }}.</p>
    @else
        <section class="mb-6">
            <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Datos personales</h2>
            <dl class="grid grid-cols-3 gap-3 text-sm">
                <div><dt class="text-xs text-slate-400">Nombre</dt><dd class="text-slate-700">{{ $usuario->name }}</dd></div>
                <div><dt class="text-xs text-slate-400">Documento</dt><dd class="text-slate-700">{{ strtoupper($hv->tipo_documento ?? '') }} {{ $hv->numero_documento }}</dd></div>
                <div><dt class="text-xs text-slate-400">Lugar de expedición</dt><dd class="text-slate-700">{{ $hv->lugar_expedicion ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Código docente</dt><dd class="text-slate-700">{{ $hv->codigo_docente ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Fecha de nacimiento</dt><dd class="text-slate-700">{{ $hv->fecha_nacimiento?->format('d/m/Y') ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Lugar de nacimiento</dt><dd class="text-slate-700">{{ $hv->lugar_nacimiento ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Género</dt><dd class="text-slate-700">{{ $hv->genero === 'F' ? 'Femenino' : ($hv->genero === 'M' ? 'Masculino' : '—') }}</dd></div>
                <div><dt class="text-xs text-slate-400">Tipo de sangre</dt><dd class="text-slate-700">{{ $hv->tipo_sangre ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Dirección</dt><dd class="text-slate-700">{{ $hv->direccion ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Barrio</dt><dd class="text-slate-700">{{ $hv->barrio ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Teléfono</dt><dd class="text-slate-700">{{ $hv->telefono ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Celular</dt><dd class="text-slate-700">{{ $hv->celular ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Email</dt><dd class="text-slate-700">{{ $usuario->email }}</dd></div>
                <div><dt class="text-xs text-slate-400">Email institucional</dt><dd class="text-slate-700">{{ $hv->email_institucional ?: '—' }}</dd></div>
            </dl>
        </section>

        <section class="mb-6">
            <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Datos laborales</h2>
            <dl class="grid grid-cols-3 gap-3 text-sm">
                <div><dt class="text-xs text-slate-400">Sede</dt><dd class="text-slate-700">{{ $hv->sede?->nombre ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Cargo</dt><dd class="text-slate-700">{{ $hv->cargo ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Nivel de enseñanza</dt><dd class="text-slate-700">{{ $hv->nivel_ensenanza ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Área</dt><dd class="text-slate-700">{{ $hv->area?->nombre ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Asignatura</dt><dd class="text-slate-700">{{ $hv->asignatura_principal ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Jornada</dt><dd class="text-slate-700">{{ $hv->jornada?->nombre ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Horario extendido</dt><dd class="text-slate-700">{{ $hv->horario_extendido ? 'Sí' : 'No' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Jefe de área</dt><dd class="text-slate-700">{{ $hv->jefe_area ? 'Sí' : 'No' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Carácter</dt><dd class="text-slate-700">{{ $hv->caracter ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Horario de atención</dt><dd class="text-slate-700">{{ $hv->horario_atencion ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Turnos de disciplina</dt><dd class="text-slate-700">{{ $hv->turnos_disciplina ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Fecha de ingreso</dt><dd class="text-slate-700">{{ $hv->fecha_ingreso?->format('d/m/Y') ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Decreto de nombramiento</dt><dd class="text-slate-700">{{ $hv->decreto_nombramiento ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Último decreto de traslado</dt><dd class="text-slate-700">{{ $hv->decreto_traslado ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Escalafón</dt><dd class="text-slate-700">{{ $hv->escalafon ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Experiencia laboral</dt><dd class="text-slate-700">{{ $hv->experiencia_laboral_anios !== null ? $hv->experiencia_laboral_anios.' años' : '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">Tipo de vinculación</dt><dd class="text-slate-700">{{ $hv->tipo_vinculacion ?: '—' }}</dd></div>
                <div><dt class="text-xs text-slate-400">EPS</dt><dd class="text-slate-700">{{ $hv->eps ?: '—' }}</dd></div>
            </dl>
        </section>

        @php $niveles = collect($hv->datos_academicos ?? [])->filter(fn ($n) => filled($n['titulo'] ?? null) || filled($n['institucion'] ?? null) || filled($n['anio'] ?? null)); @endphp
        @if ($niveles->isNotEmpty() || $hv->maximo_nivel_educativo || $hv->otros_estudios_formales)
            <section class="mb-6">
                <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Datos académicos</h2>
                @if ($niveles->isNotEmpty())
                    <table class="mb-2 w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-400">
                            <tr><th class="py-1">Nivel</th><th class="py-1">Título</th><th class="py-1">Institución</th><th class="py-1">Año</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($niveles as $nivelKey => $nivel)
                                <tr>
                                    <td class="py-1 text-slate-600">{{ $nivelesAcademicos[$nivelKey] ?? $nivelKey }}</td>
                                    <td class="py-1 text-slate-700">{{ $nivel['titulo'] ?? '—' }}</td>
                                    <td class="py-1 text-slate-700">{{ $nivel['institucion'] ?? '—' }}</td>
                                    <td class="py-1 text-slate-700">{{ $nivel['anio'] ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
                @if ($hv->maximo_nivel_educativo)
                    <p class="text-sm text-slate-700"><span class="text-xs text-slate-400">Máximo nivel educativo alcanzado:</span> {{ $hv->maximo_nivel_educativo }}</p>
                @endif
                @if ($hv->otros_estudios_formales)
                    <p class="mt-1 text-sm text-slate-700"><span class="text-xs text-slate-400">Otros estudios formales:</span> {{ $hv->otros_estudios_formales }}</p>
                @endif
            </section>
        @endif

        @if ($hv->formacion || $hv->capacitacion || $hv->habilidades)
            <section class="mb-6">
                <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Otros estudios</h2>
                <dl class="space-y-1 text-sm">
                    @if ($hv->formacion)<div><dt class="text-xs text-slate-400">Formación</dt><dd class="text-slate-700">{{ $hv->formacion }}</dd></div>@endif
                    @if ($hv->capacitacion)<div><dt class="text-xs text-slate-400">Capacitación</dt><dd class="text-slate-700">{{ $hv->capacitacion }}</dd></div>@endif
                    @if ($hv->habilidades)<div><dt class="text-xs text-slate-400">Habilidades</dt><dd class="text-slate-700">{{ $hv->habilidades }}</dd></div>@endif
                </dl>
            </section>
        @endif

        @if ($hv->blog_url)
            <section class="mb-6">
                <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Entorno personal de aprendizaje</h2>
                <p class="text-sm text-slate-700">{{ $hv->blog_url }}</p>
            </section>
        @endif

        @if ($hv->contacto_emergencia_1_nombre || $hv->contacto_emergencia_2_nombre)
            <section class="mb-6">
                <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Contactos en caso de emergencia</h2>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    @if ($hv->contacto_emergencia_1_nombre)
                        <div><dt class="text-xs text-slate-400">Contacto 1</dt><dd class="text-slate-700">{{ $hv->contacto_emergencia_1_nombre }} — {{ $hv->contacto_emergencia_1_celular ?: '—' }}</dd></div>
                    @endif
                    @if ($hv->contacto_emergencia_2_nombre)
                        <div><dt class="text-xs text-slate-400">Contacto 2</dt><dd class="text-slate-700">{{ $hv->contacto_emergencia_2_nombre }} — {{ $hv->contacto_emergencia_2_celular ?: '—' }}</dd></div>
                    @endif
                </dl>
            </section>
        @endif

        @php $permisosActivos = collect($permisosEspeciales)->filter(fn ($label, $key) => (bool) $hv->{$key}); @endphp
        @if ($permisosActivos->isNotEmpty())
            <section class="mb-6">
                <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Permisos especiales (publicación web)</h2>
                <p class="text-sm text-slate-700">{{ $permisosActivos->implode(', ') }}</p>
            </section>
        @endif

        @if ($hv->observaciones)
            <section>
                <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Observaciones</h2>
                <p class="text-sm text-slate-700">{{ $hv->observaciones }}</p>
            </section>
        @endif
    @endunless
@endsection
