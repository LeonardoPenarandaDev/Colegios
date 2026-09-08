<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restablecer contraseña — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative min-h-screen overflow-hidden bg-slate-950 text-slate-100 antialiased">

    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-fuchsia-600/30 blur-3xl"></div>
        <div class="absolute -right-24 top-1/3 h-[28rem] w-[28rem] rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute bottom-[-10rem] left-1/3 h-96 w-96 rounded-full bg-indigo-600/30 blur-3xl"></div>
    </div>

    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="mb-6 flex flex-col items-center text-center">
            <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-indigo-500 text-xl font-black shadow-lg shadow-fuchsia-500/30">
                CE
            </div>
            <h1 class="text-lg font-semibold tracking-tight text-white">{{ config('app.name') }}</h1>
            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Restablecer contraseña</p>
        </div>

        <div class="w-full max-w-md rounded-3xl border border-white/10 bg-white/[0.06] p-6 shadow-2xl shadow-black/40 backdrop-blur-xl sm:p-8">
            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-400">Correo electrónico</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $email) }}"
                        required
                        autofocus
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-400">Nueva contraseña</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Mínimo 8 caracteres"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-400">Confirmar contraseña</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-3 text-sm font-semibold text-white shadow-lg shadow-fuchsia-500/20 transition hover:from-fuchsia-400 hover:to-indigo-400"
                >
                    Restablecer contraseña
                </button>
            </form>
        </div>
    </div>
</body>
</html>
