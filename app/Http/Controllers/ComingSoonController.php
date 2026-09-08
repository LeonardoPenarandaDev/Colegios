<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ComingSoonController extends Controller
{
    public function show(Request $request): View
    {
        return view('shared.coming-soon', [
            'title' => $request->string('titulo', 'Próximamente')->toString(),
        ]);
    }
}
