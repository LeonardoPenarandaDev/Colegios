@extends('layouts.app')

@section('title', 'Desempeños/DBA — Seguimiento')

@section('content')
    <div class="mx-auto max-w-4xl">
        <h1 class="mb-2 text-lg font-semibold text-slate-800">Seguimiento de desempeños / D.B.A.</h1>
        <p class="mb-6 text-sm text-slate-500">
            Cobertura de desempeños registrados por área y grado, sobre {{ $totalPeriodos }} período(s) del año lectivo {{ now()->year }}.
        </p>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Área</th>
                        @foreach ($grados as $grado)
                            <th class="px-4 py-3 text-center">{{ $grado->nombre }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($areas as $area)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $area->nombre }}</td>
                            @foreach ($grados as $grado)
                                @php $count = $conteos->get($area->id.'-'.$grado->id, 0); @endphp
                                <td class="px-4 py-3 text-center">
                                    @if ($count > 0)
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">{{ $count }}</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700">0</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ $grados->count() + 1 }}" class="px-4 py-6 text-center text-slate-400">Aún no hay áreas o grados registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
