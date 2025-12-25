<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BypassTwoFactorInLocal
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // In local environment, if user is authenticated and trying to access 2FA challenge, redirect to dashboard
        if (app()->environment('local') && Auth::check() && $request->routeIs('two-factor.login')) {
            return redirect()->intended(config('fortify.home'));
        }

        return $next($request);
    }
}

