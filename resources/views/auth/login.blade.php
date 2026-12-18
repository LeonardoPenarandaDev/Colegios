<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión — {{ $colegioActual->nombre ?: config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-slate-50 text-slate-800 antialiased">

    {{-- Fondo decorativo --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-fuchsia-200/50 blur-3xl"></div>
        <div class="absolute -right-24 top-1/3 h-[28rem] w-[28rem] rounded-full bg-emerald-200/40 blur-3xl"></div>
        <div class="absolute bottom-[-10rem] left-1/3 h-96 w-96 rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_1px_1px,rgba(15,23,42,0.05)_1px,transparent_0)] bg-[length:28px_28px]"></div>
    </div>

    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">

        {{-- Identidad --}}
        <div class="mb-6 flex flex-col items-center text-center">
            <div class="relative mb-4">
                <div class="absolute inset-0 -m-3 rounded-full bg-gradient-to-br from-fuchsia-400 to-indigo-400 opacity-30 blur-2xl"></div>
                @if ($colegioActual->logo_path)
                    <img src="{{ asset('storage/'.$colegioActual->logo_path) }}" alt="Logo"
                        class="relative h-28 w-28 rounded-3xl border-4 border-white bg-white object-cover shadow-xl shadow-indigo-500/20">
                @else
                    <div class="relative flex h-28 w-28 items-center justify-center rounded-3xl border-4 border-white bg-gradient-to-br from-fuchsia-500 to-indigo-500 text-3xl font-black text-white shadow-xl shadow-indigo-500/20">
                        {{ collect(explode(' ', $colegioActual->nombre ?: config('app.name')))->map(fn ($p) => mb_substr($p, 0, 1))->join('') }}
                    </div>
                @endif
            </div>
            <h1 class="text-lg font-semibold tracking-tight text-slate-800">{{ $colegioActual->nombre ?: config('app.name') }}</h1>
            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Plataforma de gestión escolar</p>
        </div>

        {{-- Card --}}
        <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8">

            @if (session('status'))
                <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-center text-sm text-emerald-700">
                    {{ session('status') }}
                </p>
            @endif

            {{-- Ticker de avisos --}}
            <div data-carousel class="relative mb-6 h-9 overflow-hidden rounded-full border border-slate-200 bg-slate-50 px-4">
                <div class="flex h-full items-center justify-center gap-2 text-center">
                    <div data-carousel-slide class="absolute inset-0 flex items-center justify-center px-8 text-xs font-medium text-emerald-600">
                        ✦ Bienvenidos al nuevo sistema de gestión educativa
                    </div>
                    <div data-carousel-slide class="absolute inset-0 hidden items-center justify-center px-8 text-xs font-medium text-amber-600">
                        ✦ Matrículas abiertas para el próximo año lectivo
                    </div>
                    <div data-carousel-slide class="absolute inset-0 hidden items-center justify-center px-8 text-xs font-medium text-sky-600">
                        ✦ Consulta el calendario académico del año en curso
                    </div>
                </div>
                <button data-carousel-prev type="button" class="absolute left-1 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full text-slate-400 hover:bg-slate-200/70 hover:text-slate-600" aria-label="Anterior">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 0 1 0 1.06L8.06 10l4.73 4.71a.75.75 0 1 1-1.06 1.06l-5.25-5.25a.75.75 0 0 1 0-1.06l5.25-5.25a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd"/></svg>
                </button>
                <button data-carousel-next type="button" class="absolute right-1 top-1/2 flex h-7 w-7 -translate-y-1/2 items-center justify-center rounded-full text-slate-400 hover:bg-slate-200/70 hover:text-slate-600" aria-label="Siguiente">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 0 1 0-1.06L11.94 10 7.21 5.29a.75.75 0 1 1 1.06-1.06l5.25 5.25a.75.75 0 0 1 0 1.06l-5.25 5.25a.75.75 0 0 1-1.06 0Z" clip-rule="evenodd"/></svg>
                </button>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Usuario</label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        placeholder="Escribe tu usuario"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                    @error('username')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Contraseña</label>
                    <div class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 pr-10 text-sm text-slate-800 placeholder-slate-400 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                        >
                        <button
                            type="button"
                            data-toggle-password="password"
                            class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-600"
                            aria-label="Mostrar u ocultar contraseña"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 3C5 3 1.7 6.5.5 10c1.2 3.5 4.5 7 9.5 7s8.3-3.5 9.5-7C18.3 6.5 15 3 10 3zm0 11.5A4.5 4.5 0 1 1 10 5.5a4.5 4.5 0 0 1 0 9zM10 8a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:from-fuchsia-400 hover:to-indigo-400"
                >
                    Ingresar a la plataforma
                </button>

                <div class="text-center">
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-slate-500 underline decoration-dotted underline-offset-4 hover:text-slate-700">
                        ¿Olvidaste tu contraseña?
                    </a>
                </div>
            </form>
        </div>

        {{-- Dock inferior --}}
        <div class="mt-6 flex items-center gap-3 rounded-full border border-slate-200 bg-white px-4 py-2 shadow-sm shadow-slate-200/60">
            @foreach (['📊' => 'Estadísticas', '✉️' => 'Mensajes', '❓' => 'Ayuda'] as $icon => $label)
                <button type="button" title="{{ $label }}" class="flex h-8 w-8 items-center justify-center rounded-full text-sm text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                    {{ $icon }}
                </button>
            @endforeach
        </div>
    </div>
</body>
</html>
