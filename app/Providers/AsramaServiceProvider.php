<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Mendaftarkan route frontend MyAsrama (routes/asrama.php) tanpa menyentuh routes/web.php.
 */
class AsramaServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->booted(function () {
            Route::middleware('web')->group(base_path('routes/asrama.php'));
        });
    }
}
