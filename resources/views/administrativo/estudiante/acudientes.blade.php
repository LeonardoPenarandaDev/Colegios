@extends('layouts.app')

@section('title', 'Acudientes')

@section('content')
    <div class="mx-auto max-w-5xl">
        <h1 class="mb-2 text-lg font-semibold text-slate-800">Acudientes</h1>
        <p class="mb-6 text-sm text-slate-500">
            Crea la cuenta de acceso de un acudiente para un estudiante, o vincula una cuenta de acudiente ya
            existente a un hermano/otro estudiante a su cargo. Los datos socioeconómicos del acudiente (documento,
            nivel educativo, ocupación...) son los que solicita el formulario de matrícula (SIMAT).
        </p>

        <x-status-banner />

        <div class="space-y-4">
            @foreach ($estudiantes as $estudiante)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="mb-3 flex items-center justify-between">
                        <p class="font-semibold text-slate-800">{{ $estudiante->nombreCompleto() }}</p>
                        <p class="text-xs text-slate-400">{{ $estudiante->numero_documento }}</p>
                    </div>

                    @if ($estudiante->acudientesUsuarios->isNotEmpty())
                        <div class="mb-3 space-y-2">
                            @foreach ($estudiante->acudientesUsuarios as $acudiente)
                                @php $da = $acudiente->datosAcudiente; @endphp
                                <details class="rounded-xl border border-slate-100">
                                    <summary class="flex cursor-pointer list-none items-center justify-between px-3 py-2 text-sm">
                                        <span class="text-slate-700">
                                            {{ $acudiente->name }} ({{ $acudiente->username }})
                                            @if ($acudiente->pivot->parentesco)
                                                <span class="text-slate-400">· {{ $acudiente->pivot->parentesco }}</span>
                                            @endif
                                        </span>
                                        <div class="flex gap-3" onclick="event.stopPropagation()">
                                            <form method="POST" action="{{ route('administrativo.estudiante.acudientes.restablecer', $acudiente) }}">
                                                @csrf
                                                <button type="submit" class="text-xs text-indigo-600 hover:underline">Restablecer contraseña</button>
                                            </form>
                                            <form method="POST" action="{{ route('administrativo.estudiante.acudientes.desvincular', [$estudiante, $acudiente]) }}" onsubmit="return confirm('¿Desvincular este acudiente de este estudiante?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-xs text-rose-600 hover:underline">Desvincular</button>
                                            </form>
                                        </div>
                                    </summary>
                                    <div class="grid gap-3 border-t border-slate-100 p-3 sm:grid-cols-2">
                                        <form method="POST" action="{{ route('administrativo.estudiante.acudientes.actualizar-parentesco', [$estudiante, $acudiente]) }}" class="flex items-center gap-2">
                                            @csrf
                                            <label class="text-xs text-slate-500">Parentesco</label>
                                            <select name="parentesco" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                                <option value="">-Sin definir-</option>
                                                @foreach ($parentescos as $parentesco)
                                                    <option value="{{ $parentesco }}" @selected($acudiente->pivot->parentesco === $parentesco)>{{ $parentesco }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="text-xs text-indigo-600 hover:underline">Guardar</button>
                                        </form>

                                        <form method="POST" action="{{ route('administrativo.estudiante.acudientes.actualizar-datos', $acudiente) }}" class="col-span-full grid gap-2 sm:grid-cols-3">
                                            @csrf
                                            <select name="tipo_documento" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                                @foreach (['CC', 'CE', 'TI', 'PA'] as $tipo)
                                                    <option value="{{ $tipo }}" @selected(($da->tipo_documento ?? 'CC') === $tipo)>{{ $tipo }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="numero_documento" placeholder="N.º documento" value="{{ $da->numero_documento ?? $acudiente->username }}" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                            <input type="text" name="telefono" placeholder="Teléfono" value="{{ $da->telefono ?? '' }}" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                            <input type="text" name="celular" placeholder="Celular" value="{{ $da->celular ?? '' }}" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                            <input type="text" name="direccion" placeholder="Dirección" value="{{ $da->direccion ?? '' }}" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                            <select name="nivel_educativo" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                                <option value="">Nivel educativo</option>
                                                @foreach ($nivelesEducativos as $nivel)
                                                    <option value="{{ $nivel }}" @selected(($da->nivel_educativo ?? '') === $nivel)>{{ $nivel }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="ocupacion" placeholder="Ocupación" value="{{ $da->ocupacion ?? '' }}" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                                            <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Guardar datos del acudiente</button>
                                        </form>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    @else
                        <p class="mb-3 text-sm text-slate-400">Sin acudientes vinculados todavía.</p>
                    @endif

                    <details class="group/acu">
                        <summary class="cursor-pointer list-none text-xs font-semibold text-indigo-600 hover:underline">+ Agregar acudiente</summary>
                        <div class="mt-3 grid gap-4 sm:grid-cols-2">
                            <form method="POST" action="{{ route('administrativo.estudiante.acudientes.crear', $estudiante) }}" class="grid gap-2 rounded-xl border border-slate-100 p-3">
                                @csrf
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Crear cuenta nueva</p>
                                <input type="text" name="nombre" placeholder="Nombre completo" required class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                <input type="text" name="documento" placeholder="Documento (usuario)" required class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                <select name="parentesco" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-sm">
                                    <option value="">Parentesco</option>
                                    @foreach ($parentescos as $parentesco)
                                        <option value="{{ $parentesco }}">{{ $parentesco }}</option>
                                    @endforeach
                                </select>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="telefono" placeholder="Teléfono" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                    <input type="text" name="celular" placeholder="Celular" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                </div>
                                <input type="text" name="direccion" placeholder="Dirección" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                <select name="nivel_educativo" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-sm">
                                    <option value="">Nivel educativo</option>
                                    @foreach ($nivelesEducativos as $nivel)
                                        <option value="{{ $nivel }}">{{ $nivel }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="ocupacion" placeholder="Ocupación" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                <input type="text" name="password" minlength="6" placeholder="Contraseña (opcional, si no se genera una temporal)" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-3 py-1.5 text-xs font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">Crear y vincular</button>
                            </form>
                            <form method="POST" action="{{ route('administrativo.estudiante.acudientes.vincular-existente', $estudiante) }}" class="grid gap-2 rounded-xl border border-slate-100 p-3">
                                @csrf
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Vincular cuenta existente (hermanos)</p>
                                <input type="text" name="documento_acudiente" placeholder="Usuario/documento del acudiente" required class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                <select name="parentesco" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-sm">
                                    <option value="">Parentesco</option>
                                    @foreach ($parentescos as $parentesco)
                                        <option value="{{ $parentesco }}">{{ $parentesco }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Vincular</button>
                            </form>
                        </div>
                    </details>
                </div>
            @endforeach
        </div>
    </div>
@endsection
