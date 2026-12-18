<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Boletines {{ $periodo->nombre }} {{ $periodo->anio_lectivo }}</title>
<style>
    @page { margin: 34pt 36pt 40pt 36pt; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 8pt; color: #1f2333; }
    .navy { color: #18113b; }
    .muted { color: #5d6478; }
    table { border-collapse: collapse; width: 100%; }

    #pie { position: fixed; bottom: -26pt; left: 0; right: 0; height: 14pt; border-top: 0.6pt solid #c9cfdc; padding-top: 3pt; font-size: 6.5pt; color: #5d6478; }
    #pie .num:after { content: "Página " counter(page); }

    .boletin { page-break-after: always; }
    .boletin.ultimo { page-break-after: auto; }

    .encabezado td { vertical-align: middle; }
    .encabezado { border-bottom: 2.2pt solid #18113b; margin-bottom: 7pt; }
    .encabezado .inst { text-align: center; }
    .encabezado h1 { margin: 0; font-size: 12.5pt; color: #18113b; text-transform: uppercase; }
    .encabezado p { margin: 1pt 0; font-size: 6.8pt; color: #5d6478; }
    .encabezado .doc { text-align: right; width: 110pt; }
    .encabezado .doc .t { font-size: 8.6pt; font-weight: bold; color: #18113b; text-transform: uppercase; }
    .encabezado .doc .p { display: inline-block; margin-top: 3pt; background: #18113b; color: #fff; font-weight: bold; font-size: 7.4pt; padding: 2pt 7pt; }

    .datos { border: 0.6pt solid #c9cfdc; margin-bottom: 8pt; }
    .datos td { border: 0.6pt solid #c9cfdc; padding: 3pt 6pt; width: 25%; }
    .datos .l { display: block; font-size: 5.8pt; text-transform: uppercase; color: #5d6478; }
    .datos .v { font-weight: bold; font-size: 8pt; }

    .notas th { background: #18113b; color: #fff; font-size: 6.6pt; text-transform: uppercase; padding: 3pt 2pt; border: 0.6pt solid #18113b; }
    .notas th.actual { background: #3f8fbf; }
    .notas td { border: 0.6pt solid #c9cfdc; padding: 2.5pt 3pt; text-align: center; font-size: 8pt; }
    .notas tr.area td { background: #e8f6fd; }
    .notas td.nom { text-align: left; font-weight: bold; color: #18113b; }
    .notas td.nom span { display: block; font-weight: normal; color: #5d6478; font-size: 6.3pt; }
    .notas td.actual { font-weight: bold; font-size: 8.8pt; background: #cfeefb; }
    .notas td.vacio { color: #b4b9c6; }
    .notas td.det { text-align: left; padding: 3pt 7pt 4pt 9pt; background: #fff; }
    .notas tbody { page-break-inside: avoid; }
    .det ul { margin: 0; padding-left: 11pt; }
    .det li { margin: 0.5pt 0; font-size: 7.6pt; }
    .det .obs { margin-top: 2pt; font-size: 7.2pt; color: #5d6478; font-style: italic; }
    .det .obs b { font-style: normal; color: #1f2333; }

    .nivel { padding: 1pt 5pt; font-size: 6.4pt; font-weight: bold; text-transform: uppercase; }
    .n-superior { background: #d8f3e3; color: #13643a; }
    .n-alto { background: #dcebfd; color: #1c4f94; }
    .n-basico { background: #fdf1d3; color: #8a5a00; }
    .n-bajo { background: #fbdada; color: #a11c1c; }
    .rojo { color: #b3161a; }

    .bloque { margin-top: 7pt; border: 0.6pt solid #c9cfdc; page-break-inside: avoid; }
    .bloque h3 { margin: 0; padding: 3pt 7pt; font-size: 6.8pt; text-transform: uppercase; background: #18113b; color: #fff; }
    .bloque .c { padding: 5pt 7pt; font-size: 7.8pt; }
    .mini th, .mini td { border: 0.6pt solid #c9cfdc; padding: 2.5pt 3pt; text-align: center; font-size: 7.6pt; }
    .mini th { background: #e8f6fd; color: #18113b; font-size: 6.4pt; text-transform: uppercase; }
    .mini td.l { text-align: left; font-weight: bold; }
    .mini .actual { background: #cfeefb; font-weight: bold; }
    .escala td { text-align: center; padding: 3pt; font-size: 7pt; border: 2pt solid #fff; }
    .alerta { margin-top: 7pt; border-left: 3pt solid #b3161a; background: #fdeeee; padding: 5pt 8pt; font-size: 7.6pt; page-break-inside: avoid; }
    .alerta b { color: #b3161a; }
    .ok { margin-top: 7pt; border-left: 3pt solid #13643a; background: #e6f6ec; padding: 5pt 8pt; font-size: 7.6pt; }

    .firmas { margin-top: 34pt; page-break-inside: avoid; }
    .firmas td { width: 50%; text-align: center; padding: 0 26pt; }
    .firmas .linea { border-top: 0.8pt solid #1f2333; padding-top: 3pt; font-size: 7.8pt; }
    .firmas .cargo { font-size: 6.6pt; color: #5d6478; }
</style>
</head>
<body>
<div id="pie">
    <table><tr>
        <td>{{ $colegio->nombre }}{{ $colegio->sitio_web ? ' · '.preg_replace('#^https?://#', '', $colegio->sitio_web) : '' }}</td>
        <td style="text-align:center">Generado el {{ $generadoEl->format('d/m/Y h:i a') }}</td>
        <td style="text-align:right" class="num"></td>
    </tr></table>
</div>

@php
    $periodos = $generador->periodos;
    $nivelClase = fn (?string $n) => $n ? 'n-'.str_replace('á', 'a', mb_strtolower($n)) : '';
    $fmt = fn ($v, $dec = 1) => $v !== null ? number_format($v, $dec) : '—';
    $titulo = $generador->esUltimoPeriodo ? 'Definitiva' : 'Acum.';
    $grupo = $generador->grupo;
@endphp

@foreach ($boletines as $b)
<div class="boletin {{ $loop->last ? 'ultimo' : '' }}">
    <table class="encabezado"><tr>
        <td style="width:56pt">
            @if ($logo)<img src="{{ $logo }}" style="width:50pt">@endif
        </td>
        <td class="inst">
            <h1>{{ $colegio->nombre }}</h1>
            @if ($colegio->resolucion)<p>Resolución de aprobación N.º {{ $colegio->resolucion }}</p>@endif
            <p>{{ collect([$colegio->direccion, $colegio->telefono ? 'Tel. '.$colegio->telefono : null, $colegio->correo])->filter()->implode(' · ') }}</p>
        </td>
        <td class="doc">
            <div class="t">Boletín de calificaciones</div>
            <div class="p">{{ mb_strtoupper($periodo->nombre) }} · {{ $periodo->anio_lectivo }}</div>
        </td>
    </tr></table>

    <table class="datos">
        <tr>
            <td colspan="2"><span class="l">Estudiante</span><span class="v">{{ mb_strtoupper($b['estudiante']->apellidos.' '.$b['estudiante']->nombres) }}</span></td>
            <td><span class="l">Documento</span><span class="v">{{ $b['estudiante']->tipo_documento }} {{ $b['estudiante']->numero_documento }}</span></td>
            <td><span class="l">Grado / Grupo</span><span class="v">{{ $grupo->curso->grado->nombre }} · {{ $grupo->nombre }}</span></td>
        </tr>
        <tr>
            <td><span class="l">Sede</span><span class="v">{{ $grupo->curso->sede?->nombre ?? '—' }}</span></td>
            <td><span class="l">Jornada</span><span class="v">{{ $grupo->curso->jornada?->nombre ?? '—' }}</span></td>
            <td colspan="2"><span class="l">Director(a) de grupo</span><span class="v">{{ $grupo->director?->name ?? '—' }}</span></td>
        </tr>
    </table>

    <table class="notas">
        <thead>
            <tr>
                <th rowspan="2" style="width:31%">Área</th>
                <th rowspan="2" style="width:5%">I.H.</th>
                <th colspan="{{ max($periodos->count(), 1) }}">Calificaciones por período</th>
                <th rowspan="2" style="width:8%">{{ $titulo }}</th>
                <th rowspan="2" style="width:12%">Desempeño<br>del período</th>
                @if ($generador->esUltimoPeriodo)
                    <th rowspan="2" style="width:12%">Desempeño<br>final</th>
                @endif
            </tr>
            <tr>
                @foreach ($periodos as $p)
                    <th class="{{ $p->id === $periodo->id ? 'actual' : '' }}">P{{ $p->orden }}</th>
                @endforeach
            </tr>
        </thead>
        @foreach ($b['areas']->concat([$b['comportamiento']]) as $area)
            @php
                $niveles = $generador->esUltimoPeriodo ? [$area['nivel'], $area['nivel_acumulado']] : [$area['nivel']];
            @endphp
            <tbody>
                <tr class="area">
                    <td class="nom">{{ $area['nombre'] }}<span>{{ $area['detalle'] }}</span></td>
                    <td>{{ $area['intensidad'] ?? '' }}</td>
                    @foreach ($periodos as $p)
                        @php $v = $area['notas'][$p->id]; @endphp
                        <td class="{{ $p->id === $periodo->id ? 'actual' : '' }} {{ $v === null ? 'vacio' : '' }} {{ $v !== null && $v < $generador->notaMinima ? 'rojo' : '' }}">{{ $fmt($v) }}</td>
                    @endforeach
                    <td class="{{ $area['acumulado'] !== null && $area['acumulado'] < $generador->notaMinima ? 'rojo' : '' }}"><b>{{ $fmt($area['acumulado']) }}</b></td>
                    @foreach ($niveles as $nivel)
                        <td>@if ($nivel)<span class="nivel {{ $nivelClase($nivel) }}">{{ $nivel }}</span>@else <span class="muted">—</span> @endif</td>
                    @endforeach
                </tr>
                @if ($area['desempenos']->isNotEmpty() || $area['observacion'])
                    <tr>
                        <td class="det" colspan="{{ $periodos->count() + 3 + count($niveles) }}">
                            @if ($area['desempenos']->isNotEmpty())
                                <ul>@foreach ($area['desempenos'] as $d)<li>{{ $d }}</li>@endforeach</ul>
                            @endif
                            @if ($area['observacion'])
                                <div class="obs"><b>Obs. docente:</b> {{ $area['observacion'] }}</div>
                            @endif
                        </td>
                    </tr>
                @endif
            </tbody>
        @endforeach
    </table>

    @if ($b['areas_en_bajo']->isNotEmpty())
        <div class="alerta">
            <b>{{ $generador->esUltimoPeriodo ? 'Áreas con definitiva en desempeño bajo:' : 'Áreas con desempeño bajo en este período:' }}</b>
            {{ $b['areas_en_bajo']->map(fn ($a) => $a['nombre'].' ('.$fmt($generador->esUltimoPeriodo ? $a['acumulado'] : $a['actual']).')')->implode(', ') }}.
            {{ $generador->esUltimoPeriodo ? 'Debe presentar las actividades de recuperación que defina la institución.' : 'Debe presentar el plan de mejoramiento entregado por el docente.' }}
            Nota mínima de aprobación: <b style="color:inherit">{{ number_format($generador->notaMinima, 1) }}</b>.
        </div>
    @elseif ($generador->esUltimoPeriodo)
        <div class="ok"><b>Resultado del año:</b> aprobó todas las áreas con nota igual o superior a {{ number_format($generador->notaMinima, 1) }}.</div>
    @endif

    <table style="margin-top:0"><tr>
        <td style="width:50%; padding-right:4pt; vertical-align:top">
            <div class="bloque">
                <h3>Asistencia del período</h3>
                <div class="c">
                    @if ($b['asistencia'])
                        <table class="mini">
                            <tr><th>Fallas</th><th>Justificadas</th><th>Sin justificar</th><th>Retardos</th></tr>
                            <tr><td>{{ $b['asistencia']['fallas'] }}</td><td>{{ $b['asistencia']['justificadas'] }}</td><td>{{ $b['asistencia']['sin_justificar'] }}</td><td>{{ $b['asistencia']['retardos'] }}</td></tr>
                        </table>
                    @else
                        <span class="muted">El período no tiene fechas de inicio y fin configuradas.</span>
                    @endif
                </div>
            </div>
        </td>
        <td style="width:50%; padding-left:4pt; vertical-align:top">
            <div class="bloque">
                <h3>Escala de valoración</h3>
                <div class="c" style="padding:3pt">
                    <table class="escala"><tr>
                        @foreach ($generador->escala->rangos() as $nivel => $rango)
                            <td class="{{ $nivelClase($nivel) }}"><b>{{ $nivel }}</b><br>{{ $rango }}</td>
                        @endforeach
                    </tr></table>
                </div>
            </div>
        </td>
    </tr></table>

    <div class="bloque">
        <h3>Estadísticas de rendimiento académico</h3>
        <div class="c">
            <table class="mini">
                <tr>
                    <th style="width:30%"></th>
                    @foreach ($b['estadisticas'] as $e)
                        <th class="{{ $e['periodo']->id === $periodo->id ? 'actual' : '' }}">{{ $e['periodo']->nombre }}</th>
                    @endforeach
                </tr>
                <tr>
                    <td class="l">Promedio del estudiante</td>
                    @foreach ($b['estadisticas'] as $e)<td class="{{ $e['periodo']->id === $periodo->id ? 'actual' : '' }}">{{ $fmt($e['promedio'], 2) }}</td>@endforeach
                </tr>
                <tr>
                    <td class="l">Promedio del grupo</td>
                    @foreach ($b['estadisticas'] as $e)<td class="{{ $e['periodo']->id === $periodo->id ? 'actual' : '' }}">{{ $fmt($e['promedio_grupo'], 2) }}</td>@endforeach
                </tr>
                <tr>
                    <td class="l">Puesto en el grupo</td>
                    @foreach ($b['estadisticas'] as $e)<td class="{{ $e['periodo']->id === $periodo->id ? 'actual' : '' }}">{{ $e['puesto'] ? $e['puesto'].' / '.$e['total'] : '—' }}</td>@endforeach
                </tr>
            </table>
        </div>
    </div>

    @if ($b['observacion'])
        <div class="bloque">
            <h3>Observación del director(a) de grupo</h3>
            <div class="c">{!! nl2br(e($b['observacion'])) !!}</div>
        </div>
    @endif

    <table class="firmas"><tr>
        <td><div class="linea">{!! $grupo->director ? e($grupo->director->name) : '&nbsp;' !!}</div><div class="cargo">Director(a) de grupo</div></td>
        <td><div class="linea">&nbsp;</div><div class="cargo">Rector(a)</div></td>
    </tr></table>
</div>
@endforeach
</body>
</html>
