<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";

requireAuth();

// Model: ProduksiBiohidrogen = b0 + b1*Suhu + b2*Ph
// Dihitung dengan regresi linear berganda (least squares / normal equations)
// dari data historis, lalu dipakai untuk memprediksi nilai berikutnya.

function solveLinearSystem3x3($A, $b) {
    for ($col = 0; $col < 3; $col++) {
        $pivotRow = $col;

        for ($row = $col + 1; $row < 3; $row++) {
            if (abs($A[$row][$col]) > abs($A[$pivotRow][$col])) {
                $pivotRow = $row;
            }
        }

        if (abs($A[$pivotRow][$col]) < 1e-9) {
            return null; // matriks singular, data kurang bervariasi
        }

        [$A[$col], $A[$pivotRow]] = [$A[$pivotRow], $A[$col]];
        [$b[$col], $b[$pivotRow]] = [$b[$pivotRow], $b[$col]];

        for ($row = 0; $row < 3; $row++) {
            if ($row === $col) {
                continue;
            }

            $factor = $A[$row][$col] / $A[$col][$col];

            for ($k = $col; $k < 3; $k++) {
                $A[$row][$k] -= $factor * $A[$col][$k];
            }

            $b[$row] -= $factor * $b[$col];
        }
    }

    return [
        $b[0] / $A[0][0],
        $b[1] / $A[1][1],
        $b[2] / $A[2][2],
    ];
}

$limit = 200;

$query = mysqli_query(
    $db,
    "SELECT SensorID, Suhu, Ph, ProduksiBiohidrogen, WaktuPencatatan
    FROM data_sensor
    ORDER BY SensorID DESC
    LIMIT $limit"
);

$rows = [];

while ($row = mysqli_fetch_assoc($query)) {
    $rows[] = $row;
}

$rows = array_reverse($rows); // urut waktu naik

if (count($rows) < 5) {
    jsonError("Data historis belum cukup untuk membuat prediksi (minimal 5 data)", 422);
}

$n = count($rows);
$sumX1 = $sumX2 = $sumX1X1 = $sumX2X2 = $sumX1X2 = $sumY = $sumX1Y = $sumX2Y = 0;

foreach ($rows as $row) {
    $x1 = floatval($row["Suhu"]);
    $x2 = floatval($row["Ph"]);
    $y = floatval($row["ProduksiBiohidrogen"]);

    $sumX1 += $x1;
    $sumX2 += $x2;
    $sumX1X1 += $x1 * $x1;
    $sumX2X2 += $x2 * $x2;
    $sumX1X2 += $x1 * $x2;
    $sumY += $y;
    $sumX1Y += $x1 * $y;
    $sumX2Y += $x2 * $y;
}

$A = [
    [$n, $sumX1, $sumX2],
    [$sumX1, $sumX1X1, $sumX1X2],
    [$sumX2, $sumX1X2, $sumX2X2],
];

$b = [$sumY, $sumX1Y, $sumX2Y];

$koefisien = solveLinearSystem3x3($A, $b);

if ($koefisien === null) {
    jsonError("Data historis tidak cukup bervariasi untuk membuat prediksi", 422);
}

[$b0, $b1, $b2] = $koefisien;

$prediksi = function ($suhu, $ph) use ($b0, $b1, $b2) {
    return $b0 + $b1 * $suhu + $b2 * $ph;
};

$deret = array_map(function ($row) use ($prediksi) {
    return [
        "waktu" => $row["WaktuPencatatan"],
        "aktual" => floatval($row["ProduksiBiohidrogen"]),
        "prediksi" => round($prediksi(floatval($row["Suhu"]), floatval($row["Ph"])), 2),
    ];
}, $rows);

$suhuInput = isset($_GET["suhu"]) ? floatval($_GET["suhu"]) : floatval(end($rows)["Suhu"]);
$phInput = isset($_GET["ph"]) ? floatval($_GET["ph"]) : floatval(end($rows)["Ph"]);

jsonSuccess([
    "model" => [
        "intercept" => round($b0, 4),
        "koefisienSuhu" => round($b1, 4),
        "koefisienPh" => round($b2, 4),
        "jumlahDataLatih" => $n,
    ],
    "prediksiTerkini" => [
        "suhu" => $suhuInput,
        "ph" => $phInput,
        "prediksiProduksiBiohidrogen" => round($prediksi($suhuInput, $phInput), 2),
    ],
    "deretPrediksiVsAktual" => $deret,
]);
