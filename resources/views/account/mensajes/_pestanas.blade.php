{{-- Encabezado del buzón: título, botón Redactar y pestañas. Variables: $carpeta (entrada|enviados|null), $noLeidos --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-lg font-semibold text-slate-800">Buzón de mensajes</h1>
    <a href="{{ route('account.mensajes.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M2.695 14.763l-1.262 3.154a.5.5 0 0 0 .65.65l3.155-1.262a4 4 0 0 0 1.343-.885L17.5 5.5a2.121 2.121 0 0 0-3-3L3.58 13.42a4 4 0 0 0-.885 1.343Z"/></svg>
        Redactar
    </a>
</div>

<div class="mb-4 flex gap-1 border-b border-slate-200">
    @foreach (['entrada' => 'Recibidos', 'enviados' => 'Enviados'] as $clave => $etiqueta)
        <a href="{{ route('account.mensajes.index', $clave === 'enviados' ? ['carpeta' => 'enviados'] : []) }}"
            @class([
                '-mb-px flex items-center gap-2 border-b-2 px-4 py-2 text-sm font-medium',
                'border-indigo-500 text-indigo-700' => ($carpeta ?? null) === $clave,
                'border-transparent text-slate-500 hover:text-slate-700' => ($carpeta ?? null) !== $clave,
            ])>
            {{ $etiqueta }}
            @if ($clave === 'entrada' && ($noLeidos ?? 0) > 0)
                <span class="rounded-full bg-fuchsia-500 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">{{ $noLeidos }}</span>
            @endif
        </a>
    @endforeach
</div>
