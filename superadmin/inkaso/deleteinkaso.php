<?php
include "../../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_inkaso'])) {
    $id = $_POST['id_inkaso'];
    $status_hapus = $_POST['status_hapus'];
    
    $stmt = $conn->prepare("UPDATE inkaso SET status_hapus = ? WHERE id_inkaso = ?");
    $stmt->bind_param("si", $status_hapus, $id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Status hapus berhasil diperbarui!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui status hapus!');</script>";
    }
    
    $stmt->close();
}
?>