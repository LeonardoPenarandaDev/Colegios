<?php

namespace App\Http\Controllers\Administrativo;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Calificacion;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use App\Models\Grupo;
use App\Models\Periodo;
use App\Support\ReporteNotas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificadoEstudioController extends Controller
{
    public const MODOS = [
        'por-estudiante' => 'Certificado de estudios',
        'de-validacion' => 'Certificado de estudios para validación',
    ];

    public function porEstudiante(Request $request, string $modo): View
    {
        abort_unless(array_key_exists($modo, self::MODOS), 404);
        abort_if(in_array($request->user()->role, [UserRole::Estudiante, UserRole::Acudiente], true), 403, 'Este documento se tramita directamente en Secretaría.');

        $estudianteId = $request->query('estudiante');

        $estudiante = $estudianteId
            ? Estudiante::with(['matriculas' => fn ($q) => $q->orderBy('anio_lectivo')->with('grupo.curso.grado')])->find($estudianteId)
            : null;

        if ($estudiante) {
            $filasPorAnio = $estudiante->matriculas->map(function ($matricula) {
                $asignaciones = $matricula->grupo->asignaciones()->with('area')->get();
                $areas = $asignaciones->pluck('area')->unique('id')->sortBy('nombre')->values();

                $calificaciones = Calificacion::where('matricula_id', $matricula->id)->get();

                $promediosPorArea = $areas->mapWithKeys(function ($area) use ($asignaciones, $calificaciones) {
                    $asignacion = $asignaciones->firstWhere('area_id', $area->id);
                    $notas = $asignacion ? $calificaciones->where('asignacion_id', $asignacion->id)->pluck('valor') : collect();

                    return [$area->nombre => $notas->isNotEmpty() ? round($notas->avg(), 1) : null];
                });

                return [
                    'anio' => $matricula->anio_lectivo,
                    'grado' => $matricula->grupo->curso->grado->nombre,
                    'grupo' => $matricula->grupo->nombre,
                    'estado' => $matricula->estado,
                    'promedios' => $promediosPorArea,
                ];
            });

            return view('administrativo.certificado.documento', [
                'colegio' => ColegioDato::actual(),
                'estudiante' => $estudiante,
                'filasPorAnio' => $filasPorAnio,
                'titulo' => self::MODOS[$modo],
                'esValidacion' => $modo === 'de-validacion',
            ]);
        }

        return view('administrativo.certificado.index', [
            'modo' => $modo,
            'tituloLabel' => self::MODOS[$modo],
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }

    public function porGrupo(Request $request): View
    {
        $grupoId = $request->query('grupo');
        $grupo = $grupoId ? Grupo::with(['curso.grado', 'curso.sede', 'curso.jornada'])->find($grupoId) : null;

        $filas = collect();
        $areas = collect();

        if ($grupo) {
            $periodos = Periodo::where('anio_lectivo', now()->year)->pluck('id');
            [$filas, $areas] = ReporteNotas::construir($grupo, now()->year, $periodos->all(), promedioPorArea: true);
        }

        return view('administrativo.certificado.por-grupo', [
            'colegio' => ColegioDato::actual(),
            'grupos' => Grupo::with(['curso.grado'])->orderBy('nombre')->get(),
            'grupoSeleccionado' => $grupo,
            'filas' => $filas,
            'areas' => $areas,
        ]);
    }
}
