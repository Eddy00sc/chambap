<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecureCookies
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        foreach ($response->headers->getCookies() as $cookie) {
            $cookie->withSecure(true);           // Obliga el uso exclusivo de HTTPS
            $cookie->withHttpOnly(true);         // Bloquea el acceso desde scripts maliciosos (XSS)
            $cookie->withSameSite('strict');     // Restringe el envío cross-site
        }

        return $response;
    }
}