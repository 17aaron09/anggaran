<?php
session_start();
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kasbon = $_POST['id_kasbon'];
    
    // Cek apakah file diunggah
    if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] == 0) {
        $file_tmp = $_FILES['lampiran']['tmp_name'];
        $file_size = $_FILES['lampiran']['size'];
        
        // Baca isi file sebagai blob
        $file_content = addslashes(file_get_contents($file_tmp));
        
        // Cek ukuran file (maksimal 2MB)
        if ($file_size > 2097152) {
            echo "<script>alert('Ukuran file terlalu besar (maks 2MB)'); window.history.back();</script>";
            exit();
        }
        
        // Simpan ke database
        $query = "UPDATE kasbon SET lampiran = '$file_content' WHERE id_kasbon = '$id_kasbon'";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Lampiran berhasil diperbarui!'); window.history.back();</script>";
        } else {
            echo "<script>alert('Gagal memperbarui lampiran!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Tidak ada file yang diunggah!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Akses ditolak!'); window.history.back();</script>";
}