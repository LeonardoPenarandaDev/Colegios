@if ($hijos->count() > 1)
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-3">
            <label class="text-xs font-medium uppercase tracking-wide text-slate-500">Viendo a</label>
            <select name="hijo" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                @foreach ($hijos as $h)
                    <option value="{{ $h->id }}" @selected($hijoActual->id === $h->id)>{{ $h->nombreCompleto() }}</option>
                @endforeach
            </select>
        </form>
    </div>
@endif
