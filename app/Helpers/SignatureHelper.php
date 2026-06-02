<?php

namespace App\Helpers;

use Illuminate\Support\Str;

class SignatureHelper
{
    public static function generateHeaders(string $method, string $path, array $payload = []): array
    {
        $secret = config('app.signature_secret');
        $timestamp = time();
        $nonce = Str::random(16);
        $jsonPayload = empty($payload) ? '' : json_encode($payload);

        // Estructura simétrica exacta: METHOD|PATH|TIMESTAMP|NONCE|PAYLOAD
        $dataToSign = "{$method}|{$path}|{$timestamp}|{$nonce}|{$jsonPayload}";
        $signature = hash_hmac('sha256', $dataToSign, $secret);

        return [
            'X-Signature' => $signature,
            'X-Timestamp' => $timestamp,
            'X-Nonce' => $nonce,
        ];
    }
}