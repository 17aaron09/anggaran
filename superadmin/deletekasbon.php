<?php
include "../koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_kasbon'])) {
    $id = $_POST['id_kasbon'];
    $status_hapus = $_POST['status_hapus'];
    
    $stmt = $conn->prepare("UPDATE kasbon SET status_hapus = ? WHERE id_kasbon = ?");
    $stmt->bind_param("ss", $status_hapus, $id);
    
    if ($stmt->execute()) { 
        echo "<script>history.back();</script>";

} else {
echo "<script>
alert('Gagal memperbarui status hapus!');
</script>";
}

$stmt->close();
}
?>