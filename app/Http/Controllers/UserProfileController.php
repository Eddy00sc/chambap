<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class UserProfileController extends Controller
{
    /**
     * Crear o actualizar perfil con datos cifrados
     * POST /api/profile
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'nullable|string',
            'ssn' => 'nullable|string|size:11', // XXX-XX-XXXX
            'address' => 'nullable|string',
            'credit_card' => 'nullable|string|size:19', // XXXX-XXXX-XXXX-XXXX
            'bank_account' => 'nullable|string',
        ]);

        $profile = UserProfile::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile,
        ]);
    }

    /**
     * Obtener perfil (datos automáticamente descifrados)
     * GET /api/profile
     */
    public function show(Request $request)
    {
        $profile = UserProfile::where('user_id', $request->user()->id)
            ->first();

        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found',
            ], 404);
        }

        // Los datos se descifran automáticamente por los casts
        return response()->json($profile);
    }

    /**
     * Ejemplo: Cifrar/Descifrar manualmente
     */
    public function manualEncryption(Request $request)
    {
        $sensitiveData = 'datos-muy-secretos-123';

        // Cifrar
        $encrypted = Crypt::encryptString($sensitiveData);

        // Descifrar
        $decrypted = Crypt::decryptString($encrypted);

        return response()->json([
            'original' => $sensitiveData,
            'encrypted' => $encrypted,
            'decrypted' => $decrypted,
        ]);
    }

    /**
     * Cifrar JSON
     */
    public function encryptJson(Request $request)
    {
        $data = [
            'user_id' => 123,
            'action' => 'transfer_money',
            'amount' => 5000,
        ];

        $encrypted = Crypt::encryptString(json_encode($data));
        $decrypted = json_decode(Crypt::decryptString($encrypted), true);

        return response()->json([
            'encrypted' => $encrypted,
            'decrypted' => $decrypted,
        ]);
    }
}