<?php
session_start();
include '../koneksi.php'; // Pastikan koneksi database sudah dibuat

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Simpan ke tabel kasbon
    $id_proposal = mysqli_real_escape_string($conn, $_POST['id_proposal']);
    $nama_pengaju = mysqli_real_escape_string($conn, $_POST['id_user']);
    $keperluan = mysqli_real_escape_string($conn, $_POST['keperluan']);
    $nominal_kasbon = mysqli_real_escape_string($conn, $_POST['nominal_kasbon']);
    $manajer = mysqli_real_escape_string($conn, $_SESSION['username']);
    $acc_kepsek = "disetujui oleh $manajer";

    // Handle file upload untuk lampiran
    $lampiran_content = null;
    if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['lampiran']['tmp_name'];
        $file_size = $_FILES['lampiran']['size'];
        $file_type = $_FILES['lampiran']['type'];

        // Validasi ukuran file (maksimal 2MB)
        if ($file_size <= 2 * 1024 * 1024) {
            // Validasi tipe file
            $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
            if (in_array($file_type, $allowed_types)) {
                $lampiran_content = file_get_contents($file_tmp);
            } else {
                echo "<script>alert('Tipe file tidak diperbolehkan! Hanya JPG, PNG, atau PDF.'); window.history.back();</script>";
                exit;
            }
        } else {
            echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); window.history.back();</script>";
            exit;
        }
    }

    // Query insert ke tabel kasbon dengan Prepared Statement
    $query_kasbon = "INSERT INTO kasbon 
        (id_proposal, tanggal_kasbon, nama_pengaju, keperluan, anggaran_proposal, nominal_kasbon, lampiran, acc_kepsek, status, lpj, bukti_terima_barang, status_hapus) 
        VALUES (?, CURDATE(), ?, ?, ?, ?, ?, ?, 'pending', '-', NULL, '0')";

    $stmt = mysqli_prepare($conn, $query_kasbon);
    mysqli_stmt_bind_param($stmt, "sssiiss", $id_proposal, $nama_pengaju, $keperluan, $nominal_kasbon, $nominal_kasbon, $lampiran_content, $acc_kepsek);



    if (mysqli_stmt_execute($stmt)) {
        // Ambil ID Kasbon yang baru dimasukkan
        $id_kasbon = $id_proposal;
    } else {
        die("Gagal menyimpan data kasbon: " . mysqli_error($conn));
    }
    mysqli_stmt_close($stmt);

    // 2. Simpan ke tabel rincian_kasbon
    $sumber_anggaran = $_POST['sumber_anggaran'];
    $kode_anggaran = $_POST['kode_anggaran'];
    $nominal_rincian = $_POST['nominal_rincian'];
    $jenjang = $_POST['jenjang'];
    $keterangan = $_POST['keterangan'];

    $query_rincian = "INSERT INTO rincian_kasbon (id_kasbon, sumber_anggaran, kode_anggaran, Nominal, Jenjang, keterangan) 
                      VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_rincian = mysqli_prepare($conn, $query_rincian);

    for ($i = 0; $i < count($sumber_anggaran); $i++) {
        $src_anggaran = mysqli_real_escape_string($conn, $sumber_anggaran[$i]);
        $kd_anggaran = mysqli_real_escape_string($conn, $kode_anggaran[$i]);
        $nominal = (int) $nominal_rincian[$i];
        $lvl = mysqli_real_escape_string($conn, $jenjang[$i]);
        $ket = mysqli_real_escape_string($conn, $keterangan[$i]);

        mysqli_stmt_bind_param($stmt_rincian, "sssiss", $id_kasbon, $src_anggaran, $kd_anggaran, $nominal, $lvl, $ket);
        mysqli_stmt_execute($stmt_rincian);
    }
    mysqli_stmt_close($stmt_rincian);

    // Redirect dengan pesan sukses
    echo "<script>alert('Data berhasil disimpan!'); window.location.href='index.php';</script>";
}
