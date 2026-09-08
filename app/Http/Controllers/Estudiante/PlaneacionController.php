<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use App\Models\Compromiso;
use App\Models\Estudiante;
use App\Models\EventoAcademico;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaneacionController extends Controller
{
    public function index(Request $request): View
    {
        $estudiante = Estudiante::where('user_id', $request->user()->id)->first();
        abort_unless($estudiante, 404, 'No se encontró un estudiante vinculado a esta cuenta.');

        $matricula = $estudiante->matriculaVigente();

        return view('estudiante.planeacion', [
            'calendario' => EventoAcademico::where('categoria', 'Calendario académico')->orderBy('fecha_inicio')->get(),
            'cronograma' => EventoAcademico::where('categoria', 'Cronograma de actividades')->orderBy('fecha_inicio')->get(),
            'compromisos' => $matricula
                ? Compromiso::where('grupo_id', $matricula->grupo_id)->orderBy('fecha')->get()
                : collect(),
        ]);
    }
}
