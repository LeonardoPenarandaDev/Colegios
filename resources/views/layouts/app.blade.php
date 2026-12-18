<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inicio') — {{ $colegioActual->nombre ?: config('app.name') }}</title>
    @include('partials.tema')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">

    {{-- Header institucional --}}
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                @if ($colegioActual->logo_path)
                    <img src="{{ asset('storage/'.$colegioActual->logo_path) }}" alt="Logo" class="h-10 w-10 shrink-0 rounded-xl object-cover">
                @else
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-fuchsia-500 to-indigo-500 text-sm font-black text-white">
                        CE
                    </div>
                @endif
                <div class="leading-tight">
                    <p class="text-sm font-semibold text-slate-800">{{ $colegioActual->nombre ?: config('app.name') }}</p>
                    <p class="text-xs text-slate-400">Año lectivo {{ $colegioActual->anio_lectivo_actual }}</p>
                </div>
            </a>

            <nav class="ml-2 hidden flex-1 items-center gap-1 lg:flex">
                @foreach (config('menus.'.auth()->user()->role->value, []) as $group)
                    @continue(isset($group['permiso']) && ! auth()->user()->puedeAcceder($group['permiso']))
                    <x-top-menu :group="$group" />
                @endforeach
            </nav>

            <div class="ml-auto flex items-center gap-2">
                {{-- Menú (móvil/tablet) --}}
                <details class="relative lg:hidden" data-menu>
                    <summary class="flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full text-slate-500 hover:bg-slate-100 hover:text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M2 5.75A.75.75 0 0 1 2.75 5h14.5a.75.75 0 0 1 0 1.5H2.75A.75.75 0 0 1 2 5.75Zm0 4.5A.75.75 0 0 1 2.75 9.5h14.5a.75.75 0 0 1 0 1.5H2.75a.75.75 0 0 1-.75-.75Zm.75 3.75a.75.75 0 0 0 0 1.5h14.5a.75.75 0 0 0 0-1.5H2.75Z" clip-rule="evenodd"/>
                        </svg>
                    </summary>
                    <nav class="absolute right-0 top-full z-20 mt-1.5 max-h-[75vh] w-80 max-w-[90vw] overflow-y-auto rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                        @foreach (config('menus.'.auth()->user()->role->value, []) as $group)
                            @continue(isset($group['permiso']) && ! auth()->user()->puedeAcceder($group['permiso']))
                            <details class="group/mgroup" data-submenu>
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-100">
                                    {{ $group['label'] }}
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-slate-400 transition-transform group-open/mgroup:rotate-90" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 0-1.06L11.94 10 7.21 5.29a.75.75 0 1 1 1.06-1.06l5.25 5.25a.75.75 0 0 1 0 1.06l-5.25 5.25a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/>
                                    </svg>
                                </summary>
                                <div class="ml-2 space-y-0.5 border-l border-slate-100 py-1 pl-2">
                                    @foreach ($group['items'] as $item)
                                        <x-mobile-menu-item :item="$item" />
                                    @endforeach
                                </div>
                            </details>
                        @endforeach
                    </nav>
                </details>

                {{-- Modo claro / oscuro --}}
                <x-tema-toggle />

                {{-- Notificaciones: mensajes sin leer --}}
                <details class="relative" data-menu>
                    <summary class="relative flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-full text-slate-500 hover:bg-slate-100 hover:text-slate-700"
                        title="{{ $mensajesNoLeidos ? $mensajesNoLeidos.' mensaje(s) sin leer' : 'Notificaciones' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M10 2a6 6 0 0 0-6 6c0 3.5-1.2 4.9-1.7 5.4a1 1 0 0 0 .7 1.6h14a1 1 0 0 0 .7-1.6c-.5-.5-1.7-1.9-1.7-5.4a6 6 0 0 0-6-6ZM8.3 17a1.7 1.7 0 0 0 3.4 0Z"/>
                        </svg>
                        @if ($mensajesNoLeidos)
                            <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-fuchsia-500 px-1 text-[10px] font-bold leading-none text-white">
                                {{ $mensajesNoLeidos > 9 ? '9+' : $mensajesNoLeidos }}
                            </span>
                        @endif
                    </summary>
                    <div class="absolute right-0 top-full z-20 mt-1.5 w-80 max-w-[90vw] rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                        <p class="px-2 pb-1 pt-1 text-sm font-medium text-slate-700">Notificaciones</p>
                        @forelse ($ultimosNoLeidos as $notificacion)
                            <a href="{{ route('account.mensajes.show', $notificacion->mensaje) }}" class="block rounded-lg px-2 py-2 hover:bg-slate-50">
                                <p class="truncate text-sm font-medium text-slate-800">✉️ {{ $notificacion->mensaje->remitente->name }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $notificacion->mensaje->asunto }}</p>
                            </a>
                        @empty
                            <p class="px-2 py-2 text-sm text-slate-400">No tienes notificaciones nuevas.</p>
                        @endforelse
                        <a href="{{ route('account.mensajes.index') }}" class="mt-1 block rounded-lg border-t border-slate-100 px-2 pt-2 text-center text-xs font-medium text-indigo-600 hover:underline">
                            {{ $mensajesNoLeidos > 5 ? 'Ver los '.$mensajesNoLeidos.' mensajes sin leer' : 'Ir al buzón de mensajes' }}
                        </a>
                    </div>
                </details>

                {{-- Cuenta --}}
                <details class="relative" data-menu>
                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full py-1 pl-1 pr-2 hover:bg-slate-100">
                        @if (auth()->user()->photoUrl())
                            <img src="{{ auth()->user()->photoUrl() }}" alt="Foto de perfil" class="h-8 w-8 rounded-full object-cover">
                        @else
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700">
                                {{ auth()->user()->initials() }}
                            </div>
                        @endif
                        <span class="hidden text-sm font-medium text-slate-700 sm:block">{{ auth()->user()->name }}</span>
                    </summary>
                    <div class="absolute right-0 top-full z-20 mt-1.5 min-w-[15rem] rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                        <div class="border-b border-slate-100 px-3 py-2">
                            <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-400">{{ auth()->user()->role->label() }}</p>
                        </div>
                        @foreach (config('menus.account', []) as $item)
                            <x-menu-item :item="$item" />
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 pt-1">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </div>
    </header>

    {{-- Contenido --}}
    <main class="mx-auto max-w-7xl px-4 py-6">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 text-sm text-slate-500 sm:grid-cols-3">
            <div>
                <p class="font-semibold text-slate-700">{{ $colegioActual->nombre ?: config('app.name') }}</p>
                <p class="mt-1">Sistema de gestión educativa</p>
                @if ($colegioActual->sitio_web)
                    <a href="{{ $colegioActual->sitio_web }}" target="_blank" class="mt-1 block text-indigo-600 hover:underline">{{ $colegioActual->sitio_web }}</a>
                @endif
            </div>
            <div>
                <p class="font-semibold text-slate-700">Horario de atención</p>
                <p class="mt-1">Lunes a viernes, 7:00 a.m. – 3:00 p.m.</p>
            </div>
            <div>
                <p class="font-semibold text-slate-700">Contacto</p>
                <p class="mt-1">
                    {{ $colegioActual->correo ?: 'Correo no configurado' }} · {{ $colegioActual->telefono ?: 'Teléfono no configurado' }}
                </p>
                <div class="mt-2 flex gap-3">
                    <a href="#" class="text-slate-400 hover:text-indigo-600" title="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M18 10a8 8 0 1 0-9.25 7.9v-5.59H6.9V10h1.85V8.4c0-1.83 1.09-2.84 2.76-2.84.8 0 1.63.14 1.63.14v1.8h-.92c-.9 0-1.18.56-1.18 1.14V10h2.02l-.32 2.31h-1.7v5.59A8 8 0 0 0 18 10Z"/></svg>
                    </a>
                    <a href="#" class="text-slate-400 hover:text-indigo-600" title="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 2c-2.17 0-2.44 0-3.3.05-.85.04-1.43.17-1.94.37-.53.2-.97.48-1.42.93-.45.45-.72.9-.93 1.42-.2.51-.33 1.09-.37 1.94C2 7.56 2 7.83 2 10s0 2.44.05 3.3c.04.85.17 1.43.37 1.94.2.53.48.97.93 1.42.45.45.9.72 1.42.93.51.2 1.09.33 1.94.37.86.05 1.13.05 3.3.05s2.44 0 3.3-.05c.85-.04 1.43-.17 1.94-.37.53-.2.97-.48 1.42-.93.45-.45.72-.9.93-1.42.2-.51.33-1.09.37-1.94.05-.86.05-1.13.05-3.3s0-2.44-.05-3.3c-.04-.85-.17-1.43-.37-1.94a3.8 3.8 0 0 0-.93-1.42 3.8 3.8 0 0 0-1.42-.93c-.51-.2-1.09-.33-1.94-.37C12.44 2 12.17 2 10 2Zm0 1.44c2.13 0 2.38 0 3.23.05.78.03 1.2.16 1.48.27.37.14.64.32.92.6.28.28.46.55.6.92.11.28.24.7.27 1.48.05.85.05 1.1.05 3.24s0 2.38-.05 3.23c-.03.78-.16 1.2-.27 1.48-.14.37-.32.64-.6.92-.28.28-.55.46-.92.6-.28.11-.7.24-1.48.27-.85.05-1.1.05-3.23.05s-2.38 0-3.24-.05c-.78-.03-1.2-.16-1.48-.27a2.5 2.5 0 0 1-.92-.6 2.5 2.5 0 0 1-.6-.92c-.11-.28-.24-.7-.27-1.48C3.44 12.38 3.44 12.13 3.44 10s0-2.38.05-3.24c.03-.78.16-1.2.27-1.48.14-.37.32-.64.6-.92.28-.28.55-.46.92-.6.28-.11.7-.24 1.48-.27C7.62 3.44 7.87 3.44 10 3.44Zm0 2.45a4.11 4.11 0 1 0 0 8.22 4.11 4.11 0 0 0 0-8.22Zm0 6.78a2.67 2.67 0 1 1 0-5.34 2.67 2.67 0 0 1 0 5.34Zm5.23-6.94a.96.96 0 1 1-1.92 0 .96.96 0 0 1 1.92 0Z" clip-rule="evenodd"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Botonera flotante lateral derecha --}}
    <div class="fixed right-4 top-1/2 hidden -translate-y-1/2 flex-col gap-3 lg:flex">
        <button type="button" title="Estadísticas" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-lg shadow hover:bg-indigo-50">📊</button>
        <a href="{{ route('account.mensajes.index') }}" title="Mensajes" class="relative flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-lg shadow hover:bg-indigo-50">
            ✉️
            @if ($mensajesNoLeidos)
                <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-fuchsia-500 px-1 text-[10px] font-bold leading-none text-white">{{ $mensajesNoLeidos > 9 ? '9+' : $mensajesNoLeidos }}</span>
            @endif
        </a>
        <button type="button" title="Ayuda" class="flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white text-lg shadow hover:bg-indigo-50">❓</button>
    </div>

    {{-- WhatsApp flotante --}}
    <a href="#" title="Escríbenos por WhatsApp" class="fixed bottom-5 right-5 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg hover:bg-emerald-600">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.5 14.4c-.3-.1-1.7-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6.1-.1.3-.3.4-.5.1-.1.2-.3.3-.4.1-.2 0-.3 0-.5s-.7-1.6-.9-2.2c-.2-.5-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1.1 2.8 1.2 3c.1.2 2.2 3.4 5.3 4.7.7.3 1.3.5 1.8.7.7.2 1.4.2 1.9.1.6-.1 1.7-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.2-.3-.2-.5-.3Z"/>
            <path fill-rule="evenodd" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 1.6a8.4 8.4 0 0 1 7 13c-.1.1 1.7 5.1 1.7 5.1s-5.1-1.6-5.2-1.5a8.4 8.4 0 1 1-3.5-16.6Z" clip-rule="evenodd"/>
        </svg>
    </a>
</body>
</html>
