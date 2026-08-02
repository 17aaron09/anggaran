<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_proposal = $_POST['id_proposal']; // ID Proposal
    $sumber_anggaran = $_POST['sumber_anggaran'];
    $kode_anggaran = $_POST['kode_anggaran'];
    $Nominal = $_POST['Nominal'];
    $Jenjang = $_POST['Jenjang'];
    $keterangan = $_POST['keterangan'];

    // Perbaiki query INSERT dengan menambahkan id_proposal
    $sql = "INSERT INTO rincian_kasbon (id_kasbon, sumber_anggaran, kode_anggaran, Nominal, Jenjang, keterangan) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssiss", $id_proposal, $sumber_anggaran, $kode_anggaran, $Nominal, $Jenjang, $keterangan);

    if (mysqli_stmt_execute($stmt)) {
        echo "Success";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>