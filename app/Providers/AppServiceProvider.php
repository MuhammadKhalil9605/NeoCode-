<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Symfony\Component\HttpFoundation\Response;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('auth-login', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = 'Terlalu banyak percobaan masuk. Silakan tunggu sebentar sebelum mencoba lagi.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], Response::HTTP_TOO_MANY_REQUESTS, $headers);
                    }

                    return back()
                        ->withInput($request->except('password'))
                        ->withErrors(['username' => $message]);
                });
        });

        RateLimiter::for('auth-register', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = 'Terlalu banyak percobaan pendaftaran. Silakan tunggu sebentar sebelum mencoba lagi.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], Response::HTTP_TOO_MANY_REQUESTS, $headers);
                    }

                    return back()
                        ->withInput($request->except(['password', 'password_confirmation']))
                        ->withErrors(['username' => $message]);
                });
        });
    }
}
