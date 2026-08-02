<?php
include "../koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_kasbon = $_POST['id_kasbon']; // Ambil id_kasbon
    $column = $_POST['column'];
    $value = $_POST['value'];

    // Mapping kolom tabel sesuai indeks
    $columns = [
        "id_proposal", "tanggal_kasbon", "username", "jenjang", "keperluan", 
        "anggaran_proposal", "nominal_kasbon", "acc_kepsek", "status", "lpj"
    ];
    
    if (!isset($columns[$column])) {
        echo "Invalid column index!";
        exit;
    }

    $col_name = $columns[$column];

    // Update database berdasarkan id_kasbon
    $sql = "UPDATE kasbon SET $col_name = ? WHERE id_kasbon = ?";
    $stmt = mysqli_prepare($conn, $sql);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $value, $id_kasbon);
        mysqli_stmt_execute($stmt);
        echo "Data updated!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>