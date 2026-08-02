<?php
include '../koneksi.php';

// Pastikan koneksi database tersedia
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kasbon = $_POST['id_kasbon'] ?? null;
    $id_proposal = $_POST['id_proposal'] ?? null;
    $tanggal_kasbon = $_POST['tanggal_kasbon'] ?? null;
    $nama_pengaju = $_POST['nama'] ?? null;
    $keperluan = $_POST['keperluan'] ?? null;
    $nominal_raw = $_POST['nominal'] ?? null;

    // Konversi nominal ke angka
    $nominal_kasbon = $nominal_raw ? preg_replace('/[^0-9]/', '', $nominal_raw) : 0;

    // Set status ke 'revisi'
    $status = 'revisi';

    // Pastikan data utama tidak kosong
    if ($id_kasbon && $id_proposal && $nama_pengaju && $keperluan) {
        $query = "UPDATE kasbon 
                  SET id_proposal=?, tanggal_kasbon=?, nama_pengaju=?, keperluan=?, nominal_kasbon=?, status=?
                  WHERE id_kasbon=?";
        
        $stmt = $conn->prepare($query);
        
        if (!$stmt) {
            die("Error pada query: " . $conn->error);
        }

        $stmt->bind_param("ssssisi", 
            $id_proposal, $tanggal_kasbon, $nama_pengaju, $keperluan, 
            $nominal_kasbon, $status, $id_kasbon
        );

        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil diperbarui dan status diubah menjadi Revisi'); window.location.href='index.php';</script>";
        } else {
            echo "Terjadi kesalahan: " . $stmt->error;
        }
    } else {
        echo "Data tidak lengkap!";
    }
}
?>