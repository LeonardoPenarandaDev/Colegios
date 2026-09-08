@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="mx-auto max-w-lg text-center">
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 shadow-sm">
            <p class="text-4xl">🚧</p>
            <h1 class="mt-3 text-lg font-semibold text-slate-800">{{ $title }}</h1>
            <p class="mt-2 text-sm text-slate-500">Esta sección todavía no está disponible. La estamos construyendo.</p>
        </div>
    </div>
@endsection
