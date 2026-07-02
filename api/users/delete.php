<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

$currentUser = requireRole("admin");

$input = readJsonInput();

if (empty($input["id"])) {
    jsonError("ID user wajib diisi", 400);
}

$id = intval($input["id"]);

if ($id === intval($currentUser["userId"])) {
    jsonError("Tidak bisa menghapus akun yang sedang digunakan", 400);
}

$query = mysqli_prepare($db, "DELETE FROM users WHERE UserID = ?");
mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query) && mysqli_stmt_affected_rows($query) > 0) {
    jsonSuccess(null, ["message" => "User berhasil dihapus"]);
} else {
    jsonError("User tidak ditemukan atau gagal dihapus", 404);
}
