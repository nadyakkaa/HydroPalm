<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireAuth();

$input = readJsonInput();

if (empty($input["id"])) {
    jsonError("ID notifikasi wajib diisi", 400);
}

$id = intval($input["id"]);

$query = mysqli_prepare(
    $db,
    "UPDATE notifikasi SET SudahDibaca = 1 WHERE NotifikasiID = ?"
);

mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query) && mysqli_stmt_affected_rows($query) > 0) {
    jsonSuccess(null, ["message" => "Notifikasi ditandai sudah dibaca"]);
} else {
    jsonError("Notifikasi tidak ditemukan", 404);
}
