<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // GLOBAL MIDDLEWARE
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);

        // WEB middleware (ya lo tenías)
        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        // API middleware group
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->api(append: [
            // 'throttle:api',
            // \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // ALIASES (ANTES routeMiddleware)
        $middleware->alias([
            // 'auth' => \App\Http\Middleware\Authenticate::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'security.headers' => \App\Http\Middleware\SecurityHeadersMiddleware::class,
            'verify.signature' => \App\Http\Middleware\VerifyRequestSignature::class,
            'secure.cookies'   => \App\Http\Middleware\SecureCookies::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 1. Forzar JSON si la petición va dirigida a la API
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthenticated',
                    'message' => 'No tienes un token válido o tu sesión ha expirado.'
                ], 401);
            }
        });

        // 2. Controlar también los errores 404 de rutas no encontradas en JSON
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'error' => 'Not Found',
                    'message' => 'El recurso o endpoint solicitado no existe.'
                ], 404);
            }
        });
    })
    ->create();
