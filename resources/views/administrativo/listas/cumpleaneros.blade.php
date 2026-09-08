@extends('layouts.app')

@section('title', 'Cumpleañeros')

@section('content')
    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Cumpleañeros</h1>

        <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form method="GET" action="{{ route('administrativo.listas.cumpleaneros') }}">
                <label for="mes" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Mes</label>
                <select id="mes" name="mes" onchange="this.form.submit()" class="w-full max-w-xs rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($mes === $m)>{{ \Illuminate\Support\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </form>
        </div>

        <div class="grid gap-6 sm:grid-cols-2">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700">Estudiantes</div>
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($estudiantes as $estudiante)
                            <tr>
                                <td class="px-4 py-2.5 text-slate-500">{{ $estudiante->fecha_nacimiento->format('d') }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-700">{{ $estudiante->nombreCompleto() }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-4 py-6 text-center text-slate-400">Nadie cumple años este mes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700">Personal</div>
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($personal as $persona)
                            <tr>
                                <td class="px-4 py-2.5 text-slate-500">{{ $persona->hojaVida->fecha_nacimiento->format('d') }}</td>
                                <td class="px-4 py-2.5 font-medium text-slate-700">{{ $persona->name }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-400">{{ $persona->role->label() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-6 text-center text-slate-400">Nadie cumple años este mes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
