<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Asignacion;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HorarioController extends Controller
{
    public function index(Request $request): View
    {
        $asignaciones = Asignacion::with(['grupo.curso.grado', 'area', 'horarios'])
            ->where('docente_id', $request->user()->id)
            ->get();

        $horarios = $asignaciones
            ->flatMap(fn ($asignacion) => $asignacion->horarios->map(fn ($h) => [
                'dia' => $h->dia_semana,
                'hora_inicio' => $h->hora_inicio,
                'hora_fin' => $h->hora_fin,
                'area' => $asignacion->area->nombre,
                'grupo' => $asignacion->grupo->nombre.' ('.$asignacion->grupo->curso->grado->nombre.')',
            ]))
            ->sortBy('hora_inicio')
            ->groupBy('dia');

        return view('docente.horario', [
            'asignaciones' => $asignaciones,
            'horarios' => $horarios,
            'dias' => \App\Models\Horario::DIAS,
        ]);
    }
}
