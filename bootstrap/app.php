<?php

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->booting(function (): void {
        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinutes(10, 20)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    $message = 'Too many registration attempts. Please wait a few minutes and try again.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], 429, $headers);
                    }

                    return redirect()
                        ->back(fallback: route('register'))
                        ->withInput($request->except(['password', 'password_confirmation']))
                        ->with('error', $message);
                });
        });

        RateLimiter::for('contact', function (Request $request) {
            $key = $request->user()
                ? 'user:'.$request->user()->id
                : 'ip:'.$request->ip();

            return Limit::perMinutes(10, 5)
                ->by($key)
                ->response(function (Request $request, array $headers) {
                    $message = 'Too many messages sent. Please wait a few minutes before trying again.';

                    if ($request->expectsJson()) {
                        return response()->json(['message' => $message], 429, $headers);
                    }

                    $fallback = $request->routeIs('student.contact.submit')
                        ? route('student.contact')
                        : route('contact');

                    return redirect()
                        ->back(fallback: $fallback)
                        ->withInput($request->except(['password', 'password_confirmation']))
                        ->with('error', $message);
                });
        });

        RateLimiter::for('forgot-password', function (Request $request) {
            $username = Str::transliterate(Str::lower(trim((string) $request->input('email_username', ''))));

            $response = function (Request $request, array $headers) {
                $message = 'Too many password reset attempts. Please wait a few minutes and try again.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 429, $headers);
                }

                return redirect()
                    ->back(fallback: route('password.request'))
                    ->withInput($request->only('email_username'))
                    ->with('error', $message);
            };

            return [
                Limit::perMinutes(10, 3)
                    ->by('username:'.$username)
                    ->response($response),
                Limit::perMinutes(10, 20)
                    ->by('ip:'.$request->ip())
                    ->response($response),
            ];
        });
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(
            at: [
                // Render internal reverse proxy / VPC / loopback addresses
                'PRIVATE_SUBNETS',
                // Cloudflare IPv4 ranges (https://www.cloudflare.com/ips-v4)
                '103.21.244.0/22',
                '103.22.200.0/22',
                '103.31.4.0/22',
                '104.16.0.0/13',
                '104.24.0.0/14',
                '108.162.192.0/18',
                '131.0.72.0/22',
                '141.101.64.0/18',
                '162.158.0.0/15',
                '172.64.0.0/13',
                '173.245.48.0/20',
                '188.114.96.0/20',
                '190.93.240.0/20',
                '197.234.240.0/22',
                '198.41.128.0/17',
                // Cloudflare IPv6 ranges (https://www.cloudflare.com/ips-v6)
                '2400:cb00::/32',
                '2405:8100::/32',
                '2405:b500::/32',
                '2606:4700::/32',
                '2803:f800::/32',
                '2a06:98c0::/29',
                '2c0f:f248::/32',
            ],
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO,
        );

        $middleware->web(append: [
            \App\Http\Middleware\EnsureUserStatusIsApproved::class,
            \App\Http\Middleware\NoCacheHeaders::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle 419 TokenMismatchException (session expired / CSRF token mismatch)
        $exceptions->render(function (Illuminate\Session\TokenMismatchException $e, Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your session has expired. Please refresh the page and try again.',
                    'error' => 'token_mismatch'
                ], 419);
            }

            // If user is authenticated, redirect back to previous page
            if (auth()->check()) {
                return back()
                    ->withInput()
                    ->with('error', 'Your session has expired. Please try again.');
            }

            // If user is guest (on login page), redirect to login with message
            return redirect()
                ->route('login')
                ->with('error', 'Your session has expired. Please login again.');
        });
    })->create();
