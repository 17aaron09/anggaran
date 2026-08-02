<?php 
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id_kasbon      = $_POST['id_kasbon'];
    $id_proposal    = $_POST['id_proposal'];
    $nama           = $_POST['nama'];
    $keperluan      = $_POST['keperluan'];
    $jenjang        = $_POST['jenjang'];
    $nominal        = $_POST['nominal'];
    $nominal_diminta= $_POST['nominal_diminta'] ?? 0;

    $sumber_anggaran = $_POST['sumber_anggaran'] ?? null;
    $pengeluaran     = $_POST['pengeluaran'];
    $angka_bersih_uang_pengeluaran = str_replace(['Rp.', '.', ' '], '', $pengeluaran);

    $sisa           = $_POST['sisa'];
    $angka_bersih_uang_sisa = str_replace(['Rp.', '.', ' '], '', $sisa);

    $metode_pengembalian = $_POST['metode_pengembalian'] ?? null;

    // Update status kasbon
    mysqli_query($conn, "UPDATE kasbon SET lpj = 'pending' WHERE id_kasbon = '$id_kasbon'");

    // Simpan LPJ ke tabel lpj
    $query = "INSERT INTO lpj (tipe_pembayaran, id, tanggal, pengeluaran, sisa, metode_pengembalian) 
              VALUES ('kasbon', '$id_kasbon', CURDATE(), '$angka_bersih_uang_pengeluaran', '$angka_bersih_uang_sisa', '$metode_pengembalian')";

    // === Upload file LPJ ===
    if (isset($_FILES['file_lpj']) && $_FILES['file_lpj']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/lpj/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $ext = pathinfo($_FILES['file_lpj']['name'], PATHINFO_EXTENSION);
        $fileName = 'lpj_' . $id_kasbon . '_' . time() . '.' . $ext;
        $uploadPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['file_lpj']['tmp_name'], $uploadPath)) {
            mysqli_query($conn, "UPDATE kasbon SET file_lpj = '$fileName' WHERE id_kasbon = '$id_kasbon'");
        } else {
            echo "Gagal mengupload file LPJ.";
            exit();
        }
    }

    // === Upload bukti pengembalian (jika ada) ===
    if ($metode_pengembalian === 'Transfer') {
        if (isset($_FILES['bukti_pengembalian']) && $_FILES['bukti_pengembalian']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/bukti_pengembalian/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $ext = pathinfo($_FILES['bukti_pengembalian']['name'], PATHINFO_EXTENSION);
            $fileName = 'bukti_' . $id_kasbon . '_' . time() . '.' . $ext;
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['bukti_pengembalian']['tmp_name'], $uploadPath)) {
                // Simpan ke kolom lampiran
                mysqli_query($conn, "UPDATE kasbon SET lampiran = '$fileName' WHERE id_kasbon = '$id_kasbon'");
            } else {
                echo "Gagal mengupload bukti pengembalian.";
                exit();
            }
        } else {
            echo "Bukti pengembalian wajib diupload untuk metode Transfer.";
            exit();
        }
    }

    // Eksekusi query LPJ
    if (mysqli_query($conn, $query)) {
        header("Location: kasbon_tambahan.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    echo "Metode request tidak valid.";
}

?>