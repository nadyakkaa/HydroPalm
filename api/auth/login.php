<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/jwt.php";

$input = readJsonInput();

if (!isset($input["username"]) || !isset($input["password"])) {
    jsonError("Username dan password wajib diisi", 400);
}

$username = $input["username"];
$password = $input["password"];

$query = mysqli_prepare(
    $db,
    "SELECT UserID, Nama, Username, Password, Role
    FROM users
    WHERE Username = ?"
);

mysqli_stmt_bind_param($query, "s", $username);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user["Password"])) {
    jsonError("Username atau password salah", 401);
}

$token = jwtEncode([
    "userId" => $user["UserID"],
    "username" => $user["Username"],
    "role" => $user["Role"],
]);

jsonSuccess([
    "token" => $token,
    "user" => [
        "id" => $user["UserID"],
        "nama" => $user["Nama"],
        "username" => $user["Username"],
        "role" => $user["Role"],
    ],
]);
