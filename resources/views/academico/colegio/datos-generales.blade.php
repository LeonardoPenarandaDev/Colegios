@extends('layouts.app')

@section('title', 'Datos generales del colegio')

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Datos generales del colegio</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <x-status-banner />

            <div class="mb-6 flex items-center gap-4">
                @if ($datos->logo_path)
                    <img src="{{ asset('storage/'.$datos->logo_path) }}" alt="Logo del colegio" class="h-16 w-16 rounded-xl object-cover">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-xl bg-indigo-100 text-xs font-semibold text-indigo-700">
                        Logo
                    </div>
                @endif
                <p class="text-sm text-slate-500">Logo institucional</p>
            </div>

            <form method="POST" action="{{ route('academico.colegio.datos-generales.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nombre" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nombre del colegio</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $datos->nombre) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @error('nombre') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="resolucion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Resolución de aprobación</label>
                        <input id="resolucion" name="resolucion" type="text" value="{{ old('resolucion', $datos->resolucion) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="anio_lectivo_actual" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Año lectivo actual</label>
                        <input id="anio_lectivo_actual" name="anio_lectivo_actual" type="number" value="{{ old('anio_lectivo_actual', $datos->anio_lectivo_actual) }}" required
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="sm:w-1/2">
                    <label for="nota_minima_aprobacion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nota mínima de aprobación</label>
                    <input id="nota_minima_aprobacion" name="nota_minima_aprobacion" type="number" step="0.1" min="0" max="5" value="{{ old('nota_minima_aprobacion', $datos->nota_minima_aprobacion) }}" required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="direccion" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Dirección</label>
                    <input id="direccion" name="direccion" type="text" value="{{ old('direccion', $datos->direccion) }}"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="telefono" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Teléfono</label>
                        <input id="telefono" name="telefono" type="text" value="{{ old('telefono', $datos->telefono) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label for="correo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Correo institucional</label>
                        <input id="correo" name="correo" type="email" value="{{ old('correo', $datos->correo) }}"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="sitio_web" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Sitio web</label>
                    <input id="sitio_web" name="sitio_web" type="url" value="{{ old('sitio_web', $datos->sitio_web) }}" placeholder="https://"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @error('sitio_web') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="logo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Reemplazar logo</label>
                    <input id="logo" name="logo" type="file" accept="image/*"
                        class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
                    @error('logo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    Guardar cambios
                </button>
            </form>
        </div>
    </div>
@endsection
