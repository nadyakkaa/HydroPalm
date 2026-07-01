<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require "../../config/database.php";

$input = json_decode(
    file_get_contents("php://input"),
    true
);

if (
    !isset($input["ph"]) ||
    !isset($input["suhu"]) ||
    !isset($input["volumeLimbah"]) ||
    !isset($input["tekananGas"]) ||
    !isset($input["produksiBiohidrogen"])
) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Data sensor belum lengkap"
    ]);

    exit;
}

$ph = floatval($input["ph"]);
$suhu = floatval($input["suhu"]);
$volumeLimbah = floatval($input["volumeLimbah"]);
$tekananGas = floatval($input["tekananGas"]);
$produksiBiohidrogen = floatval(
    $input["produksiBiohidrogen"]
);

$sumberData = $input["sumberData"] ?? "Simulasi";

$query = mysqli_prepare(
    $db,
    "INSERT INTO data_sensor
    (
        Ph,
        Suhu,
        VolumeLimbah,
        TekananGas,
        ProduksiBiohidrogen,
        SumberData
    )
    VALUES (?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $query,
    "ddddds",
    $ph,
    $suhu,
    $volumeLimbah,
    $tekananGas,
    $produksiBiohidrogen,
    $sumberData
);

if (mysqli_stmt_execute($query)) {
    echo json_encode([
        "success" => true,
        "message" => "Data sensor berhasil disimpan"
    ]);
} else {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Data sensor gagal disimpan"
    ]);
}
