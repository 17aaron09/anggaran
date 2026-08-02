<?php
// upload_lpj.php

session_start();
include '../koneksi.php';

// Validasi jika ada file yang diupload dan ada parameter id_kasbon
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file_lpj']) && isset($_POST['id_kasbon'])) {
    $id_kasbon = $_POST['id_kasbon'];
    $file_lpj = $_FILES['file_lpj'];

    if ($file_lpj['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/lpj/';

        // Pastikan folder upload ada
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Buat nama file unik
        $ext = pathinfo($file_lpj['name'], PATHINFO_EXTENSION);
        $fileName = 'lpj_' . $id_kasbon . '_' . time() . '.' . $ext;
        $uploadPath = $uploadDir . $fileName;

        // Pindahkan file
        if (move_uploaded_file($file_lpj['tmp_name'], $uploadPath)) {
            // Simpan nama file ke database
            $updateQuery = "UPDATE kasbon SET file_lpj = '$fileName' WHERE id_kasbon = '$id_kasbon'";
            if (mysqli_query($conn, $updateQuery)) {
                echo "File LPJ berhasil diupload dan disimpan.";
            } else {
                echo "Upload berhasil, tapi gagal menyimpan ke database.";
            }
        } else {
            echo "Gagal memindahkan file.";
        }
    } else {
        echo "Terjadi kesalahan saat upload file.";
    }
} else {
    echo "Permintaan tidak valid.";
}

?>