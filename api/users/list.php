<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireRole("admin");

$query = mysqli_query(
    $db,
    "SELECT UserID, Nama, Username, Role, DibuatPada
    FROM users
    ORDER BY UserID ASC"
);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

jsonSuccess($data);
