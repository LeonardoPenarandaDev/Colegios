<?php

namespace App\Http\Controllers;

use App\Models\BannerInformativo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BannerInformativoController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $validated = $request->validate([
            'mensaje' => ['nullable', 'string', 'max:255'],
            'enlace' => ['nullable', 'string', 'max:255'],
            'imagen' => ['nullable', 'image', 'max:4096'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $banner = BannerInformativo::actual();
        $validated['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            if ($banner->imagen_path) {
                Storage::disk('public')->delete($banner->imagen_path);
            }
            $validated['imagen_path'] = $request->file('imagen')->store('banners', 'public');
        }
        unset($validated['imagen']);

        $banner->update($validated);

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Banner actualizado correctamente.');
    }

    public function destroyImagen(Request $request): RedirectResponse
    {
        abort_unless($request->user()->puedeEditarDashboard(), 403);

        $banner = BannerInformativo::actual();

        if ($banner->imagen_path) {
            Storage::disk('public')->delete($banner->imagen_path);
            $banner->update(['imagen_path' => null, 'activo' => false]);
        }

        return redirect()->route('dashboard', ['editar' => 1])->with('status', 'Imagen del banner eliminada.');
    }
}
