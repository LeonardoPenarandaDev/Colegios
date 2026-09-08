<div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="GET" action="{{ url()->current() }}" class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="grupo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Grupo</label>
            <select id="grupo" name="grupo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <option value="" disabled {{ ! $grupoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                @foreach ($grupos as $grupo)
                    <option value="{{ $grupo->id }}" @selected($grupoSeleccionado?->id === $grupo->id)>{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="periodo" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500">Período</label>
            <select id="periodo" name="periodo" onchange="this.form.submit()" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <option value="" disabled {{ ! $periodoSeleccionado ? 'selected' : '' }}>-Seleccionar-</option>
                @foreach ($periodos as $periodo)
                    <option value="{{ $periodo->id }}" @selected($periodoSeleccionado?->id === $periodo->id)>{{ $periodo->nombre }} ({{ $periodo->anio_lectivo }})</option>
                @endforeach
            </select>
        </div>
    </form>
</div>
