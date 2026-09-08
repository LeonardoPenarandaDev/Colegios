<?php

namespace App\Http\Controllers\Administrativo;

use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use App\Models\Estudiante;
use App\Models\Matricula;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GraduadoController extends Controller
{
    private function graduados()
    {
        return Matricula::with(['estudiante', 'grupo.curso.grado'])
            ->where('estado', 'Graduado')
            ->get()
            ->sortBy(fn ($m) => $m->estudiante->apellidos);
    }

    public function diploma(Request $request): View
    {
        $estudianteId = $request->query('estudiante');
        $matricula = $estudianteId
            ? $this->graduados()->firstWhere('estudiante_id', (int) $estudianteId)
            : null;

        if ($matricula) {
            return view('administrativo.graduados.diploma', [
                'colegio' => ColegioDato::actual(),
                'matricula' => $matricula,
            ]);
        }

        return view('administrativo.graduados.index', [
            'modo' => 'diploma',
            'titulo' => 'Diploma',
            'graduados' => $this->graduados(),
        ]);
    }

    public function acta(Request $request): View
    {
        $anio = $request->query('anio', now()->year);
        $graduados = $this->graduados()->filter(fn ($m) => $m->anio_lectivo == $anio)->values();

        return view('administrativo.graduados.acta', [
            'colegio' => ColegioDato::actual(),
            'anio' => $anio,
            'graduados' => $graduados,
        ]);
    }

    public function invitacion(Request $request): View
    {
        $anio = $request->query('anio', now()->year);
        $graduados = $this->graduados()->filter(fn ($m) => $m->anio_lectivo == $anio)->values();
        $fecha = $request->query('fecha');
        $lugar = $request->query('lugar');

        if ($fecha && $lugar) {
            return view('administrativo.graduados.invitacion', [
                'colegio' => ColegioDato::actual(),
                'anio' => $anio,
                'graduados' => $graduados,
                'lugar' => $lugar,
                'fecha' => $fecha,
                'hora' => $request->query('hora', ''),
            ]);
        }

        return view('administrativo.graduados.invitacion-form', [
            'anio' => $anio,
            'graduados' => $graduados,
        ]);
    }
}
