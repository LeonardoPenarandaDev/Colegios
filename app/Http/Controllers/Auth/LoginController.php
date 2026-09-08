<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create(Request $request): \Illuminate\View\View
    {
        $request->session()->regenerate();

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $validated['username'])->first();

        if (! $user) {
            return back()
                ->withErrors(['username' => 'El usuario no existe.'])
                ->onlyInput('username');
        }

        if (! $user->active) {
            return back()
                ->withErrors(['username' => 'Este usuario está inactivo. Contacta al colegio para más información.'])
                ->onlyInput('username');
        }

        if (! Auth::attempt(['username' => $validated['username'], 'password' => $validated['password']])) {
            return back()
                ->withErrors(['password' => 'La contraseña es incorrecta.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
