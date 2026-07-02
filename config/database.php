<?php

// PHP 8.1+ membuat mysqli melempar exception secara default. Endpoint di
// proyek ini mengecek return value (false) untuk menangani error, jadi
// mode error dikembalikan ke perilaku klasik di sini.
mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$username = "root";
$password = "";
$database = "monitoring_biohidrogen";

$db = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$db) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Koneksi database gagal"
    ]);

    exit;
}
