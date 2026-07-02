<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/notifikasi.php";

$input = readJsonInput();

if (
    !isset($input["ph"]) ||
    !isset($input["suhu"]) ||
    !isset($input["volumeLimbah"]) ||
    !isset($input["tekananGas"]) ||
    !isset($input["volumeGasTangki"]) ||
    !isset($input["produksiBiohidrogen"])
) {
    jsonError("Data sensor belum lengkap", 400);
}

$ph = floatval($input["ph"]);
$suhu = floatval($input["suhu"]);
$volumeLimbah = floatval($input["volumeLimbah"]);
$tekananGas = floatval($input["tekananGas"]);
$volumeGasTangki = floatval($input["volumeGasTangki"]);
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
        VolumeGasTangki,
        ProduksiBiohidrogen,
        SumberData
    )
    VALUES (?, ?, ?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $query,
    "dddddds",
    $ph,
    $suhu,
    $volumeLimbah,
    $tekananGas,
    $volumeGasTangki,
    $produksiBiohidrogen,
    $sumberData
);

if (mysqli_stmt_execute($query)) {
    $sensorId = mysqli_insert_id($db);

    evaluasiDanSimpanNotifikasi($db, $sensorId, [
        "suhu" => $suhu,
        "ph" => $ph,
        "tekananGas" => $tekananGas,
        "volumeGasTangki" => $volumeGasTangki,
    ]);

    jsonSuccess(["id" => $sensorId], ["message" => "Data sensor berhasil disimpan"]);
} else {
    jsonError("Data sensor gagal disimpan", 500);
}
