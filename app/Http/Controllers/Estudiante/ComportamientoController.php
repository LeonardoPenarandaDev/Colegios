<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Citacion;
use App\Models\Disciplina;
use App\Models\Estudiante;
use App\Models\InasistenciaEstudiante;
use App\Models\Retardo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComportamientoController extends Controller
{
    public function index(Request $request): View
    {
        $estudiante = Estudiante::where('user_id', $request->user()->id)->first();
        abort_unless($estudiante, 404, 'No se encontró un estudiante vinculado a esta cuenta.');

        return view('estudiante.comportamiento', [
            'inasistencias' => InasistenciaEstudiante::where('estudiante_id', $estudiante->id)->orderByDesc('fecha')->get(),
            'retardos' => Retardo::where('estudiante_id', $estudiante->id)->orderByDesc('fecha')->get(),
            'disciplina' => Disciplina::where('estudiante_id', $estudiante->id)->orderByDesc('fecha')->get(),
            'citaciones' => Citacion::where('estudiante_id', $estudiante->id)->orderByDesc('fecha_citacion')->get(),
        ]);
    }
}
