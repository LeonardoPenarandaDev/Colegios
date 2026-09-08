<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Comprobante') — {{ $colegio->nombre }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            @page { size: 80mm auto; margin: 0; }
            .no-imprimir { display: none !important; }
            body { background: white !important; }
            .recibo { box-shadow: none !important; margin: 0 !important; width: 76mm !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="no-imprimir mx-auto flex max-w-xs items-center justify-between px-4 py-4">
        <a href="{{ url()->previous() }}" class="text-sm font-medium text-indigo-600 hover:underline">← Volver</a>
        <button type="button" onclick="window.print()" class="rounded-lg bg-gradient-to-r from-fuchsia-500 to-indigo-500 px-3 py-2 text-xs font-semibold text-white hover:from-fuchsia-400 hover:to-indigo-400">
            Imprimir
        </button>
    </div>

    <div class="recibo mx-auto mb-10 w-[76mm] bg-white p-3 font-mono text-[11px] leading-tight text-slate-800 shadow-sm">
        @yield('documento')
    </div>
</body>
</html>
