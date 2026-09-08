@extends('layouts.app')

@section('title', $titulo)

@section('content')
    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">{{ $titulo }}</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if ($graduados->isEmpty())
                <p class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-sm text-amber-700">
                    Aún no hay estudiantes con estado "Graduado". Cambia el estado de una matrícula en
                    <a href="{{ route('administrativo.estudiante.matricula.index', 'actual') }}" class="underline">Matrícula</a>.
                </p>
            @else
                <form method="GET" action="{{ route('administrativo.graduados.diploma') }}" class="flex items-end gap-3">
                    <div class="flex-1">
                        <label for="estudiante" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Graduado</label>
                        <select id="estudiante" name="estudiante" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                            <option value="" disabled selected>-Seleccionar-</option>
                            @foreach ($graduados as $matricula)
                                <option value="{{ $matricula->estudiante_id }}">{{ $matricula->estudiante->nombreCompleto() }} ({{ $matricula->anio_lectivo }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="shrink-0 rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
                        Generar
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
