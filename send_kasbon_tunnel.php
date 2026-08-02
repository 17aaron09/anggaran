<?php

// koneksi ke database nusaputera
$conn = new mysqli("localhost", "sisy7129_cryingbaal26", "cryingbaal26", "sisy7129_nusaputera");

function kirimKeAkuntansiViaTunnel($jsonData) {
    $url = "https://lokal.sistemanggaran.my.id/receiver_tunnel.php";

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "X-Tunnel-Key: AKUNTANSI-SECURE-TUNNEL-2025"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) return ["success" => false, "error" => $error];

    return json_decode($response, true);
}

// ===============================
// Contoh pemanggilan
// ===============================

$idKasbon = isset($_GET['id']) ? $_GET['id'] : null;
$qKasbon = $conn->query("SELECT * FROM kasbon WHERE id_kasbon = '$idKasbon'");
$kasbon = $qKasbon->fetch_assoc();

if (!$kasbon) {
    http_response_code(404);
    echo json_encode([
        "success" => false,
        "message" => "Data tidak tersedia"
    ]);
    exit;
}

$data = [
    "id_kasbon"      => $kasbon['id_kasbon'],
    "id_proposal"    => $kasbon['id_proposal'],
    "tanggal"        => $kasbon['tanggal_kasbon'],
    "keperluan"      => $kasbon['keperluan'],
    "nominal"        => $kasbon['nominal_kasbon']
];

echo json_encode(kirimKeAkuntansiViaTunnel(json_encode($data)));

