<?php

namespace App\Http\Controllers\Acudiente;

use App\Http\Controllers\Controller;
use App\Models\Citacion;
use App\Models\Disciplina;
use App\Models\InasistenciaEstudiante;
use App\Models\Retardo;
use App\Models\SeguimientoAcademico;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComportamientoController extends Controller
{
    use ResuelveHijoSeleccionado;

    public function index(Request $request): View
    {
        $hijos = $this->hijosDelAcudiente($request);
        $hijo = $this->hijoSeleccionado($request);

        return view('acudiente.comportamiento', [
            'hijos' => $hijos,
            'hijoActual' => $hijo,
            'inasistencias' => InasistenciaEstudiante::where('estudiante_id', $hijo->id)->orderByDesc('fecha')->get(),
            'retardos' => Retardo::where('estudiante_id', $hijo->id)->orderByDesc('fecha')->get(),
            'disciplina' => Disciplina::where('estudiante_id', $hijo->id)->orderByDesc('fecha')->get(),
            'citaciones' => Citacion::where('estudiante_id', $hijo->id)->orderByDesc('fecha_citacion')->get(),
            'seguimientos' => SeguimientoAcademico::where('estudiante_id', $hijo->id)->orderByDesc('fecha')->get(),
        ]);
    }
}
