<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PhotoController extends Controller
{
    public function edit(): View
    {
        return view('account.photo');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'max:4096'],
        ]);

        if (! $request->file('photo')->isValid()) {
            return back()->withErrors(['photo' => 'El archivo subido no es válido.']);
        }

        $user = $request->user();

        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
        }

        $path = $request->file('photo')->store('avatars', 'public');

        $user->forceFill(['photo_path' => $path])->save();

        return back()->with('status', 'Tu foto de perfil se actualizó correctamente.');
    }
}
