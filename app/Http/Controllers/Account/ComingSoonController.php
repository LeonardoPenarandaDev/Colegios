<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ComingSoonController extends Controller
{
    private const TITLES = [
        'buzon-mensajes' => 'Buzón de mensajes',
        'reportes' => 'Lista de reportes',
        'videotutoriales' => 'Lista de videotutoriales',
        'manual-usuario' => 'Manual del usuario',
        'capacitaciones' => 'Sesiones de capacitación',
        'contactenos' => 'Contáctenos',
        'terminos' => 'Términos y condiciones',
        'estado-cuenta' => 'Estado de cuenta',
    ];

    public function show(string $slug): View
    {
        abort_unless(array_key_exists($slug, self::TITLES), 404);

        return view('shared.coming-soon', [
            'title' => self::TITLES[$slug],
        ]);
    }
}
