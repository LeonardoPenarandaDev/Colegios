@extends('layouts.app')

@section('title', 'Mi hoja de vida')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Mi hoja de vida</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if (! $hojaVida)
                <p class="text-sm text-slate-400">Aún no hay una hoja de vida registrada para tu cuenta.</p>
            @else
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Documento</dt>
                        <dd class="text-sm text-slate-700">{{ strtoupper($hojaVida->tipo_documento) }} {{ $hojaVida->numero_documento }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Fecha de nacimiento</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->fecha_nacimiento?->format('d/m/Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Dirección</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->direccion ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Teléfono</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->telefono ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Profesión</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->profesion ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Cargo</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->cargo ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Fecha de ingreso</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->fecha_ingreso?->format('d/m/Y') ?? '—' }}</dd>
                    </div>
                </dl>

                @if ($hojaVida->sede || $hojaVida->area || $hojaVida->jornada || $hojaVida->tipo_vinculacion || $hojaVida->escalafon)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h2 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Datos laborales</h2>
                        <dl class="grid gap-4 sm:grid-cols-2">
                            <div><dt class="text-xs text-slate-400">Sede</dt><dd class="text-sm text-slate-700">{{ $hojaVida->sede?->nombre ?? '—' }}</dd></div>
                            <div><dt class="text-xs text-slate-400">Área</dt><dd class="text-sm text-slate-700">{{ $hojaVida->area?->nombre ?? '—' }}</dd></div>
                            <div><dt class="text-xs text-slate-400">Jornada</dt><dd class="text-sm text-slate-700">{{ $hojaVida->jornada?->nombre ?? '—' }}</dd></div>
                            <div><dt class="text-xs text-slate-400">Escalafón</dt><dd class="text-sm text-slate-700">{{ $hojaVida->escalafon ?: '—' }}</dd></div>
                            <div><dt class="text-xs text-slate-400">Tipo de vinculación</dt><dd class="text-sm text-slate-700">{{ $hojaVida->tipo_vinculacion ?: '—' }}</dd></div>
                            <div><dt class="text-xs text-slate-400">EPS</dt><dd class="text-sm text-slate-700">{{ $hojaVida->eps ?: '—' }}</dd></div>
                        </dl>
                    </div>
                @endif

                @php $niveles = collect($hojaVida->datos_academicos ?? [])->filter(fn ($n) => filled($n['titulo'] ?? null)); @endphp
                @if ($niveles->isNotEmpty())
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h2 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Datos académicos</h2>
                        <ul class="space-y-1 text-sm text-slate-700">
                            @foreach ($niveles as $nivel)
                                <li>{{ $nivel['titulo'] }} — {{ $nivel['institucion'] ?? '' }} ({{ $nivel['anio'] ?? '' }})</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($hojaVida->contacto_emergencia_1_nombre || $hojaVida->contacto_emergencia_2_nombre)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <h2 class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Contactos en caso de emergencia</h2>
                        <dl class="grid gap-4 sm:grid-cols-2">
                            @if ($hojaVida->contacto_emergencia_1_nombre)
                                <div><dd class="text-sm text-slate-700">{{ $hojaVida->contacto_emergencia_1_nombre }} — {{ $hojaVida->contacto_emergencia_1_celular ?: '—' }}</dd></div>
                            @endif
                            @if ($hojaVida->contacto_emergencia_2_nombre)
                                <div><dd class="text-sm text-slate-700">{{ $hojaVida->contacto_emergencia_2_nombre }} — {{ $hojaVida->contacto_emergencia_2_celular ?: '—' }}</dd></div>
                            @endif
                        </dl>
                    </div>
                @endif

                @if ($hojaVida->observaciones)
                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400">Observaciones</dt>
                        <dd class="text-sm text-slate-700">{{ $hojaVida->observaciones }}</dd>
                    </div>
                @endif

                <p class="mt-4 text-xs text-slate-400">Esta información es de solo lectura. Si necesitas actualizarla, contacta a Administrativo.</p>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                Mi seguimiento
            </div>
            <table class="w-full text-left text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($seguimientos as $seguimiento)
                        <tr>
                            <td class="w-28 px-4 py-3 text-slate-500">{{ \Illuminate\Support\Carbon::parse($seguimiento->fecha)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $seguimiento->descripcion }}</td>
                            <td class="px-4 py-3 text-right text-xs text-slate-400">{{ $seguimiento->registradoPor?->name }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-4 py-6 text-center text-slate-400">Aún no tienes seguimientos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
