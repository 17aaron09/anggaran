<?php
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_rincian = $_POST['id_rincian'];
    $column = $_POST['column'];
    $value = $_POST['value'];

    $allowed_columns = ["sumber_anggaran", "kode_anggaran", "Nominal", "Jenjang", "keterangan"];
    if (!in_array($column, $allowed_columns)) {
        die("Invalid column");
    }

    $sql = "UPDATE rincian_kasbon SET $column = ? WHERE id_rincian = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $value, $id_rincian);

    if (mysqli_stmt_execute($stmt)) {
        echo "Success";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>