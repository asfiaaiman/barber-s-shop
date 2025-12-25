<?php

use App\Http\Middleware\BypassTwoFactorInLocal;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Add HandleAppearance before cookie encryption to parse raw cookie
        $middleware->web(prepend: [
            HandleAppearance::class,
        ]);

        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            BypassTwoFactorInLocal::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Contracts\Encryption\DecryptException $e, \Illuminate\Http\Request $request) {
            // Check if this is a recovery code decryption error (from two-factor auth)
            $isRecoveryCodeError = str_contains($e->getMessage(), 'recovery')
                || str_contains($request->url(), 'two-factor')
                || $request->has('recovery_code');

            if ($isRecoveryCodeError) {
                // This is a two-factor recovery code issue - return validation error
                Log::warning('Recovery code decryption failed', [
                    'exception' => $e->getMessage(),
                    'url' => $request->url(),
                ]);

                if ($request->header('X-Inertia')) {
                    return back()->withErrors(['recovery_code' => 'Invalid recovery code.']);
                }

                return back()->withErrors(['recovery_code' => 'Invalid recovery code.']);
            }

            // Otherwise, it's a cookie decryption error
            Log::warning('Cookie decryption failed', [
                'exception' => $e->getMessage(),
                'url' => $request->url(),
            ]);

            // Clear the appearance cookie if it exists (it might be corrupted)
            $cookieForget = cookie()->forget('appearance');

            // For Inertia requests, redirect to login page
            if ($request->header('X-Inertia')) {
                $response = \Inertia\Inertia::location(route('login'));
                // Inertia::location returns a Symfony Response, add cookie using setCookie
                if ($request->hasCookie('appearance')) {
                    $response->headers->setCookie($cookieForget);
                }
                return $response;
            }

            // For AJAX requests, return JSON
            if ($request->expectsJson()) {
                $response = response()->json(['message' => 'Session expired. Please refresh the page.'], 419);
                return $request->hasCookie('appearance')
                    ? $response->withCookie($cookieForget)
                    : $response;
            }

            // For regular requests, redirect back
            $response = redirect()->back()->withErrors(['session' => 'Your session has expired. Please try again.']);
            return $request->hasCookie('appearance')
                ? $response->withCookie($cookieForget)
                : $response;
        });
    })->create();
