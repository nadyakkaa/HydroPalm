<?php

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
