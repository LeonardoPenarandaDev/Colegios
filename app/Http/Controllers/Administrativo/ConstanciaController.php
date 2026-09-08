<?php

namespace App\Http\Controllers\Administrativo;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConstanciaController extends Controller
{
    public const TIPOS = [
        'estudio' => [
            'label' => 'Constancia de estudio',
            'texto' => 'certifica que :estudiante, identificado(a) con :documento, se encuentra actualmente matriculado(a) en esta institución educativa, cursando :grado en el grupo :grupo durante el año lectivo :anio.',
        ],
        'desempeno' => [
            'label' => 'Constancia de desempeño',
            'texto' => 'certifica que :estudiante, identificado(a) con :documento, cursó :grado en el grupo :grupo durante el año lectivo :anio, con un desempeño académico satisfactorio de acuerdo con el Sistema Institucional de Evaluación de Estudiantes.',
        ],
        'servicio-social' => [
            'label' => 'Constancia de servicio social',
            'texto' => 'certifica que :estudiante, identificado(a) con :documento, cursó y aprobó las horas de servicio social estudiantil obligatorio correspondientes a :grado, grupo :grupo, año lectivo :anio.',
        ],
        'laboral' => [
            'label' => 'Constancia laboral',
            'texto' => 'certifica que :estudiante, identificado(a) con :documento, se encuentra vinculado(a) a esta institución educativa como estudiante regular de :grado, grupo :grupo, durante el año lectivo :anio, para los fines que el interesado estime convenientes.',
        ],
    ];

    public function index(Request $request, string $tipo): View
    {
        abort_unless(array_key_exists($tipo, self::TIPOS), 404);
        abort_if(in_array($request->user()->role, [UserRole::Estudiante, UserRole::Acudiente], true), 403, 'Este documento se tramita directamente en Secretaría.');

        $estudianteId = $request->query('estudiante');

        $estudiante = $estudianteId ? Estudiante::with(['matriculas' => fn ($q) => $q->where('anio_lectivo', now()->year)->with('grupo.curso.grado')])->find($estudianteId) : null;

        if ($estudiante) {
            return view('administrativo.constancia.documento', [
                'colegio' => ColegioDato::actual(),
                'estudiante' => $estudiante,
                'matricula' => $estudiante->matriculas->first(),
                'tipo' => self::TIPOS[$tipo],
            ]);
        }

        return view('administrativo.constancia.index', [
            'tipoSlug' => $tipo,
            'tipoLabel' => self::TIPOS[$tipo]['label'],
            'estudiantes' => Estudiante::orderBy('apellidos')->get(),
        ]);
    }
}
