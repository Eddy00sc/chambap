<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Inyección de Headers de Seguridad Críticos para API
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // 1. Prevención de Clickjacking (Inútil directo en API, pero vital si se renderizan excepciones en navegador)
        $response->header('X-Frame-Options', 'DENY');

        // 2. Evitar MIME Sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // 3. Content Security Policy (CSP) Restrictivo para entornos headless
        $csp = implode('; ', [
            "default-src 'none'",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "form-action 'none'",
        ]);
        $response->header('Content-Security-Policy', $csp);

        // 4. HTTPS Enforcement (HSTS)
        if (!config('app.debug')) {
            $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // 5. Referrer Policy
        $response->header('Referrer-Policy', 'no-referrer');

        // 6. Configuración Adaptada de CORS (Aceptando tus headers de firma)
        if (config('app.env') === 'local') {
            $response->header('Access-Control-Allow-Origin', '*'); // Permitir pruebas libres en entorno local
            $response->header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS, PATCH');
            $response->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, X-Signature, X-Timestamp, X-Nonce');
        }

        // 7. Auditoría y Control de Caché de Datos Sensibles
        $response->header('X-Request-ID', Str::uuid()->toString());
        $response->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', '0');

        return $response;
    }
}