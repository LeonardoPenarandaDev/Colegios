<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restablecer contraseña — {{ $colegioActual->nombre ?: config('app.name') }}</title>
    @include('partials.tema')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-slate-50 text-slate-800 antialiased">

    @include('auth.partials.fondo')

    <x-tema-toggle class="absolute right-4 top-4 z-10" />

    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
        @include('auth.partials.identidad', ['subtitulo' => 'Restablecer contraseña'])

        <div class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Correo electrónico</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nueva contraseña</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Mínimo 8 caracteres"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Confirmar contraseña</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 transition hover:from-fuchsia-400 hover:to-indigo-400"
                >
                    Restablecer contraseña
                </button>
            </form>
        </div>
    </div>
</body>
</html>
