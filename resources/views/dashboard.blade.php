@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <x-status-banner />

    @if ($banner->activo && $banner->imagen_path)
        @if ($banner->enlace)
            <a href="{{ $banner->enlace }}" class="mb-6 block overflow-hidden rounded-2xl shadow-sm">
                <img src="{{ asset('storage/'.$banner->imagen_path) }}" alt="{{ $banner->mensaje ?: 'Aviso institucional' }}" class="w-full object-cover">
            </a>
        @else
            <div class="mb-6 overflow-hidden rounded-2xl shadow-sm">
                <img src="{{ asset('storage/'.$banner->imagen_path) }}" alt="{{ $banner->mensaje ?: 'Aviso institucional' }}" class="w-full object-cover">
            </div>
        @endif
    @endif

    @if (auth()->user()->puedeEditarDashboard())
        <div class="mb-6 flex justify-end">
            @if ($modoEdicion)
                <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Salir del modo edición
                </a>
            @else
                <a href="{{ route('dashboard', ['editar' => 1]) }}" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                    ✏️ Activar modo edición
                </a>
            @endif
        </div>
    @endif

    @if ($modoEdicion)
        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="mb-4 text-sm font-semibold text-slate-700">Banner informativo</p>

            @if ($banner->imagen_path)
                <div class="mb-4 overflow-hidden rounded-xl border border-dashed border-slate-300">
                    <img src="{{ asset('storage/'.$banner->imagen_path) }}" alt="Imagen actual del banner" class="w-full object-cover">
                </div>
            @endif

            <form method="POST" action="{{ route('banner.update') }}" enctype="multipart/form-data" class="grid gap-4 sm:grid-cols-4">
                @csrf @method('PUT')
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">
                        {{ $banner->imagen_path ? 'Reemplazar imagen' : 'Imagen del banner' }}
                    </label>
                    <input type="file" name="imagen" accept="image/*"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <p class="mt-1 text-xs text-slate-400">Imagen diseñada para el ancho del contenido (ej. 1200×300 px). Máx. 4 MB.</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Enlace (opcional)</label>
                    <input type="text" name="enlace" value="{{ $banner->enlace }}" maxlength="255" placeholder="/ruta o URL"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Texto alternativo</label>
                    <input type="text" name="mensaje" value="{{ $banner->mensaje }}" maxlength="255" placeholder="Descripción breve"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="flex items-end gap-2">
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="activo" value="1" @checked($banner->activo) class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Activo
                    </label>
                </div>
                <div class="flex gap-2 sm:col-span-4">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Guardar banner
                    </button>
                </div>
            </form>

            @if ($banner->imagen_path)
                <form method="POST" action="{{ route('banner.destroy-imagen') }}" onsubmit="return confirm('¿Eliminar la imagen del banner?');" class="mt-2">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs text-rose-600 hover:underline">Eliminar imagen</button>
                </form>
            @endif
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">

        {{-- Columna izquierda --}}
        <div class="space-y-6 lg:col-span-1">

            {{-- Perfil de usuario --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    @if (auth()->user()->photoUrl())
                        <img src="{{ auth()->user()->photoUrl() }}" alt="Foto de perfil" class="h-16 w-16 shrink-0 rounded-full object-cover">
                    @else
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-indigo-100 text-xl font-semibold text-indigo-700">
                            {{ auth()->user()->initials() }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-sm text-slate-500">{{ auth()->user()->role->label() }}</p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 p-4">
                    <img
                        src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&data={{ urlencode(auth()->user()->username) }}"
                        alt="Código QR de acceso"
                        width="110"
                        height="110"
                        class="rounded-lg"
                    >
                </div>
                <p class="mt-2 text-center text-xs text-slate-400">Código QR de acceso</p>
            </div>

            {{-- Accesos rápidos --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="mb-4 text-sm font-semibold text-slate-700">Accesos rápidos</p>
                <div class="space-y-2">
                    @forelse ($accesosRapidos as $acceso)
                        @if ($modoEdicion)
                            <form method="POST" action="{{ route('accesos-rapidos.update', $acceso) }}" class="flex items-center gap-1.5 rounded-xl border border-slate-200 p-2">
                                @csrf @method('PUT')
                                <input type="text" name="icono" value="{{ $acceso->icono }}" maxlength="10" class="w-12 rounded-lg border border-slate-300 px-1.5 py-1 text-center text-sm">
                                <input type="text" name="etiqueta" value="{{ $acceso->etiqueta }}" required class="w-24 flex-1 rounded-lg border border-slate-300 px-2 py-1 text-sm">
                                <input type="text" name="href" value="{{ $acceso->href }}" required placeholder="/ruta" class="w-24 flex-1 rounded-lg border border-slate-300 px-2 py-1 text-sm">
                                <button type="submit" class="shrink-0 rounded-lg bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Guardar</button>
                            </form>
                            <form method="POST" action="{{ route('accesos-rapidos.destroy', $acceso) }}" onsubmit="return confirm('¿Eliminar este acceso rápido?');" class="-mt-1 flex justify-end">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Eliminar</button>
                            </form>
                        @else
                            <a href="{{ $acceso->href }}" class="flex items-center gap-3 rounded-xl border border-slate-100 px-3 py-2.5 text-sm text-slate-600 hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700">
                                <span>{{ $acceso->icono }}</span> {{ $acceso->etiqueta }}
                            </a>
                        @endif
                    @empty
                        <p class="text-sm text-slate-400">Aún no hay accesos rápidos configurados.</p>
                    @endforelse
                </div>

                @if ($modoEdicion)
                    <form method="POST" action="{{ route('accesos-rapidos.store') }}" class="mt-3 flex items-center gap-1.5 border-t border-slate-100 pt-3">
                        @csrf
                        <input type="text" name="icono" value="🔗" maxlength="10" required class="w-12 rounded-lg border border-slate-300 px-1.5 py-1 text-center text-sm">
                        <input type="text" name="etiqueta" placeholder="Nombre" required class="w-24 flex-1 rounded-lg border border-slate-300 px-2 py-1 text-sm">
                        <input type="text" name="href" placeholder="/ruta o URL" required class="w-24 flex-1 rounded-lg border border-slate-300 px-2 py-1 text-sm">
                        <button type="submit" class="shrink-0 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-2 py-1 text-xs font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">Agregar</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Columna derecha --}}
        <div class="space-y-6 lg:col-span-2">

            {{-- Novedades y recursos --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="mb-4 text-sm font-semibold text-slate-700">Novedades y recursos</p>

                @if (! $modoEdicion)
                    @if ($avisos->isEmpty())
                        <div class="flex h-40 items-center justify-center rounded-xl border border-dashed border-slate-200 text-sm text-slate-400">
                            Aún no hay avisos publicados.
                        </div>
                    @else
                        <div data-carousel class="relative h-40 overflow-hidden rounded-xl">
                            @foreach ($avisos as $i => $aviso)
                                <div data-carousel-slide class="absolute inset-0 flex {{ $i === 0 ? '' : 'hidden' }} flex-col items-center justify-center gap-1 bg-gradient-to-br {{ $aviso->claseGradiente() }} p-6 text-center text-white">
                                    <p class="text-xs uppercase tracking-widest text-white/80">{{ $aviso->titulo }}</p>
                                    <p class="text-lg font-semibold">{{ $aviso->mensaje }}</p>
                                </div>
                            @endforeach

                            @if ($avisos->count() > 1)
                                <button data-carousel-prev type="button" class="absolute left-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-700 shadow hover:bg-white" aria-label="Anterior">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1 0 1.06L8.06 10l4.73 4.71a.75.75 0 1 1-1.06 1.06l-5.25-5.25a.75.75 0 0 1 0-1.06l5.25-5.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                                </button>
                                <button data-carousel-next type="button" class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-white/80 text-slate-700 shadow hover:bg-white" aria-label="Siguiente">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 0-1.06L11.94 10 7.21 5.29a.75.75 0 1 1 1.06-1.06l5.25 5.25a.75.75 0 0 1 0 1.06l-5.25 5.25a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
                                </button>
                            @endif
                        </div>
                    @endif
                @else
                    <div class="space-y-3">
                        @forelse ($avisos as $aviso)
                            <form method="POST" action="{{ route('avisos.update', $aviso) }}" class="grid gap-2 rounded-xl border border-slate-200 p-3 sm:grid-cols-5">
                                @csrf @method('PUT')
                                <input type="text" name="titulo" value="{{ $aviso->titulo }}" required placeholder="Título" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm sm:col-span-1">
                                <input type="text" name="mensaje" value="{{ $aviso->mensaje }}" required placeholder="Mensaje" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm sm:col-span-2">
                                <select name="color" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-sm">
                                    @foreach (array_keys(\App\Models\Aviso::COLORES) as $color)
                                        <option value="{{ $color }}" @selected($aviso->color === $color)>{{ ucfirst($color) }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="orden" value="{{ $aviso->orden }}" min="0" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm" placeholder="Orden">
                                <div class="flex gap-2 sm:col-span-5">
                                    <button type="submit" class="rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">Guardar</button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('avisos.destroy', $aviso) }}" onsubmit="return confirm('¿Eliminar este aviso?');" class="-mt-2 flex justify-end">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline">Eliminar aviso</button>
                            </form>
                        @empty
                            <p class="text-sm text-slate-400">Aún no hay avisos. Agrega el primero abajo.</p>
                        @endforelse

                        <form method="POST" action="{{ route('avisos.store') }}" class="grid gap-2 rounded-xl border border-dashed border-slate-300 p-3 sm:grid-cols-5">
                            @csrf
                            <input type="text" name="titulo" required placeholder="Título" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm sm:col-span-1">
                            <input type="text" name="mensaje" required placeholder="Mensaje" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm sm:col-span-2">
                            <select name="color" class="rounded-lg border border-slate-300 bg-white px-2 py-1.5 text-sm">
                                @foreach (array_keys(\App\Models\Aviso::COLORES) as $color)
                                    <option value="{{ $color }}">{{ ucfirst($color) }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="orden" value="0" min="0" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm" placeholder="Orden">
                            <div class="sm:col-span-5">
                                <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-1.5 text-xs font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                                    + Agregar aviso
                                </button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Resumen de actividad --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-700">Resumen de actividad</p>
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                        Año lectivo {{ date('Y') }}
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Próxima agenda</p>
                        <p class="text-sm text-slate-400">No hay eventos próximos registrados.</p>
                    </div>
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Mensajes recientes</p>
                            <a href="{{ route('account.mensajes.index') }}" class="text-xs font-medium text-indigo-600 hover:underline">Ver todos</a>
                        </div>
                        @forelse ($mensajesRecientes as $reciente)
                            <a href="{{ route('account.mensajes.show', $reciente->mensaje) }}" class="-mx-2 block rounded-lg px-2 py-1.5 hover:bg-slate-50">
                                <p @class(['truncate text-sm', 'font-semibold text-slate-800' => ! $reciente->leido_at, 'text-slate-700' => $reciente->leido_at])>
                                    @unless ($reciente->leido_at) <span class="mr-1 inline-block h-2 w-2 rounded-full bg-fuchsia-500"></span> @endunless
                                    {{ $reciente->mensaje->asunto }}
                                </p>
                                <p class="truncate text-xs text-slate-400">{{ $reciente->mensaje->remitente->name }} · {{ $reciente->mensaje->created_at->diffForHumans() }}</p>
                            </a>
                        @empty
                            <p class="text-sm text-slate-400">No tienes mensajes recientes.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
