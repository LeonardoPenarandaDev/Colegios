@extends('layouts.imprimible')

@section('title', $titulo)

@section('documento')
    <h1 class="mb-2 text-center text-xl font-bold uppercase tracking-wide text-slate-800">{{ $titulo }}</h1>
    <p class="mb-6 text-center text-sm text-slate-500">
        @if ($grupo)
            {{ $grupo->curso->grado->nombre }} · Grupo {{ $grupo->nombre }} —
        @endif
        {{ \Illuminate\Support\Carbon::parse($fecha)->format('d/m/Y') }}
    </p>

    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                <th class="py-2">#</th>
                <th class="py-2">Nombre</th>
                @foreach ($columnas as $columna)
                    <th class="py-2">{{ $columna }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($personas as $i => $persona)
                <tr>
                    <td class="py-3 text-slate-500">{{ $i + 1 }}</td>
                    <td class="py-3 font-medium text-slate-700">{{ method_exists($persona, 'nombreCompleto') ? $persona->nombreCompleto() : $persona->name }}</td>
                    @foreach ($columnas as $columna)
                        <td class="py-3">&nbsp;</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($columnas) + 2 }}" class="py-6 text-center text-slate-400">No hay personas para listar.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
