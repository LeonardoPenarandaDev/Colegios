<?php

namespace App\Providers;

use App\Models\ColegioDato;
use App\Models\MensajeDestinatario;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'auth.login', 'auth.forgot-password', 'auth.reset-password'], function ($view) {
            $view->with('colegioActual', ColegioDato::actual());
        });

        // Campana de notificaciones del header: mensajes sin leer del usuario.
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            if (! $user) {
                return;
            }
            $sinLeer = MensajeDestinatario::with('mensaje.remitente')
                ->where('user_id', $user->id)->whereNull('eliminado_at')->whereNull('leido_at');
            $view->with('mensajesNoLeidos', (clone $sinLeer)->count());
            $view->with('ultimosNoLeidos', $sinLeer->latest('id')->limit(5)->get());
        });
    }
}
