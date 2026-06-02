<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Socialite;
use PragmaRX\Google2FA\Google2FA;

class AuthController extends Controller
{
    /**
     * Registro de Usuarios
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:80',
            'lastname' => 'required|string|max:80',
            'email' => 'required|string|email|max:80|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'birthdate' => 'nullable|date',
            'phone_number' => 'nullable|string|max:15',
        ]);

        // ✅ Se pasa la contraseña limpia, el Modelo 'User' se encarga de hashearla automáticamente
        $user = User::create([
            'name' => $validated['name'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'birthdate' => $validated['birthdate'] ?? null,
            'phone_number' => $validated['phone_number'] ?? null,
            'user_type_id' => 3, // Default: básico según tu tabla de tipos
            'is_active' => true
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    /**
     * Inicio de Sesión
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
        return response()->json([
            'message' => 'Las credenciales proporcionadas son incorrectas.'
        ], 421);
    }

        // if (!$user->is_active) {
        //     return response()->json(['message' => 'This account is suspended.'], 403);
        // }

        // Limpiar tokens viejos e iniciar nueva sesión limpia
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    /**
     * Simulación y Generación de Claves MFA (Requerimiento Multi-factor)
     */
    public function generateMfaSecret(Request $request)
    {
        $user = $request->user();
        $google2fa = new Google2FA();

        // Generar llave secreta TOTP de nivel militar
        $secretKey = $google2fa->generateSecretKey();

        $user->update([
            'two_factor_secret' => encrypt($secretKey), // Almacenamiento cifrado de la llave MFA
        ]);

        return response()->json([
            'message' => 'MFA Secret generated successfully.',
            'mfa_secret' => $secretKey,
            'instruction' => 'Introduce este secreto en tu app autenticadora o genera códigos TOTP para validar.',
        ]);
    }

    /**
     * Intercambio de Códigos de Acceso Externo (Simulación OAuth2 / SSO)
     */
    public function oauthTokenExchange(Request $request)
    {
        $request->validate([
            'grant_type' => 'required|in:authorization_code',
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
            'code' => 'required|string',
        ]);

        // Simulación criptográfica de validación contra un proveedor de identidad externo (Identity Provider / SSO)
        if ($request->code === 'oauth_secure_code_simulation') {
            // Obtenemos el usuario de pruebas o administrador de tu sistema
            $user = User::where('user_type_id', 1)->first();

            $token = $user->createToken('oauth_sso_token', ['identity:read', 'services:write'])->plainTextToken;

            return response()->json([
                'token_type' => 'Bearer',
                'access_token' => $token,
                'expires_in' => 3600,
                'scope' => 'identity:read services:write',
                'id_token' => hash('sha256', $user->email) // Simulación OpenID claim
            ]);
        }

        return response()->json(['error' => 'invalid_grant', 'message' => 'El código de autorización expiró o es inválido.'], 400);
    }

    /**
     * 👥 OAUTH2: Redirección al proveedor externo (Google / GitHub)
     * GET /api/auth/{driver}/redirect
     */
    public function redirectToProvider($driver)
    {
        if (!in_array($driver, ['google', 'github'])) {
            return response()->json(['error' => 'Proveedor de autenticación no soportado.'], 400);
        }

        // Retorna la URL de autenticación externa que se debe abrir en el navegador/Postman
        return response()->json([
            'redirect_url' => Socialite::driver($driver)->stateless()->redirect()->getTargetUrl()
        ]);
    }

    /**
     * 👥 OAUTH2: Callback donde el proveedor devuelve el token y los datos del usuario
     * GET /api/auth/{driver}/callback
     */
    public function handleProviderCallback($driver)
    {
        if (!in_array($driver, ['google', 'github'])) {
            return response()->json(['error' => 'Proveedor inválido.'], 400);
        }

        try {
            // Obtenemos los datos de manera "stateless" ya que Postman/API no maneja sesiones web tradicionales
            $socialUser = Socialite::driver($driver)->stateless()->user();

            // Separamos el nombre del apellido si el proveedor los manda juntos (como GitHub)
            $nameParts = explode(' ', $socialUser->getName() ?? $socialUser->getNickname(), 2);
            $firstName = $nameParts[0];
            $lastName = $nameParts[1] ?? 'SocialAuth';

            // Buscar si el usuario ya existe o crearlo si es su primera vez (SSO / Single Sign-On)
            $user = User::firstOrCreate(
                ['email' => $socialUser->getEmail()],
                [
                    'name' => $firstName,
                    'lastname' => $lastName,
                    'password' => Str::random(24), // Contraseña aleatoria segura (nunca se usará en login manual)
                    'user_type_id' => 3, // Tipo de usuario básico
                    'is_active' => true
                ]
            );

            // Emitir el Token de acceso JWT/Sanctum con Scopes/Claims de OAuth2
            $token = $user->createToken('oauth_sso_token', ['identity:read', 'services:write'])->plainTextToken;

            // Cumpliendo con OpenID: Devolvemos un ID_Token simulado basado en el hash único del ID del proveedor
            return response()->json([
                'message' => 'Autenticación externa OAuth2 exitosa.',
                'token_type' => 'Bearer',
                'access_token' => $token,
                'user' => [
                    'user_id' => $user->user_id,
                    'email' => $user->email,
                    'provider_id' => $socialUser->getId()
                ],
                'id_token' => hash('sha256', $socialUser->getId()) // OpenID Claim token
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Incapaz de autenticar con el servicio externo.',
                'message' => $e->getMessage()
            ], 412);
        }
    }
}
