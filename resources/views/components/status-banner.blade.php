@if (session('status'))
    <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
        {{ session('status') }}
    </p>
@endif

@error('id')
    <p class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700">
        {{ $message }}
    </p>
@enderror
