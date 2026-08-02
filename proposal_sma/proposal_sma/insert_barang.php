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
        $nama_barangError    = null;
        $spesifikasiError    = null;
        $volError            = null;
        $satuanError         = null;
        $hargasuplier1Error  = null;
        $hargasuplier2Error  = null;
        $hargasuplier3Error  = null;
        $hargasuplier4Error  = null;
        
        // post values
        //$kode  = $_POST['kode'];
        $nama_barang      = $_POST['nama_barang'];
        $spesifikasi      = $_POST['spesifikasi'];
        $vol              = $_POST['vol'];
        $satuan           = $_POST['satuan'];
        $hargasuplier1    = $_POST['hargasuplier1'];
        $hargasuplier2    = $_POST['hargasuplier2'];
        $hargasuplier3    = $_POST['hargasuplier3'];
        $hargasuplier4    = $_POST['hargasuplier4'];
        
        // validate input
        $valid = true;
        if(empty($nama_barang)) {
            $nama_barangError = 'Silahkan Isi Nama Barang / Jasa';
            $valid = false;
        }
        
        if(empty($spesifikasi)) {
            $spesifikasiError = 'Silahkan Isi Spesifikasi Barang';
            $valid = false;
        }
        
        if(empty($vol)) {
            $volError = 'Silahkan Isi Nama Suplier 1';
            $valid = false;
        }
        
        if(empty($satuan)) {
            $satuanError = 'Silahkan Isi Harga Suplier 1';
            $valid = false;
        }
        
        if(empty($hargasuplier1)) {
            $hargasuplier1Error = 'Silahkan Isi Nama Suplier 2';
            $valid = false;
        }
        
        if(empty($hargasuplier2)) {
            $$hargasuplier2Error = 'Silahkan Isi Harga Suplier 2';
            $valid = false;
        }
        
        if(empty($hargasuplier3)) {
            $hargasuplier3Error = 'Silahkan Isi Nama Suplier 3';
            $valid = false;
        }
        
        if(empty($hargasuplier4)) {
            $hargasuplier4Error = 'Silahkan Isi Harga Suplier 3';
            $valid = false;
        }
        
        
        // insert data
        if ($valid) {
            
           $query = "INSERT INTO barang Values('$kode',concat('$kode',SUBSTRING('$nama_barang', 1, 3),SUBSTRING('$spesifikasi', 1, 3)),'$nama_barang','$spesifikasi','$vol','$satuan','$hargasuplier1','$hargasuplier2','$hargasuplier3','$hargasuplier4','','','','','','','','')";
            
            $query1 = "Delete from barang where kode_barang = concat('$kode',SUBSTRING('$nama_barang', 1, 3),SUBSTRING('$spesifikasi', 1, 3)) and kode IN (select kode from proposal where sarpra = 'setujui') ";
            
            mysqli_query($con,$query);
            mysqli_query($con,$query1);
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
	<title>Input Barang</title>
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
		<div class="col-sm-5 col-sm-offset-3"><h3>Tambah Data Barang</h3>
        <form method="POST" action="">
			
			<div class="form-group ">
				<label for="inputnamabarang">Nama Barang</label>
				<input type="text" class="form-control" required="required" id="nama_barang" name="nama_barang" placeholder="Nama Barang">
        		<span class="help-block"></span>
			</div>
			
			<div class="form-group ">
				<label for="spesifikasi">Spesifikasi</label>
				<input type="text" class="form-control" required="required" id="spesifikasi" name="spesifikasi" placeholder="Spesifikasi">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="vol">Volume Barang</label>
				<input type="text" class="form-control" required="required" id="vol" name="vol" placeholder="Volume Barang">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="satuan">Satuan</label>
				<input type="text" class="form-control" required="required" id="satuan" name="satuan" placeholder="Satuan Barang">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="hargasuplier1">Harga Suplier 1</label>
				<input type="text" class="form-control" required="required" id="hargasuplier1" name="hargasuplier1" placeholder="Harga Suplier 1">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="hargasuplier2">Harga Suplier 2</label>
				<input type="text" class="form-control" required="required" id="hargasuplier2" name="hargasuplier2" placeholder="Harga Suplier 2">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="hargasuplier3">Harga Suplier 3</label>
				<input type="text" class="form-control" required="required" id="hargasuplier3" name="hargasuplier3" placeholder="Harga Suplier 3">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="$hargasuplier4">Harga Suplier 4</label>
				<input type="text" class="form-control" id="$hargasuplier4" name="hargasuplier4" placeholder="Harga Suplier 4" value="000">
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
