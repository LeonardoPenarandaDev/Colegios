<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar contraseña — {{ config('app.name') }}</title>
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
            <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Recuperar contraseña</p>
        </div>

        <div class="w-full max-w-md rounded-3xl border border-white/10 bg-white/[0.06] p-6 shadow-2xl shadow-black/40 backdrop-blur-xl sm:p-8">
            <p class="mb-5 text-sm text-slate-400">
                Escribe el correo asociado a tu cuenta y te enviaremos un enlace para restablecer tu contraseña.
            </p>

            @if (session('status'))
                <p class="mb-4 rounded-lg border border-emerald-400/30 bg-emerald-400/10 px-3 py-2 text-sm text-emerald-300">
                    {{ session('status') }}
                </p>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-400">Correo electrónico</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="tucorreo@colegio.edu"
                        class="w-full rounded-xl border border-white/10 bg-black/20 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-fuchsia-400 focus:outline-none focus:ring-1 focus:ring-fuchsia-400"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-3 text-sm font-semibold text-white shadow-lg shadow-fuchsia-500/20 transition hover:from-fuchsia-400 hover:to-indigo-400"
                >
                    Enviar enlace de recuperación
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-xs font-medium text-slate-400 underline decoration-dotted underline-offset-4 hover:text-slate-200">
                        Volver a iniciar sesión
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
