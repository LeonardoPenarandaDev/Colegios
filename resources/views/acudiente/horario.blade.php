@extends('layouts.app')

@section('title', 'Horario de mi hijo(a)')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Horario de {{ $hijoActual->nombreCompleto() }}</h1>

        @include('acudiente._selector-hijo')

        @if (! $matricula)
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-6 text-center text-sm text-slate-400">
                No tiene una matrícula activa en el año lectivo actual.
            </p>
        @else
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="mb-3 text-sm font-semibold text-slate-700">Asignaturas</p>
                <div class="grid gap-2 sm:grid-cols-2">
                    @foreach ($asignaciones as $asignacion)
                        <div class="rounded-xl border border-slate-100 px-3 py-2.5 text-sm text-slate-700">
                            <span class="font-medium">{{ $asignacion->area->nombre }}</span> — {{ $asignacion->docente->name }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @if ($horarios->isEmpty())
                    <p class="px-4 py-6 text-center text-sm text-slate-400">Aún no hay horario registrado para su grupo.</p>
                @else
                    @foreach ($dias as $dia)
                        @continue(! $horarios->has($dia))
                        <div class="border-b border-slate-100 last:border-b-0">
                            <div class="bg-slate-50 px-4 py-2 text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $dia }}</div>
                            <table class="w-full text-left text-sm">
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($horarios->get($dia) as $bloque)
                                        <tr>
                                            <td class="px-4 py-2 text-slate-500">{{ substr($bloque['hora_inicio'], 0, 5) }} – {{ substr($bloque['hora_fin'], 0, 5) }}</td>
                                            <td class="px-4 py-2 font-medium text-slate-700">{{ $bloque['area'] }}</td>
                                            <td class="px-4 py-2 text-slate-500">{{ $bloque['docente'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                @endif
            </div>
        @endif
    </div>
@endsection
