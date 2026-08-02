<?php
// Mengatur zona waktu ke Asia/Jakarta (WIB, GMT+7)
date_default_timezone_set('Asia/Jakarta');

// Menampilkan tanggal dan waktu saat ini sesuai dengan zona waktu Jakarta

require 'connection.php';
$kode = null;
if (!empty($_GET['kode'])) {
  $kode = $_GET['kode'];
}
if ($kode == null) {
  header("Location: index8551.php");
}
if (!empty($_POST)) {

  // Delete Data
  $kode = $_POST['kode'];
  $pembayaran = $_POST['pembayaran'];
  
  $query = "UPDATE proposal 
            SET keuangan = CONCAT('setujui ', CURDATE()), 
                bayar = '$pembayaran', 
                status = CONCAT('setujui ', CURDATE()) 
            WHERE kode = '$kode'";
  mysqli_query($con, $query);
  
  $query_data = mysqli_query($con, "SELECT p.*, 
       (SELECT SUM(total) 
        FROM barang 
        WHERE kode = p.kode) AS total 
  FROM proposal p 
  WHERE p.kode = '$kode'");
  
  $row_data = mysqli_fetch_array($query_data);
  $nama_proposal = $row_data['nama_proposal'];
  $tanggal_sekarang = date('Y-m-d H:i:s');
  $anggaran = $row_data['total'];

  if ($pembayaran == 'kasbon') {
    mysqli_query($con, "INSERT INTO kasbon 
      (id_proposal, tanggal_kasbon, keperluan, anggaran_proposal, nominal_kasbon, status, lpj, bukti_terima_barang, status_hapus) 
      VALUES ('$kode', '$tanggal_sekarang', '$nama_proposal', '$anggaran', '-', '-', '-', NULL, '0')");
    
  } elseif ($pembayaran == 'inkaso') {
    mysqli_query($con, "INSERT INTO inkaso 
      (id_proposal, tanggal_inkaso, keperluan, anggaran, status, lpj, status_hapus) 
      VALUES ('$kode', CURDATE(), '$nama_proposal', '$anggaran', '-', NULL, '0')");
  } elseif ($pembayaran == 'transfer') {
    mysqli_query($con, "INSERT INTO transfer 
      (id_proposal, tanggal, keperluan, anggaran_proposal, status, lpj, status_hapus) 
      VALUES ('$kode', CURDATE(), '$nama_proposal', '$anggaran', '-', NULL, '0')");
  }
  
  header("Location: index8551.php");
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Setujui</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <style type="text/css">
    .navbar-default {
        background-color: #3b5998;
        font-size: 18px;
        color: #ffffff;
    }
    </style>
</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <h4>Sistem Informasi Proposal</h4>
            </div>
            <div class="collapse navbar-collapse" id="myNavbar">

            </div>
        </div>
    </nav>
    <!-- /.navbar -->

    <div class="container">
        <div class="row">
            <div class="row">
                <h3>Setujui Proposal</h3>
            </div>
            <form method="POST" action="acc.php">

                <div class="form-group">
                    <label for="inputLName">Silahkan Isi Metode Pembayaran</label>
                    <select class="form-control" required="required" id="pembayaran" name="pembayaran">
                        <option value="">Pilih Metode Pembayaran</option>
                        <option value="kasbon">Kasbon</option>
                        <option value="inkaso">Inkaso</option>
                    </select>
                    <span class="help-block"></span>
                </div>


                <input type="hidden" name="kode" value="<?php echo $kode; ?>" />
                <p class="bg-success" style="padding: 10px;">Apakah anda yakin ingin menyetujui dan melanjutkan proposal
                    ini ?</p>
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Ya</button>
                    <a class="btn btn btn-default" href="index8551.php">Tidak</a>
                </div>
            </form>

        </div> <!-- /row -->
    </div>

</body>

</html>