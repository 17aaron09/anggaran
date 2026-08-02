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
        $satuanError         = null;
        $jumlahError         = null;
        $totalError          = null;
        
        // post values
        //$kode  = $_POST['kode'];
        $nama           = $_POST['nama'];
        $satuan         = $_POST['satuan'];
        $jumlah         = $_POST['jumlah'];
        $total          = $_POST['total'];
        
        // validate input
        $valid = true;
        if(empty($nama)) {
            $namaError = 'Silahkan Isi Nama Barang / Jasa';
            $valid = false;
        }      
        
        
        // insert data
        if ($valid) {
            
            mysqli_query($con,"INSERT INTO nonbarang Values('$kode',concat('$kode',SUBSTRING('$nama', 1, 2),SUBSTRING('$total', 1, 2)),'$nama','$satuan','$jumlah','$total','','','','','','')");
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
	<title>Input Pengeluaran</title>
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
		<div class="col-sm-5 col-sm-offset-3"><h3>Masukkan data Pengeluaran</h3>
        <form method="POST" action="">
			
			<div class="form-group ">
				<label for="nama">Nama Pengeluaran</label>
				<input type="text" class="form-control" required="required" id="nama" name="nama" placeholder="Nama Pengeluaran">
        		<span class="help-block"></span>
			</div>
			
			<div class="form-group ">
				<label for="satuan">Harga Satuan</label>
				<input type="text" class="form-control" id="satuan" name="satuan" placeholder="Silahkan isi Harga Satuan">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="jumlah">Jumlah</label>
				<input type="text" class="form-control" required="required" id="jumlah" name="jumlah" placeholder="Isikan Jumlah">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="total">total</label>
				<input type="text" class="form-control" required="required" id="total" name="total" placeholder="Isikan Total">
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
