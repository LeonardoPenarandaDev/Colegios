{{-- Logo y nombre del colegio en las pantallas de ingreso. Variable opcional: $subtitulo --}}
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
    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $subtitulo ?? 'Plataforma de gestión escolar' }}</p>
</div>
