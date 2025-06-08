<?php

namespace App\Providers;

use Illuminate\Support\Pluralizer;
use Illuminate\Support\ServiceProvider;
use Route;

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
        Pluralizer::useLanguage('spanish');
        // Cambiar verbos de rutas
        Route::resourceVerbs([
            'create' => 'crear',
            'edit' => 'editar',
            'update' => 'actualizar',
            'destroy' => 'eliminar',
        ]);
    }
}
