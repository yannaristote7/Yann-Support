<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Le chemin par défaut après l’authentification.
     */
    public const HOME = '/redirect-by-role';

    /**
     * Définir le chemin des routes.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // Routes web
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Routes API (facultatif)
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        });
    }
}
