<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log; // tambahkan ini

class SetLocale
{
    public function handle($request, Closure $next)
    {
        $locale = Session::get('locale', config('app.locale'));

        App::setLocale($locale);

        // Tambahkan log ini
       // Log::info('Bahasa saat ini: ' . $locale);

        return $next($request);
    }
}
