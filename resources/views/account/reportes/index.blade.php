@extends('layouts.app')

@section('title', 'Lista de reportes')

@section('content')
    @php
        $colorFormato = [
            'pantalla' => 'bg-sky-50 text-sky-700',
            'imprimible' => 'bg-emerald-50 text-emerald-700',
            'pdf' => 'bg-rose-50 text-rose-700',
            'csv' => 'bg-amber-50 text-amber-700',
        ];
    @endphp

    <div class="mx-auto max-w-5xl" data-reportes>
        <div class="mb-6">
            <h1 class="text-lg font-semibold text-slate-800">Lista de reportes</h1>
            <p class="mt-1 text-sm text-slate-500">
                Las consultas, listados y documentos imprimibles a los que tienes acceso
                (<span data-reportes-contador>{{ $total }}</span> de {{ $total }}).
            </p>
        </div>

        @if ($total === 0)
            <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500 shadow-sm">
                Tu cuenta todavía no tiene reportes disponibles.
            </div>
        @else
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <input type="search" data-reportes-buscar placeholder="Buscar un reporte… (ej. certificado, asistencia, notas)"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <div class="flex shrink-0 gap-1.5 text-xs font-medium">
                    <button type="button" data-reportes-formato="" class="rounded-full bg-indigo-600 px-3 py-1.5 text-white">Todos</button>
                    @foreach ($formatos as $clave => $etiqueta)
                        <button type="button" data-reportes-formato="{{ $clave }}" class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-600 hover:bg-slate-200">{{ $etiqueta }}</button>
                    @endforeach
                </div>
            </div>

            <div class="space-y-8">
                @foreach ($grupos as $clave => $reportes)
                    <section data-reportes-grupo>
                        <h2 class="mb-3 flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-slate-500">
                            <span aria-hidden="true">{{ $categorias[$clave]['icono'] }}</span>
                            {{ $categorias[$clave]['titulo'] }}
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-medium normal-case tracking-normal text-slate-500">{{ $reportes->count() }}</span>
                        </h2>

                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($reportes as $reporte)
                                <a href="{{ $reporte['href'] }}"
                                    data-reporte
                                    data-texto="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($reporte['titulo'].' '.$reporte['descripcion'])) }}"
                                    data-formatos="{{ implode(' ', $reporte['formatos']) }}"
                                    class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-indigo-200 hover:shadow-md">
                                    <span class="text-sm font-semibold text-slate-800 group-hover:text-indigo-700">{{ $reporte['titulo'] }}</span>
                                    <span class="mt-1 flex-1 text-xs text-slate-500">{{ $reporte['descripcion'] }}</span>
                                    <span class="mt-3 flex flex-wrap gap-1">
                                        @foreach ($reporte['formatos'] as $formato)
                                            <span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $colorFormato[$formato] }}">{{ $formatos[$formato] }}</span>
                                        @endforeach
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <p data-reportes-vacio class="hidden rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-500 shadow-sm">
                Ningún reporte coincide con la búsqueda.
            </p>
        @endif
    </div>
@endsection
