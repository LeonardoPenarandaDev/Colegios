@extends('layouts.app')

@section('title', 'Gráficas de rendimiento')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-slate-800">Gráficas de rendimiento</h1>
            @if ($grupoSeleccionado && $periodoSeleccionado)
                <a href="{{ route('academico.estadisticas.index', ['modo' => 'rendimiento', 'grupo' => $grupoSeleccionado->id, 'periodo' => $periodoSeleccionado->id]) }}" class="text-sm font-medium text-indigo-600 hover:underline">
                    Ver como tabla
                </a>
            @endif
        </div>

        @include('academico.estadisticas._filtro')

        @if (! $grupoSeleccionado || ! $periodoSeleccionado)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                Selecciona un grupo y un período.
            </p>
        @elseif ($porArea->isEmpty())
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                No hay áreas con calificaciones para este grupo.
            </p>
        @else
            {{-- Promedio por área --}}
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="mb-4 text-sm font-semibold text-slate-700">Promedio por área</p>
                <div class="space-y-3">
                    @foreach ($porArea as $fila)
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-600">{{ $fila['area']->nombre }}</span>
                                <span class="tabular-nums text-slate-500">{{ $fila['promedio'] !== null ? number_format($fila['promedio'], 1) : '—' }}</span>
                            </div>
                            <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-[#2a78d6]" style="width: {{ $fila['promedio'] !== null ? min(100, $fila['promedio'] / 5 * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Aprobación por área --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <p class="text-sm font-semibold text-slate-700">Aprobación por área</p>
                    <div class="flex items-center gap-4 text-xs text-slate-500">
                        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#0ca30c]"></span> Aprobados</span>
                        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-[#d03b3b]"></span> Reprobados</span>
                    </div>
                </div>
                <div class="space-y-3">
                    @foreach ($porArea as $fila)
                        @php $total = $fila['aprobados'] + $fila['reprobados']; @endphp
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-medium text-slate-600">{{ $fila['area']->nombre }}</span>
                                <span class="tabular-nums text-slate-500">{{ $fila['aprobados'] }}/{{ $total }} ({{ $fila['porcentaje'] }}%)</span>
                            </div>
                            <div class="flex h-2.5 w-full overflow-hidden rounded-full bg-slate-100">
                                @if ($total > 0)
                                    <div class="h-full bg-[#0ca30c]" style="width: {{ $fila['aprobados'] / $total * 100 }}%"></div>
                                    <div class="h-full bg-[#d03b3b]" style="width: {{ $fila['reprobados'] / $total * 100 }}%"></div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
