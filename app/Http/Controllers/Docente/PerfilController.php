<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user()->load(['hojaVida.sede', 'hojaVida.area', 'hojaVida.jornada', 'seguimientos' => fn ($q) => $q->orderByDesc('fecha')->with('registradoPor')]);

        return view('docente.perfil', [
            'hojaVida' => $usuario->hojaVida,
            'seguimientos' => $usuario->seguimientos,
        ]);
    }
}
