<?php
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_rincian = $_POST['id_rincian']; // Ambil id_rincian
    $column = $_POST['column'];
    $value = $_POST['value'];

    // Mapping kolom tabel sesuai indeks
    $columns = ["sumber_anggaran", "kode_anggaran", "Nominal", "Jenjang", "keterangan"];
    $col_name = $columns[$column];

    // Update database berdasarkan id_rincian
    $sql = "UPDATE rincian_kasbon SET $col_name = ? WHERE id_rincian = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $value, $id_rincian);
    mysqli_stmt_execute($stmt);

    echo "Data updated!";
}
?>