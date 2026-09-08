@extends('layouts.app')

@section('title', 'Cambiar foto')

@section('content')
    <div class="mx-auto max-w-lg">
        <h1 class="mb-6 text-lg font-semibold text-slate-800">Cambiar foto de perfil</h1>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @if (session('status'))
                <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                    {{ session('status') }}
                </p>
            @endif

            <div class="mb-6 flex items-center gap-4">
                @if (auth()->user()->photoUrl())
                    <img src="{{ auth()->user()->photoUrl() }}" alt="Foto de perfil" class="h-16 w-16 rounded-full object-cover">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-indigo-100 text-lg font-semibold text-indigo-700">
                        {{ auth()->user()->initials() }}
                    </div>
                @endif
                <div>
                    <p class="font-medium text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-slate-500">{{ auth()->user()->role->label() }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('account.photo.update') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="photo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Nueva foto</label>
                    <input
                        id="photo"
                        name="photo"
                        type="file"
                        accept="image/*"
                        required
                        class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100"
                    >
                    @error('photo')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 py-2.5 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400"
                >
                    Subir foto
                </button>
            </form>
        </div>
    </div>
@endsection
