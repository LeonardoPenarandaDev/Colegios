<?php

namespace App\Http\Controllers;

use App\Models\AccesoRapido;
use App\Models\Aviso;
use App\Models\BannerInformativo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard', [
            'avisos' => Aviso::where('activo', true)->orderBy('orden')->get(),
            'accesosRapidos' => AccesoRapido::where('activo', true)->orderBy('orden')->get(),
            'banner' => BannerInformativo::actual(),
            'modoEdicion' => $request->boolean('editar') && $request->user()->puedeEditarDashboard(),
        ]);
    }
}
