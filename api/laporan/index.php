<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireAuth();

$periode = $_GET["periode"] ?? "harian";

$periodeConfig = [
    "harian" => [
        "groupExpr" => "DATE(WaktuPencatatan)",
        "intervalSql" => "INTERVAL 30 DAY",
    ],
    "mingguan" => [
        "groupExpr" => "YEARWEEK(WaktuPencatatan, 1)",
        "intervalSql" => "INTERVAL 12 WEEK",
    ],
    "bulanan" => [
        "groupExpr" => "DATE_FORMAT(WaktuPencatatan, '%Y-%m')",
        "intervalSql" => "INTERVAL 12 MONTH",
    ],
];

if (!isset($periodeConfig[$periode])) {
    jsonError("Periode tidak valid, gunakan: harian, mingguan, atau bulanan", 400);
}

$groupExpr = $periodeConfig[$periode]["groupExpr"];
$intervalSql = $periodeConfig[$periode]["intervalSql"];

$sql = "SELECT
        $groupExpr AS periode,
        MIN(WaktuPencatatan) AS awalPeriode,
        MAX(WaktuPencatatan) AS akhirPeriode,
        COUNT(*) AS jumlahData,
        ROUND(AVG(Ph), 2) AS rataPh,
        ROUND(AVG(Suhu), 2) AS rataSuhu,
        ROUND(AVG(TekananGas), 2) AS rataTekananGas,
        ROUND(AVG(VolumeGasTangki), 2) AS rataVolumeGasTangki,
        ROUND(SUM(ProduksiBiohidrogen), 2) AS totalProduksiBiohidrogen,
        ROUND(AVG(ProduksiBiohidrogen), 2) AS rataProduksiBiohidrogen
        FROM data_sensor
        WHERE WaktuPencatatan >= DATE_SUB(NOW(), $intervalSql)
        GROUP BY $groupExpr
        ORDER BY MIN(WaktuPencatatan) ASC";

$query = mysqli_query($db, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

jsonSuccess($data, ["periode" => $periode]);
