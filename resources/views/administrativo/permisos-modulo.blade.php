@extends('layouts.app')

@section('title', 'Permisos de acceso')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-2 text-lg font-semibold text-slate-800">Permisos de acceso por módulo</h1>
        <p class="mb-6 text-sm text-slate-500">
            Otorga o revoca acceso a módulos adicionales para cuentas Administrativas. Directivo siempre
            tiene acceso completo y no aparece aquí.
        </p>

        <x-status-banner />

        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Administrativo</th>
                        @foreach ($modulos as $slug => $nombre)
                            <th class="px-4 py-3 text-center">{{ $nombre }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $usuario->name }}</td>
                            @foreach ($modulos as $slug => $nombre)
                                @php $tiene = $usuario->permisosModulo->contains('modulo', $slug); @endphp
                                <td class="px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('administrativo.permisos-modulo.toggle', $usuario) }}">
                                        @csrf
                                        <input type="hidden" name="modulo" value="{{ $slug }}">
                                        <button type="submit" class="rounded-full px-3 py-1 text-xs font-medium {{ $tiene ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200' }}">
                                            {{ $tiene ? 'Otorgado' : 'Sin acceso' }}
                                        </button>
                                    </form>
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($modulos) + 1 }}" class="px-4 py-6 text-center text-slate-400">Aún no hay usuarios con rol Administrativo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
