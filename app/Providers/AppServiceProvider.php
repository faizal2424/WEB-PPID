<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\SetLocale;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;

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
	if (env('APP_ENV') === 'production') {
        	URL::forceScheme('https');
   	 }
        // Pasang middleware SetLocale secara global untuk semua route web
        Route::middleware('web')->group(function () {
            // Tambahkan middleware SetLocale ke semua route 'web'
            Route::pushMiddlewareToGroup('web', SetLocale::class);
        });

         Route::middleware('api')
        ->prefix('api')
        ->group(base_path('routes/api.php'));
        Paginator::useBootstrapFive();
    }
}
