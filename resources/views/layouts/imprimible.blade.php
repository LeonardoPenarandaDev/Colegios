<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Documento') — {{ $colegio->nombre }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-imprimir { display: none !important; }
            body { background: white !important; }
            .hoja { box-shadow: none !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="no-imprimir mx-auto flex max-w-3xl items-center justify-between px-4 py-4">
        <a href="{{ url()->previous() }}" class="text-sm font-medium text-indigo-600 hover:underline">← Volver</a>
        <button type="button" onclick="window.print()" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
            Imprimir / Guardar como PDF
        </button>
    </div>

    <div class="hoja mx-auto mb-10 max-w-3xl bg-white p-10 shadow-sm">
        <div class="mb-8 flex items-center gap-4 border-b border-slate-200 pb-6">
            @if ($colegio->logo_path)
                <img src="{{ asset('storage/'.$colegio->logo_path) }}" alt="Logo" class="h-16 w-16 rounded-lg object-cover">
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-indigo-100 text-xs font-semibold text-indigo-700">Logo</div>
            @endif
            <div>
                <p class="text-lg font-bold text-slate-800">{{ $colegio->nombre }}</p>
                @if ($colegio->resolucion)
                    <p class="text-xs text-slate-500">Resolución {{ $colegio->resolucion }}</p>
                @endif
                @if ($colegio->direccion || $colegio->telefono)
                    <p class="text-xs text-slate-500">{{ $colegio->direccion }} @if($colegio->direccion && $colegio->telefono) · @endif {{ $colegio->telefono }}</p>
                @endif
            </div>
        </div>

        @yield('documento')

        <div class="mt-12 pt-6 text-center text-xs text-slate-400">
            Documento generado el {{ now()->format('d/m/Y') }} por {{ $colegio->nombre }}.
        </div>
    </div>
</body>
</html>
