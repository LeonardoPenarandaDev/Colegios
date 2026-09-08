@extends('layouts.imprimible')

@section('title', $acta->titulo)

@section('documento')
    <div class="mb-6 text-center">
        <p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ $acta->categoria }}</p>
        <h1 class="text-xl font-bold uppercase tracking-wide text-slate-800">{{ $acta->titulo }}</h1>
        <p class="mt-1 text-sm text-slate-500">{{ \Illuminate\Support\Carbon::parse($acta->fecha)->translatedFormat('d \d\e F \d\e Y') }}</p>
    </div>

    @if ($asistentes->isNotEmpty())
        <section class="mb-6">
            <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Asistentes</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                        <th class="w-8 py-1">#</th>
                        <th class="py-1">Nombre</th>
                        <th class="py-1">Firma</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($asistentes as $i => $nombre)
                        <tr>
                            <td class="py-3 align-bottom text-slate-500">{{ $i + 1 }}</td>
                            <td class="py-3 align-bottom text-slate-700">{{ $nombre }}</td>
                            <td class="py-3 align-bottom"><div class="border-b border-slate-400">&nbsp;</div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif

    <section class="mb-6">
        <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Desarrollo de la reunión</h2>
        <p class="whitespace-pre-line text-justify text-sm leading-relaxed text-slate-700">{{ $acta->desarrollo }}</p>
    </section>

    @if ($acta->compromisos)
        <section class="mb-6">
            <h2 class="mb-2 border-b border-slate-200 pb-1 text-xs font-semibold uppercase tracking-wide text-indigo-600">Compromisos</h2>
            <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $acta->compromisos }}</p>
        </section>
    @endif

    <p class="text-xs text-slate-400">Acta registrada por {{ $acta->registradoPor->name ?? '—' }}.</p>

    @if ($asistentes->isEmpty())
        <div class="mt-16 flex flex-wrap justify-center gap-x-16 gap-y-10">
            <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Firma</p>
            <p class="w-56 border-t border-slate-400 pt-2 text-center text-sm text-slate-600">Firma</p>
        </div>
    @endif
@endsection
