@extends('layouts.app')

@section('title', 'Desempeños')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Desempeños / D.B.A. de {{ $hijoActual->nombreCompleto() }}</h1>

        @include('acudiente._selector-hijo')

        @if (! $matricula)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                No tiene una matrícula activa en el año lectivo actual.
            </p>
        @else
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Área</th>
                            <th class="px-4 py-3">Período</th>
                            <th class="px-4 py-3">Nivel</th>
                            <th class="px-4 py-3">Descripción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($desempenos as $desempeno)
                            <tr>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $desempeno->area->nombre }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $desempeno->periodo->nombre }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $desempeno->nivel }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $desempeno->descripcion }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-400">Aún no hay desempeños registrados para su grado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
