<?php

// Ambang batas parameter fermentasi biohidrogen dari POME (dark fermentation
// termofilik). Nilai "aman" berdasarkan referensi:
// - https://www.ejbiotechnology.info/index.php/ejbiotechnology/article/view/v14n5-9/1361
// - https://pmc.ncbi.nlm.nih.gov/articles/PMC6723787/
//
// Tingkat "waspada"/"bahaya" di luar rentang aman adalah interpolasi teknis
// untuk kebutuhan sistem notifikasi bertingkat, bukan angka baku dari jurnal.
// Sesuaikan kembali jika tim punya referensi yang lebih spesifik.

const AMBANG_BATAS = [
    "suhu" => [
        "satuan" => "°C",
        "aman_min" => 55,
        "aman_max" => 60,
        "waspada_min" => 50,
        "waspada_max" => 65,
    ],

    "ph" => [
        "satuan" => "",
        "aman_min" => 5.3,
        "aman_max" => 6.0,
        "waspada_min" => 5.0,
        "waspada_max" => 6.3,
    ],

    "tekananGas" => [
        "satuan" => "kPa",
        "aman_min" => 95,
        "aman_max" => 105,
        "waspada_min" => 90,
        "waspada_max" => 110,
    ],

    "volumeGasTangki" => [
        "satuan" => "% kapasitas",
        "aman_min" => 0,
        "aman_max" => 80,
        "waspada_min" => 0,
        "waspada_max" => 90,
    ],
];
