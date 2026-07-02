<?php

require_once __DIR__ . "/../config/thresholds.php";

const PARAMETER_LABEL = [
    "suhu" => "Suhu",
    "ph" => "pH",
    "tekananGas" => "Tekanan Gas",
    "volumeGasTangki" => "Volume Gas Tangki",
];

// Mengembalikan "waspada", "bahaya", atau null (aman) untuk satu parameter.
function evaluasiAmbangBatas($parameter, $value) {
    $batas = AMBANG_BATAS[$parameter];

    if ($value >= $batas["aman_min"] && $value <= $batas["aman_max"]) {
        return null;
    }

    if ($value >= $batas["waspada_min"] && $value <= $batas["waspada_max"]) {
        return "waspada";
    }

    return "bahaya";
}

function buatPesanNotifikasi($parameter, $level, $value) {
    $label = PARAMETER_LABEL[$parameter];
    $satuan = AMBANG_BATAS[$parameter]["satuan"];
    $batas = AMBANG_BATAS[$parameter];

    $status = $level === "bahaya" ? "BAHAYA" : "Waspada";

    return sprintf(
        "%s: %s berada pada %s%s (di luar batas aman %s-%s%s)",
        $status,
        $label,
        $value,
        $satuan,
        $batas["aman_min"],
        $batas["aman_max"],
        $satuan
    );
}

// Mengevaluasi semua parameter pada satu pembacaan sensor dan menyimpan
// baris notifikasi untuk setiap parameter yang berada di luar batas aman.
function evaluasiDanSimpanNotifikasi($db, $sensorId, $dataSensor) {
    $parameterUntukDicek = [
        "suhu" => $dataSensor["suhu"],
        "ph" => $dataSensor["ph"],
        "tekananGas" => $dataSensor["tekananGas"],
        "volumeGasTangki" => $dataSensor["volumeGasTangki"],
    ];

    foreach ($parameterUntukDicek as $parameter => $value) {
        $level = evaluasiAmbangBatas($parameter, $value);

        if ($level === null) {
            continue;
        }

        $pesan = buatPesanNotifikasi($parameter, $level, $value);

        $query = mysqli_prepare(
            $db,
            "INSERT INTO notifikasi (SensorID, Parameter, Level, Pesan)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $query,
            "isss",
            $sensorId,
            $parameter,
            $level,
            $pesan
        );

        mysqli_stmt_execute($query);
    }
}
