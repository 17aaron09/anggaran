<?php
include "../../koneksi.php";

if (isset($_GET['id_inkaso'])) {
    $id = $_GET['id_inkaso'];
    $stmt = $conn->prepare("SELECT * FROM inkaso WHERE id_inkaso = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_inkaso'];
    $nama_pemohon = $_POST['nama_pemohon'];
    $id_proposal = $_POST['id_proposal'];
    $tanggal_inkaso = $_POST['tanggal_inkaso'];
    $diterima = $_POST['diterima'];
    $jml_lbr = $_POST['jml_lbr'];
    $no_invoice = $_POST['no_invoice'];
    $tanggal_inv = $_POST['tanggal_inv'];
    $nominal = $_POST['nominal'];
    $catatan = trim($_POST['catatan']); // Pastikan catatan tidak hanya berisi spasi kosong
    $status = $_POST['status'];
    $nama_bank = $_POST['nama_bank'];
    $nomor_rekening = $_POST['nomor_rekening'];
    $pemilik_no_rek = $_POST['pemilik_no_rek'];

    // Jika catatan kosong, set NULL dalam database
    if ($catatan === '') {
        $catatan = NULL;
    }

    $stmt = $conn->prepare("UPDATE inkaso 
                            SET nama_pemohon=?, id_proposal=?, tanggal_inkaso=?, diterima=?, 
                                jml_lbr=?, no_invoice=?, tanggal_inv=?, nominal=?, catatan=?, 
                                status=?, nama_bank=?, nomor_rekening=?, pemilik_no_rek=? 
                            WHERE id_inkaso=?");

    // Gunakan bind_param dengan tipe data yang sesuai
    $stmt->bind_param("ssssissssssssi", 
        $nama_pemohon, $id_proposal, $tanggal_inkaso, $diterima, 
        $jml_lbr, $no_invoice, $tanggal_inv, $nominal, $catatan, 
        $status, $nama_bank, $nomor_rekening, $pemilik_no_rek, $id
    );

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diperbarui!'); </script>";
        header("Location:index.php");

    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
    $stmt->close();
}
?>