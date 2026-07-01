<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";

$query = mysqli_query(
    $db,
    "SELECT *
    FROM data_sensor
    ORDER BY SensorID DESC
    LIMIT 50"
);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);
