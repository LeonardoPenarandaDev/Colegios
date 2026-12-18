<?php

namespace App\Http\Controllers;

use App\Models\AccesoRapido;
use App\Models\Aviso;
use App\Models\BannerInformativo;
use App\Models\MensajeDestinatario;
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
            'mensajesRecientes' => MensajeDestinatario::with('mensaje.remitente')
                ->where('user_id', $request->user()->id)->whereNull('eliminado_at')
                ->latest('id')->limit(4)->get(),
            'modoEdicion' => $request->boolean('editar') && $request->user()->puedeEditarDashboard(),
        ]);
    }
}
