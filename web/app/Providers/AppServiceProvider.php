<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('admin-login', function (Request $request): array {
            $email = $request->input('email');
            $key = hash('sha256', (is_string($email) ? mb_strtolower(trim($email)) : '').'|'.$request->ip());

            return [
                Limit::perMinute(5)->by('admin-account:'.$key)->response(fn (Request $request, array $headers) => response()->view('admin.auth.throttled', [], 429, $headers)),
                Limit::perMinute(30)->by('admin-ip:'.$request->ip())->response(fn (Request $request, array $headers) => response()->view('admin.auth.throttled', [], 429, $headers)),
            ];
        });

        RateLimiter::for('recommendations', function (Request $request): Limit {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('reviews', function (Request $request): Limit {
            return Limit::perMinute(5)->by($request->ip());
        });
    }
}
