<?php
session_start();
include '../koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data form
    $id_proposal     = mysqli_real_escape_string($conn, $_POST['id_proposal']);
    $nama_pengaju    = mysqli_real_escape_string($conn, $_POST['id_user']);
    $keperluan       = mysqli_real_escape_string($conn, $_POST['keperluan']);
    $nominal_kasbon  = mysqli_real_escape_string($conn, $_POST['nominal_kasbon']);
    $selected        = mysqli_real_escape_string($conn, $_POST['selected_man']);

    // Proses file lampiran
    $lampiran_content = null;
    if (!empty($_FILES['lampiran']['name'])) {
        $file_tmp = $_FILES['lampiran']['tmp_name'];
        $file_size = $_FILES['lampiran']['size'];
        $file_type = mime_content_type($file_tmp); // lebih aman

        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
        if ($file_size > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); window.history.back();</script>";
            exit;
        }
        if (!in_array($file_type, $allowed_types)) {
            echo "<script>alert('Tipe file tidak diperbolehkan! Hanya JPG, PNG, atau PDF.'); window.history.back();</script>";
            exit;
        }
        $lampiran_content = file_get_contents($file_tmp);
    }

    // Query simpan ke tabel kasbon
    $query_kasbon = "INSERT INTO kasbon (
        id_proposal, tanggal_kasbon, nama_pengaju, keperluan, 
        anggaran_proposal, nominal_kasbon, lampiran, selected_man, 
        acc_manajer, acc_kepsek, status, lpj, bukti_terima_barang, status_hapus
    ) VALUES (?, CURDATE(), ?, ?, ?, ?, ?, ?, NULL, NULL, 'pending', '-', NULL, '0')";

    $stmt_kasbon = mysqli_prepare($conn, $query_kasbon);

    // Bind semua parameter sebagai string atau int, termasuk dummy untuk lampiran
    mysqli_stmt_bind_param($stmt_kasbon, "ssssibs", 
        $id_proposal, $nama_pengaju, $keperluan, $nominal_kasbon, $nominal_kasbon, $lampiran_content, $selected
    );

    // Send long data jika ada lampiran
    if ($lampiran_content !== null) {
        mysqli_stmt_send_long_data($stmt_kasbon, 5, $lampiran_content); // indeks ke-6 = posisi lampiran
    }

    // Eksekusi statement
    $execute_kasbon = mysqli_stmt_execute($stmt_kasbon);

    if ($execute_kasbon) {
        $id_kasbon = mysqli_insert_id($conn); // simpan ID kasbon
    } else {
        echo "<script>alert('Gagal menyimpan kasbon: " . mysqli_error($conn) . "'); window.history.back();</script>";
        exit;
    }
    mysqli_stmt_close($stmt_kasbon);

    // Proses rincian kasbon
    $sumber_anggaran = $_POST['sumber_anggaran'];
    $kode_anggaran   = $_POST['kode_anggaran'];
    $nominal_rincian = $_POST['nominal_rincian'];
    $jenjang         = $_POST['jenjang'];
    $keterangan      = $_POST['keterangan'];

    $query_rincian = "INSERT INTO rincian_kasbon 
        (id_kasbon, sumber_anggaran, kode_anggaran, Nominal, Jenjang, keterangan) 
        VALUES (?, ?, ?, ?, ?, ?)";
    $stmt_rincian = mysqli_prepare($conn, $query_rincian);

    for ($i = 0; $i < count($sumber_anggaran); $i++) {
        mysqli_stmt_bind_param($stmt_rincian, "sssiss",
            $id_kasbon,
            $sumber_anggaran[$i],
            $kode_anggaran[$i],
            $nominal_rincian[$i],
            $jenjang[$i],
            $keterangan[$i]
        );
        mysqli_stmt_execute($stmt_rincian);
    }
    mysqli_stmt_close($stmt_rincian);

    echo "<script>alert('Data berhasil disimpan!'); window.location.href='index.php';</script>";
}
?>