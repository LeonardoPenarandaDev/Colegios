@extends('layouts.imprimible-termica')

@section('title', 'Comprobante de pago #'.$pago->id)

@section('documento')
    <div class="text-center">
        @if ($colegio->logo_path)
            <img src="{{ asset('storage/'.$colegio->logo_path) }}" alt="Logo" class="mx-auto mb-1 h-10 w-10 object-cover">
        @endif
        <p class="font-bold uppercase">{{ $colegio->nombre }}</p>
        @if ($colegio->resolucion)
            <p>Resolución {{ $colegio->resolucion }}</p>
        @endif
        @if ($colegio->direccion)
            <p>{{ $colegio->direccion }}</p>
        @endif
        @if ($colegio->telefono || $colegio->correo)
            <p>{{ $colegio->telefono }} {{ $colegio->telefono && $colegio->correo ? '·' : '' }} {{ $colegio->correo }}</p>
        @endif
    </div>

    <p class="my-2 border-t border-dashed border-slate-400"></p>

    <p class="text-center font-bold">COMPROBANTE DE PAGO</p>
    <p class="text-center"># {{ str_pad($pago->id, 6, '0', STR_PAD_LEFT) }}</p>

    <p class="my-2 border-t border-dashed border-slate-400"></p>

    <p>Fecha de pago: {{ $pago->fecha_pago->format('d/m/Y') }}</p>
    <p>Estudiante: {{ $pago->recibo->estudiante->nombreCompleto() }}</p>
    <p>Documento: {{ strtoupper($pago->recibo->estudiante->tipo_documento) }} {{ $pago->recibo->estudiante->numero_documento }}</p>
    <p>Concepto: {{ $pago->recibo->conceptoCobro->nombre }}@if ($pago->recibo->periodo_referencia) ({{ $pago->recibo->periodo_referencia }})@endif</p>
    <p>Año lectivo: {{ $pago->recibo->anio_lectivo }}</p>

    <p class="my-2 border-t border-dashed border-slate-400"></p>

    <p class="flex justify-between"><span>Valor pagado:</span><span class="font-bold">${{ number_format($pago->monto, 2) }}</span></p>
    <p>Método de pago: {{ $pago->metodo_pago }}</p>
    <p>Pagado por: {{ $pago->pagado_por ?: $pago->recibo->estudiante->acudiente_nombre ?: '—' }}</p>

    @if ($pago->observacion)
        <p class="my-2 border-t border-dashed border-slate-400"></p>
        <p>Observación:</p>
        <p>{{ $pago->observacion }}</p>
    @endif

    <p class="my-2 border-t border-dashed border-slate-400"></p>

    <p>Recibido por: {{ $pago->registradoPor->name }}</p>
    <p>Impreso: {{ now()->format('d/m/Y H:i') }}</p>

    <p class="mt-3 text-center">¡Gracias por su pago!</p>
@endsection
