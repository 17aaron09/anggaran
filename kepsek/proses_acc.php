<?php
session_start();
include "../koneksi.php";

$id_kasbon = mysqli_real_escape_string($conn, $_POST['id_kasbon']);
$manajer = mysqli_real_escape_string($conn, $_SESSION['username']);

$query = mysqli_query($conn, "SELECT acc_kepsek FROM kasbon WHERE id_kasbon = '$id_kasbon'");
$row = mysqli_fetch_array($query);
$acc_kepsek = $row['acc_kepsek'];

if (isset($_POST['terima'])) {
    if ($acc_kepsek === NULL) {
        // Jika acc_kepsek masih NULL, maka langsung diisi dengan teks baru
        $sql = "UPDATE kasbon 
                SET acc_kepsek = 'disetujui oleh $manajer' 
                WHERE id_kasbon = '$id_kasbon'";
    } else {
        // Jika acc_kepsek sudah ada, tambahkan teks baru dengan CONCAT
        $sql = "UPDATE kasbon 
                SET acc_kepsek = CONCAT(acc_kepsek, ', disetujui oleh ', '$manajer') 
                WHERE id_kasbon = '$id_kasbon'";
    }
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
} elseif (isset($_POST['tolak'])) {
    if ($acc_kepsek === NULL) {
        // Jika acc_kepsek masih NULL, maka langsung diisi dengan teks baru
        $sql = "UPDATE kasbon 
                SET acc_kepsek = 'ditolak oleh $manajer' 
                WHERE id_kasbon = '$id_kasbon'";
    } else {
        // Jika acc_kepsek sudah ada, tambahkan teks baru dengan CONCAT
        $sql = "UPDATE kasbon 
                SET acc_kepsek = CONCAT(acc_kepsek, ', ditolak oleh ', '$manajer') 
                WHERE id_kasbon = '$id_kasbon'";
    }
    mysqli_query($conn, $sql);
    header("Location: index.php");
    exit();
}
?>
