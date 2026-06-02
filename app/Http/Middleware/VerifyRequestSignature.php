<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class VerifyRequestSignature
{
    /**
     * Verificación de Integridad y Firma Criptográfica HMAC-SHA256
     */
    public function handle(Request $request, Closure $next): Response
    {
        $signature = $request->header('X-Signature');
        $timestamp = $request->header('X-Timestamp');
        $nonce = $request->header('X-Nonce');

        if (!$signature || !$timestamp || !$nonce) {
            return response()->json([
                'error' => 'Unauthorized Access',
                'message' => 'Missing security signature headers.',
            ], 401);
        }

        // Validación de expiración temporal (Ventana de 5 minutos)
        $currentTime = time();
        $requestTime = (int)$timestamp;
        $maxAge = 300; 

        if (abs($currentTime - $requestTime) > $maxAge) {
            return response()->json([
                'error' => 'Request expired',
                'message' => 'The security timestamp has expired.',
            ], 401);
        }

        // Mitigación estricta de Replay Attacks usando el Nonce
        if (Cache::has("signature_nonce_{$nonce}")) {
            Log::warning("Posible Replay Attack detectado desde IP: {$request->ip()} usando Nonce: {$nonce}");
            return response()->json([
                'error' => 'Replay attack detected',
                'message' => 'This request has already been processed.',
            ], 401);
        }

        // Reconstrucción exacta del payload criptográfico
        $payload = $request->getContent(); 
        $method = $request->getMethod(); 
        $path = $request->getPathInfo(); 
        
        $secret = config('app.signature_secret');
        if (!$secret) {
            Log::critical('Error de infraestructura: APP_SIGNATURE_SECRET no configurado en el archivo .env');
            return response()->json(['error' => 'Internal server configuration error.'], 500);
        }

        // Construcción simétrica: METHOD|PATH|TIMESTAMP|NONCE|PAYLOAD
        $dataToSign = "{$method}|{$path}|{$timestamp}|{$nonce}|{$payload}";
        $expectedSignature = hash_hmac('sha256', $dataToSign, $secret);

        // Comparación segura en tiempo constante contra Timing Attacks
        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning("Fallo de firma criptográfica en ruta: {$method} {$path} desde IP: {$request->ip()}");
            return response()->json([
                'error' => 'Invalid signature',
                'message' => 'Signature verification failed.',
            ], 401);
        }

        // Registrar uso de nonce con valor booleano optimizado
        Cache::put("signature_nonce_{$nonce}", true, 600);

        return $next($request);
    }
}