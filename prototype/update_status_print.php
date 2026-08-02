<?php
include "../koneksi.php"; // Sesuaikan path koneksi

// Ambil JSON data
$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['ids']) && is_array($data['ids'])) {
    $ids = $data['ids'];
    foreach ($ids as $id) {
        $id = $conn->real_escape_string($id);
        $sql = "UPDATE kasbon SET status_print = 'y' WHERE id_kasbon = '$id'";
        $conn->query($sql);
    }
    echo json_encode(['status' => 'success', 'updated' => count($ids)]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
}

$conn->close();
?>