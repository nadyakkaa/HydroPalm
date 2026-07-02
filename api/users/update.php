<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireRole("admin");

$input = readJsonInput();

if (empty($input["id"])) {
    jsonError("ID user wajib diisi", 400);
}

$id = intval($input["id"]);
$rolesValid = ["admin", "operator", "manajer"];

$fields = [];
$types = "";
$values = [];

if (!empty($input["nama"])) {
    $fields[] = "Nama = ?";
    $types .= "s";
    $values[] = $input["nama"];
}

if (!empty($input["username"])) {
    $fields[] = "Username = ?";
    $types .= "s";
    $values[] = $input["username"];
}

if (!empty($input["role"])) {
    if (!in_array($input["role"], $rolesValid, true)) {
        jsonError("Role tidak valid", 400);
    }

    $fields[] = "Role = ?";
    $types .= "s";
    $values[] = $input["role"];
}

if (!empty($input["password"])) {
    $fields[] = "Password = ?";
    $types .= "s";
    $values[] = password_hash($input["password"], PASSWORD_DEFAULT);
}

if (empty($fields)) {
    jsonError("Tidak ada data untuk diperbarui", 400);
}

$types .= "i";
$values[] = $id;

$query = mysqli_prepare(
    $db,
    "UPDATE users SET " . implode(", ", $fields) . " WHERE UserID = ?"
);

mysqli_stmt_bind_param($query, $types, ...$values);

if (mysqli_stmt_execute($query)) {
    jsonSuccess(null, ["message" => "User berhasil diperbarui"]);
} else {
    if (mysqli_errno($db) === 1062) {
        jsonError("Username sudah digunakan", 409);
    }

    jsonError("User gagal diperbarui", 500);
}
