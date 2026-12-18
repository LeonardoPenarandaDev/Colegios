@extends('layouts.app')

@section('title', 'Redactar mensaje')

@section('content')
    <div class="mx-auto max-w-4xl">
        @include('account.mensajes._pestanas', ['carpeta' => null])

        <form method="POST" action="{{ route('account.mensajes.store') }}" enctype="multipart/form-data"
            class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" data-redactar>
            @csrf

            {{-- Destinatarios --}}
            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label class="block text-xs font-medium uppercase tracking-wide text-slate-500">Para</label>
                    <span class="text-xs text-slate-400" data-contador>Ningún destinatario elegido</span>
                </div>

                <div class="mb-2 flex min-h-[2.5rem] flex-wrap gap-1.5 rounded-lg border border-dashed border-slate-300 p-2" data-chips>
                    <span class="px-1 py-0.5 text-sm text-slate-400" data-chips-vacio>Busca y marca a las personas o grupos a quienes quieres escribir.</span>
                </div>

                <input type="search" placeholder="Buscar por nombre, grupo o área…" data-buscar
                    class="mb-2 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">

                <div class="max-h-80 overflow-y-auto rounded-lg border border-slate-200">
                    @if ($grupales)
                        <details class="group/cat border-b border-slate-100" open data-categoria>
                            <summary class="flex cursor-pointer items-center justify-between bg-slate-50 px-3 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Envío masivo <span class="font-normal normal-case">({{ count($grupales) }})</span>
                            </summary>
                            @foreach ($grupales as $clave => $etiqueta)
                                <label class="flex cursor-pointer items-center gap-3 px-3 py-2 text-sm hover:bg-slate-50" data-opcion data-texto="{{ \Illuminate\Support\Str::lower($etiqueta) }}">
                                    <input type="checkbox" name="masivo[]" value="{{ $clave }}" data-etiqueta="{{ $etiqueta }}" @checked(in_array($clave, old('masivo', []))) class="rounded border-slate-300 text-indigo-600">
                                    <span class="font-medium text-slate-700">👥 {{ $etiqueta }}</span>
                                </label>
                            @endforeach
                        </details>
                    @endif

                    @forelse ($permitidos as $categoria => $personas)
                        <details class="border-b border-slate-100 last:border-b-0" @if ($loop->first && ! $grupales) open @endif data-categoria>
                            <summary class="flex cursor-pointer items-center justify-between bg-slate-50 px-3 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                {{ $categoria }} <span class="font-normal normal-case">({{ $personas->count() }})</span>
                            </summary>
                            @foreach ($personas as $p)
                                <label class="flex cursor-pointer items-center gap-3 px-3 py-2 text-sm hover:bg-slate-50" data-opcion data-texto="{{ \Illuminate\Support\Str::lower($p['nombre'].' '.$p['detalle']) }}">
                                    <input type="checkbox" name="para[]" value="{{ $p['id'] }}" data-etiqueta="{{ $p['nombre'] }}"
                                        @checked(in_array($p['id'], old('para', $preseleccionados))) class="rounded border-slate-300 text-indigo-600">
                                    <span class="min-w-0">
                                        <span class="block truncate text-slate-800">{{ $p['nombre'] }}</span>
                                        <span class="block truncate text-xs text-slate-400">{{ $p['detalle'] }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </details>
                    @empty
                        <p class="px-3 py-6 text-center text-sm text-slate-400">No hay personas disponibles para enviar mensajes.</p>
                    @endforelse
                    <p class="hidden px-3 py-6 text-center text-sm text-slate-400" data-sin-resultados>Nadie coincide con la búsqueda.</p>
                </div>
                @error('para') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="asunto" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Asunto</label>
                <input id="asunto" type="text" name="asunto" value="{{ old('asunto') }}" required maxlength="255"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @error('asunto') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cuerpo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Mensaje</label>
                <textarea id="cuerpo" name="cuerpo" rows="8" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('cuerpo') }}</textarea>
                @error('cuerpo') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <label for="adjunto" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Archivo adjunto (opcional, máx. 10 MB)</label>
                    <input id="adjunto" type="file" name="adjunto" class="text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    @error('adjunto') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('account.mensajes.index') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Cancelar</a>
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Enviar
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
