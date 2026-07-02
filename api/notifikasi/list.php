<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireAuth();

$status = $_GET["status"] ?? null; // "dibaca" | "belum" | null (semua)

$sql = "SELECT n.NotifikasiID, n.SensorID, n.Parameter, n.Level, n.Pesan,
        n.SudahDibaca, n.DibuatPada
        FROM notifikasi n";

if ($status === "belum") {
    $sql .= " WHERE n.SudahDibaca = 0";
} elseif ($status === "dibaca") {
    $sql .= " WHERE n.SudahDibaca = 1";
}

$sql .= " ORDER BY n.NotifikasiID DESC LIMIT 100";

$query = mysqli_query($db, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

jsonSuccess($data);
