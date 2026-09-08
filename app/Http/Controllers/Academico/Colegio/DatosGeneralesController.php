<?php

namespace App\Http\Controllers\Academico\Colegio;

use App\Http\Controllers\Controller;
use App\Models\ColegioDato;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DatosGeneralesController extends Controller
{
    public function edit(): View
    {
        return view('academico.colegio.datos-generales', [
            'datos' => ColegioDato::actual(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'resolucion' => ['nullable', 'string', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:50'],
            'correo' => ['nullable', 'email', 'max:255'],
            'sitio_web' => ['nullable', 'url', 'max:255'],
            'anio_lectivo_actual' => ['required', 'integer', 'min:2000', 'max:2100'],
            'nota_minima_aprobacion' => ['required', 'numeric', 'min:0', 'max:5'],
            'logo' => ['nullable', 'image', 'max:2048'],
        ]);

        $datos = ColegioDato::actual();

        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            if ($datos->logo_path) {
                Storage::disk('public')->delete($datos->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('colegio', 'public');
        }

        unset($validated['logo']);

        $datos->update($validated);

        return back()->with('status', 'Los datos generales se actualizaron correctamente.');
    }
}
