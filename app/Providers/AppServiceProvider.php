<?php

namespace App\Providers;

use App\Models\ColegioDato;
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
    }
}
