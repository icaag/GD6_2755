<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit; // BARU
use Illuminate\Http\Request; // BARU
use Illuminate\Support\Facades\RateLimiter; // BARU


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
        RateLimiter::for('login', function (Request $request) { // BARU
        return Limit::perMinute(5)->by($request->input('email').'|'.$request->ip()); // BARU
        }); // BARU
    }

}
