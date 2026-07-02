<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";
require "../../helpers/response.php";

$rangeMap = [
    "1h" => "INTERVAL 1 HOUR",
    "24h" => "INTERVAL 24 HOUR",
    "7d" => "INTERVAL 7 DAY",
    "30d" => "INTERVAL 30 DAY",
];

$range = $_GET["range"] ?? null;

if ($range !== null && !isset($rangeMap[$range])) {
    jsonError("Range tidak valid, gunakan: 1h, 24h, 7d, atau 30d", 400);
}

if ($range !== null) {
    $sql = "SELECT * FROM data_sensor
        WHERE WaktuPencatatan >= DATE_SUB(NOW(), {$rangeMap[$range]})
        ORDER BY SensorID DESC";
} else {
    $sql = "SELECT * FROM data_sensor ORDER BY SensorID DESC LIMIT 50";
}

$query = mysqli_query($db, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

jsonSuccess($data);
