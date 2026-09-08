<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Documento;
use App\Models\Estudiante;
use App\Models\SitioSugerido;
use App\Models\Videoconferencia;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecursoController extends Controller
{
    private function estudianteActual(Request $request): Estudiante
    {
        $estudiante = Estudiante::where('user_id', $request->user()->id)->first();

        abort_unless($estudiante, 404, 'No se encontró un estudiante vinculado a esta cuenta.');

        return $estudiante;
    }

    public function index(Request $request): View
    {
        $estudiante = $this->estudianteActual($request);
        $matricula = $estudiante->matriculaVigente();

        $documentos = collect();
        $videoconferencias = collect();
        $areaIds = collect();

        if ($matricula) {
            $asignacionIds = $matricula->grupo->asignaciones()->pluck('id');
            $areaIds = $matricula->grupo->asignaciones()->pluck('area_id');

            $documentos = Documento::with('asignacion.area')
                ->whereIn('categoria', ['Guías/talleres', 'Plan de aula'])
                ->whereIn('asignacion_id', $asignacionIds)
                ->latest()
                ->get();

            $videoconferencias = Videoconferencia::with('asignacion.area')
                ->whereIn('asignacion_id', $asignacionIds)
                ->orderByDesc('fecha_hora')
                ->get();
        }

        $sitiosSugeridos = SitioSugerido::where(function ($q) use ($areaIds) {
            $q->whereNull('area_id')->orWhereIn('area_id', $areaIds);
        })->orderBy('titulo')->get();

        return view('estudiante.recursos', [
            'matricula' => $matricula,
            'documentos' => $documentos,
            'videoconferencias' => $videoconferencias,
            'sitiosSugeridos' => $sitiosSugeridos,
        ]);
    }
}
