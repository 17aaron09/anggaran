<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}

?>

<?php 
    if ( !empty($_POST)) {
        require 'connection.php';
        
        $kode = null;
    if(!empty($_GET['kode']))
    {
        $kode = $_GET['kode'];
    }
        
        // validation errors
        $namaError           = null;
        $kode_anggaranError  = null;
        $jumlahError         = null;
        
        // post values
        //$kode  = $_POST['kode'];
        $nama           = $_POST['nama'];
        $kode_anggaran  = $_POST['kode_anggaran'];
        $jumlah         = $_POST['jumlah'];
        
        // validate input
        $valid = true;
        if(empty($nama)) {
            $namaError = 'Silahkan Isi Nama Barang / Jasa';
            $valid = false;
        }
        
        if(empty($jumlah)) {
            $jumlahError = 'Silahkan Isi Spesifikasi Barang';
            $valid = false;
        }
        
        
        
        
        // insert data
        if ($valid) {
            
            mysqli_query($con,"INSERT INTO sumber Values(concat('$kode',SUBSTRING('$nama', 1, 2),SUBSTRING('$jumlah', 1, 2)),'$kode','$nama','$kode_anggaran','$jumlah')");
			header("Location: read.php?kode=$kode");
			
			
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Input Sumber Pemasukan</title>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	
	<style type="text/css">
	.navbar-default {
		background-color: #3b5998;
		font-size:18px;
		color:#ffffff;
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
      <h4><a href="" style='color:white;'target="_blank">Sistem Informasi Proposal</a></h4>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      
    </div>
  </div>
</nav>
<!-- /.navbar -->
<div class="container">
        <div class="row">
		<div class="col-sm-5 col-sm-offset-3"><h3>Masukkan Sumber Pemasukan</h3>
        <form method="POST" action="">
			
			<div class="form-group ">
				<label for="nama">Nama Sumber Pemasukan</label>
				<input type="text" class="form-control" required="required" id="nama" name="nama" placeholder="Nama Sumber Pemasukan">
        		<span class="help-block"></span>
			</div>
			
			<div class="form-group ">
				<label for="kode_anggaran">Kode (jika ada)</label>
				<input type="text" class="form-control" id="kode_anggaran" name="kode_anggaran" placeholder="Silahkan isi Kode (jika ada)">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="jumlah">Nominal</label>
				<input type="text" class="form-control" required="required" id="jumlah" name="jumlah" placeholder="Isikan Nominal">
        		<span class="help-block"></span>
			</div>
    
			<div class="form-actions">
					<button type="submit" class="btn btn-success">Buat</button>
					<a class="btn btn btn-default" href="index7614.php">Kembali</a>
                    <br>
                    <br>
			</div>
		</form>
        </div></div>        
    <!-- /row -->
</div>
</body>
</html>
