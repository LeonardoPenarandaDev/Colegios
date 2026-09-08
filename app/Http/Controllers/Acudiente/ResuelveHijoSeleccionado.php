<?php

namespace App\Http\Controllers\Acudiente;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

trait ResuelveHijoSeleccionado
{
    protected function hijosDelAcudiente(Request $request): Collection
    {
        return $request->user()->estudiantesACargo()->get();
    }

    protected function hijoSeleccionado(Request $request): Estudiante
    {
        $hijos = $this->hijosDelAcudiente($request);

        abort_if($hijos->isEmpty(), 404, 'No tienes estudiantes vinculados a tu cuenta.');

        $hijoId = $request->input('hijo');
        $hijo = $hijoId ? $hijos->firstWhere('id', (int) $hijoId) : $hijos->first();

        abort_unless($hijo, 403);

        return $hijo;
    }
}
