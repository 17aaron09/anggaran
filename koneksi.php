<?php
// Konfigurasi database
$host = "localhost"; // Host server database
$username = "root"; // Username database
$password = ""; // Password database
$database = "nusaputera"; // Nama database

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

?>
    