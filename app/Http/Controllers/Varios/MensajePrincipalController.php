<?php

namespace App\Http\Controllers\Varios;

use App\Http\Controllers\Controller;
use App\Models\MensajePrincipal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MensajePrincipalController extends Controller
{
    public function edit(): View
    {
        return view('varios.mensaje-principal', [
            'mensaje' => MensajePrincipal::actual(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['nullable', 'string', 'max:255'],
            'mensaje' => ['nullable', 'string'],
        ]);

        MensajePrincipal::actual()->update($validated);

        return back()->with('status', 'Mensaje actualizado correctamente.');
    }
}
