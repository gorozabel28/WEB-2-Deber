<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Este es el path al que se redirige después de iniciar sesión.
     */
    public const HOME = '/home';

    /**
     * Define tus rutas de aplicación.
     */
    public function boot(): void
    {
        $this->routes(function () {
            // 🔹 Rutas de la API
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            // 🔹 Rutas Web
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
