<?php
session_start();
include '../koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$lpj_query = mysqli_query($conn, "
    SELECT lpj.sisa, kasbon.* 
    FROM kasbon 
    JOIN lpj ON kasbon.id_kasbon = lpj.id 
    WHERE lpj.sisa < 0
");

if ($lpj_query && mysqli_num_rows($lpj_query) > 0) {
    while ($lpj = mysqli_fetch_assoc($lpj_query)) {
        $id_kasbon = $lpj['id_kasbon'];
        $tanggal_kasbon = date('Y-m-d');
        $keperluan = "Kasbon tambahan untuk " . (!empty($lpj['keperluan']) ? $lpj['keperluan'] : "keperluan tidak diketahui");
        $nominal_kasbon = abs($lpj['sisa']);

        $cek = mysqli_query($conn, "SELECT * FROM kasbon_tambahan 
                                    WHERE id_kasbon = '$id_kasbon' 
                                    AND keperluan = '$keperluan'");

        if ($cek && mysqli_num_rows($cek) == 0) {
            $insert = mysqli_query($conn, "INSERT INTO kasbon_tambahan 
                                           (id_kasbon, tanggal_kasbon, keperluan, nominal_kasbon) 
                                           VALUES ('$id_kasbon', '$tanggal_kasbon', '$keperluan', '$nominal_kasbon')");

            if (!$insert) {
                $_SESSION['pesan_error'] = "Gagal menyimpan kasbon tambahan untuk ID $id_kasbon: " . mysqli_error($conn);
            }
        }
    }

    $_SESSION['pesan_sukses'] = "Kasbon tambahan berhasil disimpan.";
} else {
    $_SESSION['pesan_error'] = "Tidak ada kasbon dengan sisa negatif atau query gagal.";
}

header("Location: index.php");
exit();
?>