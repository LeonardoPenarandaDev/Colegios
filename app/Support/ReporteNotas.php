<?php

namespace App\Support;

use App\Models\Calificacion;
use App\Models\Grupo;
use Illuminate\Support\Collection;

class ReporteNotas
{
    /**
     * @param  array<int>  $periodoIds
     * @return array{0: Collection, 1: Collection}
     */
    public static function construir(Grupo $grupo, int $anioLectivo, array $periodoIds, bool $promedioPorArea = false): array
    {
        $matriculas = $grupo->matriculas()
            ->with('estudiante')
            ->where('anio_lectivo', $anioLectivo)
            ->where('estado', 'Activo')
            ->get()
            ->sortBy(fn ($m) => $m->estudiante->apellidos);

        $asignaciones = $grupo->asignaciones()->with('area')->get();
        $areas = $asignaciones->pluck('area')->unique('id')->sortBy('nombre')->values();

        $calificaciones = Calificacion::whereIn('matricula_id', $matriculas->pluck('id'))
            ->whereIn('periodo_id', $periodoIds)
            ->get();

        $filas = $matriculas->map(function ($matricula) use ($asignaciones, $areas, $calificaciones, $promedioPorArea) {
            $notasPorArea = $areas->mapWithKeys(function ($area) use ($asignaciones, $matricula, $calificaciones, $promedioPorArea) {
                $asignacion = $asignaciones->firstWhere('area_id', $area->id);
                if (! $asignacion) {
                    return [$area->id => null];
                }

                $notas = $calificaciones
                    ->where('matricula_id', $matricula->id)
                    ->where('asignacion_id', $asignacion->id)
                    ->pluck('valor');

                if ($notas->isEmpty()) {
                    return [$area->id => null];
                }

                return [$area->id => $promedioPorArea ? round($notas->avg(), 1) : $notas->first()];
            });

            $notasValidas = $notasPorArea->filter(fn ($v) => $v !== null);

            return [
                'estudiante' => $matricula->estudiante,
                'notas' => $notasPorArea,
                'promedio' => $notasValidas->isNotEmpty() ? round($notasValidas->avg(), 1) : null,
            ];
        })->values();

        return [$filas, $areas];
    }
}
