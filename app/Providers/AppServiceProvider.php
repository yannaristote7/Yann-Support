<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Forcer le strict mode de Eloquent (meilleure sécurité SQL)
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Utiliser Bootstrap 5 pour la pagination
        Paginator::useBootstrapFive();

        // Utiliser la locale FR pour les dates (Carbon)
        App::setLocale('fr');
        Carbon::setLocale('fr');

        // Ajouter des variables globales accessibles dans toutes les vues Blade
        View::share('appName', config('app.name', 'YamsDrive'));

        // Rediriger automatiquement en HTTPS en production
        if (App::environment('production')) {
            URL::forceScheme('https');
        }
    }
}
