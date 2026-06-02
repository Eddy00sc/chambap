<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class PasswordController extends Controller
{
    /**
     * Solicitar reset de contraseña
     * POST /api/password/forgot
     */
    public function forgotPassword(Request $request)
    {
        $validated = $request->validate([ 'email' => 'required|email|exists:users', ]);

        // Generar token de reset
        $status = Password::sendResetLink( $validated );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'Password reset link sent to your email',
                'status' => $status,
            ]);
        }

        return response()->json([ 'message' => 'Unable to send password reset link', ], 422); }

    /**
     * Reset de contraseña
     * POST /api/password/reset
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Reset la contraseña
        $status = Password::reset(
            $validated,
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Password reset successfully',
            ]);
        }

        return response()->json([ 'message' => 'Invalid password reset token', ], 422);
    }

    /**
     * Validar contraseña
     * Ejemplo de validación de contraseña
     */
    public function validatePassword($plainPassword, $hashedPassword)
    {
        return Hash::check($plainPassword, $hashedPassword);
    }

    /**
     * Generar hash manualmente si es necesario
     */
    public function manualHash($password)
    {
        // Opción 1: Bcrypt (por defecto)
        $bcryptHash = Hash::make($password, [
            'rounds' => 12, // Aumentar rounds = más seguro pero lento
        ]);

        // Opción 2: Argon2id
        $argonHash = Hash::make($password, [
            'algorithm' => 'argon2id',
            'memory' => 1024,
            'time' => 2,
            'threads' => 2,
        ]);

        return [
            'bcrypt' => $bcryptHash,
            'argon2id' => $argonHash,
        ];
    }
}