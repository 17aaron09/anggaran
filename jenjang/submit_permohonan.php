<?php
session_start();
include '../koneksi.php'; // Pastikan koneksi database sudah dibuat

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Update tabel kasbon
    $id_proposal = mysqli_real_escape_string($conn, $_POST['id_proposal']);
    $nama_pengaju = mysqli_real_escape_string($conn, $_SESSION['id_user']);
    $keperluan = mysqli_real_escape_string($conn, $_POST['keperluan']);
    $nominal_kasbon = mysqli_real_escape_string($conn, $_POST['nominal_kasbon']);

    
        $query_kasbon = "UPDATE kasbon SET nama_pengaju = ?, nominal_kasbon = ?, status = 'pending' WHERE id_proposal = ?";
        $stmt = mysqli_prepare($conn, $query_kasbon);
        mysqli_stmt_bind_param($stmt, "sis", $nama_pengaju, $nominal_kasbon, $id_proposal);
    

    if (mysqli_stmt_execute($stmt)) {
        $id_kasbon = $id_proposal; // Gunakan id_proposal sebagai id_kasbon
    } else {
        die("Gagal memperbarui data kasbon: " . mysqli_error($conn));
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
    //echo "<script>alert('Data berhasil diperbarui!'); window.location.href='index.php';</script>";
}
