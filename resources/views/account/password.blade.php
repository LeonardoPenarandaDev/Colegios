@extends('layouts.app')

@section('title', 'Cambiar clave')

@section('content')
    <div class="mx-auto max-w-lg">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Cambiar clave</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if (session('status'))
                <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                    {{ session('status') }}
                </p>
            @endif

            <form method="POST" action="{{ route('account.password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Contraseña actual</label>
                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                    >
                    @error('current_password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nueva contraseña</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="Mínimo 8 caracteres"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Confirmar nueva contraseña</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400"
                >
                    Guardar cambios
                </button>
            </form>
        </div>
    </div>
@endsection
