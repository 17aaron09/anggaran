<?php
include "../koneksi.php";

if (isset($_POST['id_kasbon'])) {
    $id_kasbon = mysqli_real_escape_string($conn, $_POST['id_kasbon']);
    $query = "UPDATE kasbon SET status='selesai' WHERE id_kasbon='$id_kasbon'";
    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        http_response_code(500);
        echo "error";
    }
} else {
    http_response_code(400);
    echo "invalid";
}