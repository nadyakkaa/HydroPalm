<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireRole("admin");

$input = readJsonInput();

$rolesValid = ["admin", "operator", "manajer"];

if (
    empty($input["nama"]) ||
    empty($input["username"]) ||
    empty($input["password"]) ||
    empty($input["role"])
) {
    jsonError("Nama, username, password, dan role wajib diisi", 400);
}

if (!in_array($input["role"], $rolesValid, true)) {
    jsonError("Role tidak valid", 400);
}

$nama = $input["nama"];
$username = $input["username"];
$passwordHash = password_hash($input["password"], PASSWORD_DEFAULT);
$role = $input["role"];

$query = mysqli_prepare(
    $db,
    "INSERT INTO users (Nama, Username, Password, Role)
    VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $query,
    "ssss",
    $nama,
    $username,
    $passwordHash,
    $role
);

if (mysqli_stmt_execute($query)) {
    jsonSuccess(["id" => mysqli_insert_id($db)], ["message" => "User berhasil dibuat"]);
} else {
    if (mysqli_errno($db) === 1062) {
        jsonError("Username sudah digunakan", 409);
    }

    jsonError("User gagal dibuat", 500);
}
