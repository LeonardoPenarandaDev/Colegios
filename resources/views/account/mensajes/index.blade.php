@extends('layouts.app')

@section('title', 'Buzón de mensajes')

@section('content')
    <div class="mx-auto max-w-4xl">
        @include('account.mensajes._pestanas')

        <x-status-banner />

        <form method="GET" class="mb-4 flex gap-2">
            @if ($carpeta === 'enviados') <input type="hidden" name="carpeta" value="enviados"> @endif
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Buscar por asunto, texto{{ $carpeta === 'entrada' ? ' o remitente' : '' }}…"
                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            <button type="submit" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200">Buscar</button>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <ul class="divide-y divide-slate-100">
                @forelse ($items as $item)
                    @php
                        $mensaje = $carpeta === 'entrada' ? $item->mensaje : $item;
                        $noLeido = $carpeta === 'entrada' && ! $item->leido_at;
                    @endphp
                    <li>
                        <a href="{{ route('account.mensajes.show', $mensaje) }}" @class([
                            'flex items-start gap-3 px-4 py-3 hover:bg-slate-50',
                            'bg-indigo-50/60' => $noLeido,
                        ])>
                            <span @class(['mt-2 h-2 w-2 shrink-0 rounded-full', 'bg-fuchsia-500' => $noLeido, 'bg-transparent' => ! $noLeido])></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-baseline justify-between gap-3">
                                    <p @class(['truncate text-sm', 'font-semibold text-slate-900' => $noLeido, 'text-slate-700' => ! $noLeido])>
                                        @if ($carpeta === 'entrada')
                                            {{ $mensaje->remitente->name }}
                                        @else
                                            <span class="text-slate-400">Para:</span> {{ $mensaje->resumenDestinatarios() }}
                                        @endif
                                    </p>
                                    <span class="shrink-0 text-xs text-slate-400" title="{{ $mensaje->created_at->format('d/m/Y H:i') }}">
                                        {{ $mensaje->created_at->isToday() ? $mensaje->created_at->format('H:i') : $mensaje->created_at->format('d/m/Y') }}
                                    </span>
                                </div>
                                <p @class(['truncate text-sm', 'font-semibold text-slate-800' => $noLeido, 'text-slate-600' => ! $noLeido])>
                                    {{ $mensaje->asunto }}
                                    @if ($mensaje->adjunto_path) <span title="Tiene un archivo adjunto">📎</span> @endif
                                </p>
                                <p class="truncate text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($mensaje->cuerpo, 140) }}</p>
                            </div>
                        </a>
                    </li>
                @empty
                    <li class="px-4 py-10 text-center text-sm text-slate-400">
                        @if ($buscar !== '')
                            No hay mensajes que coincidan con “{{ $buscar }}”.
                        @elseif ($carpeta === 'entrada')
                            No tienes mensajes recibidos.
                        @else
                            No has enviado mensajes.
                        @endif
                    </li>
                @endforelse
            </ul>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </div>
@endsection
