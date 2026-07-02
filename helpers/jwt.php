<?php

require_once __DIR__ . "/../config/jwt.php";

// Implementasi JWT (HS256) minimal tanpa dependency eksternal.

function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), "+/", "-_"), "=");
}

function base64UrlDecode($data) {
    $padded = str_pad($data, strlen($data) % 4 === 0 ? strlen($data) : strlen($data) + 4 - strlen($data) % 4, "=");
    return base64_decode(strtr($padded, "-_", "+/"));
}

function jwtEncode($payload) {
    $header = ["typ" => "JWT", "alg" => "HS256"];

    $payload["iat"] = time();
    $payload["exp"] = time() + JWT_EXPIRY_SECONDS;

    $segments = [
        base64UrlEncode(json_encode($header)),
        base64UrlEncode(json_encode($payload))
    ];

    $signature = hash_hmac(
        "sha256",
        implode(".", $segments),
        JWT_SECRET,
        true
    );

    $segments[] = base64UrlEncode($signature);

    return implode(".", $segments);
}

// Mengembalikan payload (array) jika valid, atau null jika token tidak valid/kedaluwarsa.
function jwtDecode($token) {
    $parts = explode(".", $token);

    if (count($parts) !== 3) {
        return null;
    }

    [$headerB64, $payloadB64, $signatureB64] = $parts;

    $expectedSignature = hash_hmac(
        "sha256",
        "$headerB64.$payloadB64",
        JWT_SECRET,
        true
    );

    if (!hash_equals(base64UrlEncode($expectedSignature), $signatureB64)) {
        return null;
    }

    $payload = json_decode(base64UrlDecode($payloadB64), true);

    if (!$payload || !isset($payload["exp"]) || $payload["exp"] < time()) {
        return null;
    }

    return $payload;
}
