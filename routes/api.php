<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\PasswordController;
use Illuminate\Http\Request;

// 🔓 RUTAS PÚBLICAS (Autenticación básica)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// 🔗 Endpoints de Autenticación OAuth2 / SSO / OpenID
Route::get('/auth/{driver}/redirect', [AuthController::class, 'redirectToProvider']);
Route::get('/auth/{driver}/callback', [AuthController::class, 'handleProviderCallback']);

// 🔐 RUTAS PROTEGIDAS POR SANCTUM (Requieren Header: Authorization Bearer {token})
Route::middleware('auth:sanctum')->group(function () {
    
    Route::post('/logout', [AuthController::class, 'logout']);
    
    // Tus recursos de negocio protegidos
    Route::apiResource('users', UserController::class);
    Route::apiResource('addresses', AddressController::class);
    Route::apiResource('services', ServiceController::class);
    Route::apiResource('service-types', ServiceTypeController::class);
    Route::apiResource('payments', PaymentController::class);
    
    // Ruta adicional para el manejo del perfil simétrico cifrado
    Route::get('/profile', [UserProfileController::class, 'show']);
    Route::post('/profile', [UserProfileController::class, 'store']);
});

// Manejo global de rutas inexistentes 
Route::fallback(function (Request $request) {
    if ($request->acceptsHtml()) {
        return response('<script>console.log("%c¡DETENTE!", "color: red; font-size: 40px; font-weight: bold;");console.log("%cEsta es una característica del navegador para desarrolladores. Si alguien te dijo que copiaras y pegaras algo aquí, es un ataque de Self-XSS para robar tu cuenta.", "font-size: 16px;");</script><h1>API Secure Fallback</h1>', 404);
    }
    
    return response()->json(['message' => 'Endpoint not found'], 404);
});