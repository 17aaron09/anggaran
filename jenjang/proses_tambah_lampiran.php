<?php
include "../koneksi.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    // Ambil data dari form
    $id_kasbon = $_POST['id_kasbon'];
    $lampiran = $_FILES['lampiran'];

    // Periksa apakah file diunggah
    if ($lampiran['error'] === UPLOAD_ERR_OK) {
        // Validasi tipe file
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        $file_type = mime_content_type($lampiran['tmp_name']);

        if (in_array($file_type, $allowed_types)) {
            // Tentukan folder tujuan
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate nama file unik
            $file_name = uniqid() . "_" . basename($lampiran['name']);
            $target_file = $upload_dir . $file_name;

            // Pindahkan file ke folder tujuan
            if (move_uploaded_file($lampiran['tmp_name'], $target_file)) {
                // Simpan data ke database
                $query = "UPDATE kasbon SET lampiran = '$file_name' WHERE id_kasbon = '$id_kasbon'";
                if (mysqli_query($conn, $query)) {
                    header("Location:index.php");
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "Gagal mengunggah file.";
            }
        } else {
            echo "File harus berupa gambar (JPEG, PNG, atau GIF).";
        }
    } else {
        echo "Tidak ada file yang diunggah.";
    }
} else {
    echo "Metode tidak valid.";
}
?>
