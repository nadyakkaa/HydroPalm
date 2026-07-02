<?php

require_once __DIR__ . "/jwt.php";
require_once __DIR__ . "/response.php";

function getBearerToken() {
    $header = $_SERVER["HTTP_AUTHORIZATION"]
        ?? $_SERVER["REDIRECT_HTTP_AUTHORIZATION"]
        ?? "";

    if (preg_match("/Bearer\s+(\S+)/", $header, $matches)) {
        return $matches[1];
    }

    return null;
}

// Memastikan request punya token valid. Mengembalikan payload user (berisi
// userId, username, role) atau menghentikan request dengan 401.
function requireAuth() {
    $token = getBearerToken();

    if (!$token) {
        jsonError("Token otorisasi tidak ditemukan", 401);
    }

    $payload = jwtDecode($token);

    if (!$payload) {
        jsonError("Token tidak valid atau kedaluwarsa", 401);
    }

    return $payload;
}

// Memastikan request punya token valid DAN role user termasuk salah satu
// dari $allowedRoles. Mengembalikan payload user atau menghentikan request.
function requireRole(...$allowedRoles) {
    $payload = requireAuth();

    if (!in_array($payload["role"], $allowedRoles, true)) {
        jsonError("Anda tidak memiliki akses untuk aksi ini", 403);
    }

    return $payload;
}
