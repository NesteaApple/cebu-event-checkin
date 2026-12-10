<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        RateLimiter::for('ticket-lookup', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });

        RateLimiter::for('staff-checkin', function (Request $request) {
            $key = $request->user('staff')?->id ?: $request->ip();

            return Limit::perMinute(120)->by((string) $key);
        });

        RateLimiter::for('registration', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });
    }
}
