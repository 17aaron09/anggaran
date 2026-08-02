<?php
// Menghubungkan ke database
include('../../koneksi.php');

// Cek apakah data yang dikirim melalui POST ada
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mendapatkan data dari form
    $id_inkaso = $_POST['id_inkaso'];
    $id_proposal = $_POST['id_proposal'];
    $tanggal_inkaso = $_POST['tanggal_inkaso'];
    $anggaran = $_POST['anggaran'];
    $nomor_rekening = $_POST['nomor_rekening'];

    // Validasi input jika perlu
    if (empty($nomor_rekening)) {
        echo "Nomor rekening tidak boleh kosong!";
        exit;
    }

    // Update nomor rekening pada tabel inkaso
    $stmt = $conn->prepare("UPDATE inkaso SET nomor_rekening = ? WHERE id_inkaso = ?");
    $stmt->bind_param("si", $nomor_rekening, $id_inkaso);

    if ($stmt->execute()) {
        // Jika update berhasil, redirect ke halaman data inkaso
        header("Location: index.php?status=success");
    } else {
        // Jika update gagal
        echo "Terjadi kesalahan saat menambahkan nomor rekening. Silakan coba lagi.";
    }

    // Menutup prepared statement
    $stmt->close();
} else {
    echo "Request tidak valid!";
}
?>
