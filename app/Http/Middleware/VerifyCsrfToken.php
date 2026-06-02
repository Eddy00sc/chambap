<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * Rutas excluidas de verificación CSRF (APIscon token Bearer)
     */
    protected $except = [
        'api/*', // Las APIs con Bearer token no necesitan CSRF
    ];

    /**
     * Solo verificar CSRF para formularios tradicionales
     * Las APIs usan tokens Bearer (Sanctum)
     */
    public function handle($request, \Closure $next)
    {
        // Para requests de API con Bearer token, saltar verificación CSRF
        if ($request->expectsJson() && $request->bearerToken()) {
            return $next($request);
        }

        return parent::handle($request, $next);
    }
}