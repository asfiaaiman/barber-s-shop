<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class HandleAppearance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $appearance = 'system';

        // Parse cookie from raw header to avoid any decryption issues
        // Since 'appearance' is in encryptCookies except list, it should be plain text
        $cookieHeader = $request->headers->get('Cookie', '');
        if ($cookieHeader) {
            $cookies = [];
            foreach (explode('; ', $cookieHeader) as $cookie) {
                $parts = explode('=', $cookie, 2);
                if (count($parts) === 2) {
                    $name = trim($parts[0]);
                    $value = trim($parts[1]);
                    // URL decode the value in case it's encoded
                    $value = urldecode($value);
                    $cookies[$name] = $value;
                }
            }

            if (isset($cookies['appearance']) && in_array($cookies['appearance'], ['light', 'dark', 'system'])) {
                $appearance = $cookies['appearance'];
            }
        }

        View::share('appearance', $appearance);

        return $next($request);
    }
}

