<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

use App\Http\Controllers\UserController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\PaymentController;

// Añadir middleware y autenticaciones mas adelante...

// Rutas generales desde cada controlador
Route::apiResource('users', UserController::class);
Route::apiResource('addresses', AddressController::class);
Route::apiResource('services', ServiceController::class);
Route::apiResource('service-types', ServiceTypeController::class);
Route::apiResource('payments', PaymentController::class);