<?php

namespace App\Support;

use App\Models\BoletinObservacion;
use App\Models\Calificacion;
use App\Models\ColegioDato;
use App\Models\Desempeno;
use App\Models\Disciplina;
use App\Models\Grupo;
use App\Models\InasistenciaEstudiante;
use App\Models\Periodo;
use App\Models\PlanEstudio;
use App\Models\Retardo;
use Illuminate\Support\Collection;

/**
 * Arma los datos del boletín de un período para los estudiantes activos de un grupo.
 *
 * Muestra las notas de todos los períodos del año hasta el elegido; los siguientes quedan vacíos.
 * El acumulado es el promedio simple de los períodos con nota, y en el último período del año
 * se presenta como definitiva. Puesto y promedios se calculan contra todo el grupo.
 */
class GeneradorBoletin
{
    public readonly int $anio;

    public readonly float $notaMinima;

    public readonly EscalaValoracion $escala;

    /** Todos los períodos del año lectivo, en orden. */
    public readonly Collection $periodos;

    /** Períodos del año hasta el elegido (inclusive). */
    private Collection $periodosHasta;

    public readonly bool $esUltimoPeriodo;

    private Collection $matriculas;

    private Collection $asignaciones;

    public function __construct(public readonly Grupo $grupo, public readonly Periodo $periodo)
    {
        $grupo->loadMissing(['curso.grado', 'curso.sede', 'curso.jornada', 'director']);

        $this->anio = $periodo->anio_lectivo;
        $this->notaMinima = (float) ColegioDato::actual()->nota_minima_aprobacion;
        $this->escala = new EscalaValoracion($this->notaMinima);

        $this->periodos = Periodo::where('anio_lectivo', $this->anio)->orderBy('orden')->get();
        $this->periodosHasta = $this->periodos->filter(fn ($p) => $p->orden <= $periodo->orden)->values();
        $this->esUltimoPeriodo = $this->periodos->last()?->id === $periodo->id;

        $this->matriculas = $grupo->matriculas()
            ->with('estudiante')
            ->where('anio_lectivo', $this->anio)
            ->where('estado', 'Activo')
            ->get()
            ->sortBy(fn ($m) => mb_strtoupper($m->estudiante->apellidos.' '.$m->estudiante->nombres))
            ->values();

        $this->asignaciones = $grupo->asignaciones()
            ->with(['area', 'docente'])
            ->get()
            ->sortBy(fn ($a) => $a->area->nombre)
            ->values();
    }

    public function matriculas(): Collection
    {
        return $this->matriculas;
    }

    /**
     * Notas del período que faltan por registrar, por área.
     *
     * @return Collection<int, array{area: string, docente: string, faltan: int}>
     */
    public function notasFaltantes(): Collection
    {
        $total = $this->matriculas->count();

        $registradas = Calificacion::whereIn('matricula_id', $this->matriculas->pluck('id'))
            ->where('periodo_id', $this->periodo->id)
            ->selectRaw('asignacion_id, count(*) as total')
            ->groupBy('asignacion_id')
            ->pluck('total', 'asignacion_id');

        return $this->asignaciones
            ->map(fn ($a) => [
                'area' => $a->area->nombre,
                'docente' => $a->docente->name,
                'faltan' => $total - (int) ($registradas[$a->id] ?? 0),
            ])
            ->filter(fn ($f) => $f['faltan'] > 0)
            ->values();
    }

    /**
     * Áreas del grupo sin desempeños en el catálogo para este grado y período: su boletín sale sin logros.
     *
     * @return Collection<int, string>
     */
    public function areasSinDesempenos(): Collection
    {
        $conDesempenos = Desempeno::where('grado_id', $this->grupo->curso->grado_id)
            ->where('periodo_id', $this->periodo->id)
            ->distinct()
            ->pluck('area_id');

        return $this->asignaciones
            ->reject(fn ($a) => $conDesempenos->contains($a->area_id))
            ->map(fn ($a) => $a->area->nombre)
            ->unique()
            ->values();
    }

    /**
     * @param  int|null  $estudianteId  limita el resultado a un estudiante (el puesto se sigue calculando contra el grupo)
     * @return Collection<int, array<string, mixed>>
     */
    public function boletines(?int $estudianteId = null): Collection
    {
        $matriculaIds = $this->matriculas->pluck('id');
        $estudianteIds = $this->matriculas->pluck('estudiante_id');
        $periodoIds = $this->periodosHasta->pluck('id');

        $calificaciones = Calificacion::whereIn('matricula_id', $matriculaIds)
            ->whereIn('periodo_id', $periodoIds)
            ->get()
            ->groupBy(fn ($c) => "{$c->matricula_id}-{$c->asignacion_id}")
            ->map(fn ($grupo) => $grupo->keyBy('periodo_id'));

        $observaciones = BoletinObservacion::whereIn('matricula_id', $matriculaIds)
            ->whereIn('periodo_id', $periodoIds)
            ->get()
            ->groupBy('matricula_id')
            ->map(fn ($grupo) => $grupo->keyBy('periodo_id'));

        $intensidades = PlanEstudio::where('grado_id', $this->grupo->curso->grado_id)->pluck('intensidad_horaria', 'area_id');

        $desempenos = Desempeno::where('grado_id', $this->grupo->curso->grado_id)
            ->where('periodo_id', $this->periodo->id)
            ->whereIn('area_id', $this->asignaciones->pluck('area_id'))
            ->orderBy('id')
            ->get()
            ->groupBy(fn ($d) => "{$d->area_id}-{$d->nivel}");

        [$inasistencias, $retardos, $disciplinas] = $this->registrosDelPeriodo($estudianteIds);

        // Promedio de cada estudiante en cada período, para puesto y promedio del grupo.
        $promedios = $this->matriculas->mapWithKeys(fn ($m) => [
            $m->id => $this->periodosHasta->mapWithKeys(function ($p) use ($m, $calificaciones) {
                $notas = $this->asignaciones
                    ->map(fn ($a) => $calificaciones->get("{$m->id}-{$a->id}")?->get($p->id)?->valor)
                    ->filter(fn ($v) => $v !== null)
                    ->map(fn ($v) => (float) $v);

                return [$p->id => $notas->isNotEmpty() ? round($notas->avg(), 2) : null];
            }),
        ]);

        $estadisticas = $this->periodosHasta->mapWithKeys(function ($p) use ($promedios) {
            $delPeriodo = $promedios->map(fn ($porPeriodo) => $porPeriodo[$p->id])->filter(fn ($v) => $v !== null);

            return [$p->id => [
                'promedio_grupo' => $delPeriodo->isNotEmpty() ? round($delPeriodo->avg(), 2) : null,
                'promedios' => $delPeriodo,
            ]];
        });

        return $this->matriculas
            ->when($estudianteId, fn ($c) => $c->where('estudiante_id', $estudianteId))
            ->map(function ($matricula) use ($calificaciones, $observaciones, $intensidades, $desempenos, $inasistencias, $retardos, $disciplinas, $promedios, $estadisticas) {
                $areas = $this->asignaciones->map(function ($asignacion) use ($matricula, $calificaciones, $intensidades, $desempenos) {
                    $porPeriodo = $calificaciones->get("{$matricula->id}-{$asignacion->id}", collect());

                    return $this->filaArea(
                        nombre: $asignacion->area->nombre,
                        detalle: 'Docente: '.$asignacion->docente->name,
                        intensidad: $intensidades[$asignacion->area_id] ?? null,
                        notas: $porPeriodo->map(fn ($c) => (float) $c->valor),
                        desempenos: fn (?string $nivel) => $nivel ? $desempenos->get("{$asignacion->area_id}-{$nivel}", collect())->pluck('descripcion') : collect(),
                        observacion: $porPeriodo->get($this->periodo->id)?->observacion,
                    );
                });

                $obsMatricula = $observaciones->get($matricula->id, collect());
                $obsActual = $obsMatricula->get($this->periodo->id);
                $anotaciones = $disciplinas->get($matricula->estudiante_id, collect());

                $comportamiento = $this->filaArea(
                    nombre: 'Comportamiento',
                    detalle: 'Convivencia escolar',
                    intensidad: null,
                    notas: $obsMatricula->map(fn ($o) => $o->nota_comportamiento !== null ? (float) $o->nota_comportamiento : null)->filter(fn ($v) => $v !== null),
                    desempenos: fn () => $this->resumenAnotaciones($anotaciones),
                    observacion: null,
                );

                $faltas = $inasistencias->get($matricula->estudiante_id, collect());

                $estadisticasEstudiante = $this->periodos->map(function ($p) use ($matricula, $promedios, $estadisticas) {
                    $propio = $promedios[$matricula->id][$p->id] ?? null;
                    $delPeriodo = $estadisticas[$p->id] ?? null;

                    return [
                        'periodo' => $p,
                        'promedio' => $propio,
                        'promedio_grupo' => $delPeriodo['promedio_grupo'] ?? null,
                        'puesto' => $propio !== null ? $delPeriodo['promedios']->filter(fn ($v) => $v > $propio)->count() + 1 : null,
                        'total' => $delPeriodo ? $delPeriodo['promedios']->count() : null,
                    ];
                });

                $campo = $this->esUltimoPeriodo ? 'acumulado' : 'actual';

                return [
                    'matricula' => $matricula,
                    'estudiante' => $matricula->estudiante,
                    'areas' => $areas,
                    'comportamiento' => $comportamiento,
                    'areas_en_bajo' => $areas->filter(fn ($a) => $a[$campo] !== null && $a[$campo] < $this->notaMinima)->values(),
                    'asistencia' => $this->periodoTieneFechas() ? [
                        'fallas' => $faltas->count(),
                        'justificadas' => $faltas->where('justificada', true)->count(),
                        'sin_justificar' => $faltas->where('justificada', false)->count(),
                        'retardos' => $retardos->get($matricula->estudiante_id, collect())->count(),
                    ] : null,
                    'estadisticas' => $estadisticasEstudiante,
                    'observacion' => $obsActual?->observacion,
                ];
            })
            ->values();
    }

    /**
     * Solo el conteo por tipo de falta: el detalle de cada anotación queda en el observador.
     */
    private function resumenAnotaciones(Collection $anotaciones): Collection
    {
        if ($anotaciones->isEmpty()) {
            return collect();
        }

        $porTipo = collect(Disciplina::TIPOS_FALTA)
            ->map(fn ($tipo) => [$tipo, $anotaciones->where('tipo_falta', $tipo)->count()])
            ->filter(fn ($par) => $par[1] > 0)
            ->map(fn ($par) => $par[1].' '.mb_strtolower($par[0]).($par[1] > 1 ? 's' : ''));

        return collect(['Anotaciones en el observador durante el período: '.$porTipo->implode(', ').'.']);
    }

    public function periodoTieneFechas(): bool
    {
        return $this->periodo->fecha_inicio && $this->periodo->fecha_fin;
    }

    /**
     * @param  Collection<int, float>  $notas  periodo_id => nota
     * @param  callable(?string): Collection  $desempenos
     */
    private function filaArea(string $nombre, string $detalle, ?int $intensidad, Collection $notas, callable $desempenos, ?string $observacion): array
    {
        $actual = $notas->get($this->periodo->id);
        $acumulado = $notas->isNotEmpty() ? round($notas->avg(), 1) : null;
        $nivel = $this->escala->nivel($actual);

        return [
            'nombre' => $nombre,
            'detalle' => $detalle,
            'intensidad' => $intensidad,
            'notas' => $this->periodos->mapWithKeys(fn ($p) => [$p->id => $notas->get($p->id)]),
            'actual' => $actual,
            'acumulado' => $acumulado,
            'nivel' => $nivel,
            'nivel_acumulado' => $this->escala->nivel($acumulado),
            'desempenos' => $desempenos($nivel),
            'observacion' => $observacion,
        ];
    }

    /**
     * Inasistencias, retardos y anotaciones disciplinarias dentro de las fechas del período, por estudiante.
     *
     * @return array{0: Collection, 1: Collection, 2: Collection}
     */
    private function registrosDelPeriodo(Collection $estudianteIds): array
    {
        if (! $this->periodoTieneFechas()) {
            return [collect(), collect(), collect()];
        }

        $rango = [$this->periodo->fecha_inicio, $this->periodo->fecha_fin];

        return [
            InasistenciaEstudiante::whereIn('estudiante_id', $estudianteIds)->whereBetween('fecha', $rango)->get()->groupBy('estudiante_id'),
            Retardo::whereIn('estudiante_id', $estudianteIds)->whereBetween('fecha', $rango)->get()->groupBy('estudiante_id'),
            Disciplina::whereIn('estudiante_id', $estudianteIds)->whereBetween('fecha', $rango)->orderBy('fecha')->get()->groupBy('estudiante_id'),
        ];
    }
}
