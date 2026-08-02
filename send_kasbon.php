<?php
require 'vendor/autoload.php';
use WebSocket\Client;

// koneksi ke database nusaputera
$conn = new mysqli("localhost", "sisy7129_cryingbaal26", "cryingbaal26", "sisy7129_nusaputera");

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

try {
    $client = new Client("ws://202.10.45.168:8080/");
    $client->send(json_encode($data));

    $response = $client->receive();

    $client->close();

    // redirect ke halaman sebelumnya
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: $redirect");
    exit;

} catch (Exception $e) {
    echo "❌ Gagal konek ke WebSocket server: " . $e->getMessage();
}
