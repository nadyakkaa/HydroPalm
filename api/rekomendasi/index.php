<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require "../../config/database.php";
require "../../helpers/response.php";
require "../../helpers/auth.php";
require "../../helpers/notifikasi.php";

requireAuth();

$query = mysqli_query(
    $db,
    "SELECT * FROM data_sensor ORDER BY SensorID DESC LIMIT 1"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    jsonError("Belum ada data sensor untuk dianalisis", 404);
}

const SARAN_TERLALU_RENDAH = [
    "suhu" => "Suhu reaktor terlalu rendah, tingkatkan pemanasan/insulasi reaktor agar kembali ke rentang 55-60°C.",
    "ph" => "pH terlalu rendah (terlalu asam), tambahkan larutan penyangga (buffer) atau kurangi laju umpan substrat.",
    "tekananGas" => "Tekanan gas terlalu rendah, periksa kebocoran pada reaktor atau saluran gas.",
    "volumeGasTangki" => "Volume gas tangki rendah, kondisi ini normal, tidak perlu tindakan khusus.",
];

const SARAN_TERLALU_TINGGI = [
    "suhu" => "Suhu reaktor terlalu tinggi, tingkatkan sistem pendinginan untuk menghindari penurunan aktivitas bakteri hidrogenogen.",
    "ph" => "pH terlalu tinggi, tambahkan asam secara terkontrol untuk mencegah pembentukan metana yang mengurangi hasil biohidrogen.",
    "tekananGas" => "Tekanan gas melebihi batas aman, segera lakukan pelepasan gas (venting) untuk mencegah risiko keselamatan.",
    "volumeGasTangki" => "Volume gas tangki mendekati/melebihi kapasitas, segera alirkan atau simpan gas untuk mencegah tangki penuh.",
];

const SARAN_AMAN = "Kondisi berada pada rentang aman, pertahankan pengaturan operasional saat ini.";

$parameterUntukDicek = [
    "suhu" => floatval($data["Suhu"]),
    "ph" => floatval($data["Ph"]),
    "tekananGas" => floatval($data["TekananGas"]),
    "volumeGasTangki" => floatval($data["VolumeGasTangki"]),
];

$rekomendasi = [];

foreach ($parameterUntukDicek as $parameter => $value) {
    $level = evaluasiAmbangBatas($parameter, $value);
    $batas = AMBANG_BATAS[$parameter];

    if ($level === null) {
        $saran = SARAN_AMAN;
    } elseif ($value < $batas["aman_min"]) {
        $saran = SARAN_TERLALU_RENDAH[$parameter];
    } else {
        $saran = SARAN_TERLALU_TINGGI[$parameter];
    }

    $rekomendasi[] = [
        "parameter" => $parameter,
        "label" => PARAMETER_LABEL[$parameter],
        "nilaiSaatIni" => $value,
        "status" => $level ?? "aman",
        "saran" => $saran,
    ];
}

jsonSuccess([
    "sensorId" => $data["SensorID"],
    "waktuPencatatan" => $data["WaktuPencatatan"],
    "rekomendasi" => $rekomendasi,
]);
