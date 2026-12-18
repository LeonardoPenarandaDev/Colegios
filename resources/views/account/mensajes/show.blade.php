@extends('layouts.app')

@section('title', $mensaje->asunto)

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('account.mensajes.index', $mensaje->remitente_id === auth()->id() && ! $mensaje->usuariosDestinatarios->contains('id', auth()->id()) ? ['carpeta' => 'enviados'] : []) }}"
                class="text-sm font-medium text-indigo-600 hover:underline">← Volver al buzón</a>
            <div class="flex gap-2">
                @if ($mensaje->remitente_id !== auth()->id())
                    <form method="POST" action="{{ route('account.mensajes.no-leido', $mensaje) }}">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="rounded-lg px-3 py-1.5 text-sm text-slate-600 hover:bg-slate-100">Marcar como no leído</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('account.mensajes.destroy', $mensaje) }}" onsubmit="return confirm('¿Eliminar este mensaje de tu buzón?')">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="carpeta" value="{{ $mensaje->remitente_id === auth()->id() ? 'enviados' : 'entrada' }}">
                    <button type="submit" class="rounded-lg px-3 py-1.5 text-sm text-rose-600 hover:bg-rose-50">Eliminar</button>
                </form>
            </div>
        </div>

        <x-status-banner />

        <h1 class="mb-4 text-lg font-semibold text-slate-800">{{ $conversacion->first()->asunto }}</h1>

        <div class="space-y-3">
            @foreach ($conversacion as $m)
                @php $propio = $m->remitente_id === auth()->id(); @endphp
                <article id="m{{ $m->id }}" @class([
                    'rounded-2xl border bg-white p-5 shadow-sm',
                    'border-indigo-300 ring-1 ring-indigo-200' => $m->id === $mensaje->id && $conversacion->count() > 1,
                    'border-slate-200' => ! ($m->id === $mensaje->id && $conversacion->count() > 1),
                ])>
                    <header class="mb-3 flex flex-wrap items-start justify-between gap-2">
                        <div class="flex items-center gap-3">
                            @if ($m->remitente->photoUrl())
                                <img src="{{ $m->remitente->photoUrl() }}" alt="" class="h-9 w-9 rounded-full object-cover">
                            @else
                                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-xs font-semibold text-indigo-700">{{ $m->remitente->initials() }}</div>
                            @endif
                            <div class="leading-tight">
                                <p class="text-sm font-semibold text-slate-800">{{ $propio ? 'Tú' : $m->remitente->name }}
                                    <span class="font-normal text-slate-400">· {{ $m->remitente->role->label() }}</span></p>
                                <p class="text-xs text-slate-500">
                                    Para:
                                    @if (! $propio && $m->usuariosDestinatarios->count() > 1)
                                        {{-- Como copia oculta: quien recibe no ve a los demás destinatarios (privacidad en envíos masivos). --}}
                                        ti y {{ $m->usuariosDestinatarios->count() - 1 }} {{ $m->usuariosDestinatarios->count() - 1 === 1 ? 'persona más' : 'personas más' }}
                                    @elseif ($m->usuariosDestinatarios->count() > 5)
                                        {{ $m->usuariosDestinatarios->take(5)->map(fn ($u) => $u->id === auth()->id() ? 'ti' : $u->name)->join(', ') }}
                                        <details class="inline">
                                            <summary class="inline cursor-pointer text-indigo-600">y {{ $m->usuariosDestinatarios->count() - 5 }} más</summary>
                                            <span>{{ $m->usuariosDestinatarios->skip(5)->pluck('name')->join(', ') }}</span>
                                        </details>
                                    @else
                                        {{ $m->usuariosDestinatarios->map(fn ($u) => $u->id === auth()->id() ? 'ti' : $u->name)->join(', ') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="text-right text-xs text-slate-400">
                            {{ $m->created_at->format('d/m/Y H:i') }}
                            @if ($propio && $m->usuariosDestinatarios->count() === 1)
                                <p>{{ $m->usuariosDestinatarios->first()->pivot->leido_at ? '✓✓ Leído' : '✓ Enviado' }}</p>
                            @elseif ($propio)
                                <p>Leído por {{ $m->usuariosDestinatarios->whereNotNull('pivot.leido_at')->count() }} de {{ $m->usuariosDestinatarios->count() }}</p>
                            @endif
                        </div>
                    </header>

                    <div class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $m->cuerpo }}</div>

                    @if ($m->adjunto_path)
                        <a href="{{ route('account.mensajes.adjunto', $m) }}" class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-700 hover:bg-slate-100">
                            📎 {{ $m->adjunto_nombre }}
                        </a>
                    @endif
                </article>
            @endforeach
        </div>

        {{-- Responder --}}
        @if ($responderA->isNotEmpty())
            <form method="POST" action="{{ route('account.mensajes.responder', $mensaje) }}" enctype="multipart/form-data"
                class="mt-6 space-y-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                @csrf
                <p class="text-sm text-slate-600">
                    Responder a <span class="font-medium text-slate-800">{{ $responderA->count() > 3 ? $responderA->take(3)->pluck('name')->join(', ').' y '.($responderA->count() - 3).' más' : $responderA->pluck('name')->join(', ') }}</span>
                </p>
                <textarea name="cuerpo" rows="4" required placeholder="Escribe tu respuesta…"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('cuerpo') }}</textarea>
                @error('cuerpo') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <input type="file" name="adjunto" class="text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200">
                    <button type="submit" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-6 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Responder
                    </button>
                </div>
                @error('adjunto') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
            </form>
        @endif
    </div>
@endsection
