<?php

namespace Src\Helpers;

class Jwt
{
    // === Encode base64 URL-safe ===
    public static function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // === Membuat JWT ===
    public static function sign(array $payload, string $secret, string $alg = 'HS256'): string
    {
        $header = [
            'typ' => 'JWT',
            'alg' => $alg
        ];

        $segments = [
            self::base64url(json_encode($header)),
            self::base64url(json_encode($payload))
        ];

        // Buat signature
        $signature = hash_hmac('sha256', implode('.', $segments), $secret, true);
        $segments[] = self::base64url($signature);

        return implode('.', $segments);
    }

    // === Verifikasi JWT ===
    public static function verify(string $jwt, string $secret): ?array
    {
        $parts = explode('.', $jwt);
        if (count($parts) !== 3) return null;

        [$header, $body, $signature] = $parts;

        $check = self::base64url(hash_hmac('sha256', "$header.$body", $secret, true));

        // Cek apakah signature cocok
        if (!hash_equals($check, $signature)) {
            return null;
        }

        // Decode payload
        $payload = json_decode(base64_decode(strtr($body, '-_', '+/')), true);

        // Cek masa berlaku token
        if (isset($payload['exp']) && time() > $payload['exp']) {
            return null;
        }

        return $payload;
    }
}
