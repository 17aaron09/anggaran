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
        $suplier1Error  = null;
        $suplier2Error  = null;
        $suplier3Error  = null;
        $suplier4Error  = null;
        
        
        // post values
        //$kode  = $_POST['kode'];
        $suplier1    = $_POST['suplier1'];
        $suplier2    = $_POST['suplier2'];
        $suplier3    = $_POST['suplier3'];
        $suplier4    = $_POST['suplier4'];
        $tlp1        = $_POST['tlp1'];
        $tlp2        = $_POST['tlp2'];
        $tlp3        = $_POST['tlp3'];
        $tlp4        = $_POST['tlp4'];
        $lokasi1     = $_POST['lokasi1'];
        $lokasi2     = $_POST['lokasi2'];
        $lokasi3     = $_POST['lokasi3'];
        $lokasi4     = $_POST['lokasi4'];
        
        // validate input
        $valid = true;
        if(empty($suplier1)) {
            $suplier1Error = 'Silahkan Isi Nama dan Kontak Suplier 1';
            $valid = false;
        }
        
        if(empty($suplier2)) {
            $suplier2Error = 'Silahkan Isi Nama dan Kontak Suplier 2';
            $valid = false;
        }
        
        if(empty($suplier3)) {
            $suplier3Error = 'Silahkan Isi Nama dan Kontak Suplier 3';
            $valid = false;
        }
        
        // insert data
        if ($valid) {
            
            mysqli_query($con,"UPDATE proposal SET sup1 = '$suplier1', sup2 = '$suplier2', sup3 = '$suplier3', sup4 = '$suplier4', tlp1 = '$tlp1', tlp2 = '$tlp2', tlp3 = '$tlp3', tlp4 = '$tlp4', lokasi1 = '$lokasi1', lokasi2 = '$lokasi2', lokasi3 = '$lokasi3', lokasi4 = '$lokasi4' WHERE kode = '$kode' and humas != 'setujui' ");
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
	<title>Input Suplier</title>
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
		<div class="col-sm-5 col-sm-offset-3"><h3>Input Suplier</h3>
        <form method="POST" action="">
            
            <div class="form-group ">
				<label for="suplier1">Nama Suplier 1</label>
				<input type="text" class="form-control" required="required" id="suplier1" name="suplier1" placeholder="Nama Suplier 1">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="tlp1">Kontak Suplier 1</label>
				<input type="text" class="form-control" required="required" id="tlp1" name="tlp1" placeholder="Nomor Telfon Suplier 1">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="lokasi1">Lokasi suplier 1</label>
				<input type="text" class="form-control" required="required" id="lokasi1" name="lokasi1" placeholder="Alamat Suplier 1">
        		<span class="help-block"></span>
			</div>
            
            <br><br>
            
            <div class="form-group ">
				<label for="suplier2">Nama Suplier 2</label>
				<input type="text" class="form-control" required="required" id="suplier2" name="suplier2" placeholder="Nama Suplier 2">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="tlp2">Kontak Suplier 2</label>
				<input type="text" class="form-control" required="required" id="tlp2" name="tlp2" placeholder="Nomor Telfon Suplier 2">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="lokasi2">Lokasi suplier 2</label>
				<input type="text" class="form-control" required="required" id="lokasi2" name="lokasi2" placeholder="Alamat Suplier 2">
        		<span class="help-block"></span>
			</div>
            
            <br><br>
            
            <div class="form-group ">
				<label for="suplier3">Nama Suplier 3</label>
				<input type="text" class="form-control" required="required" id="suplier3" name="suplier3" placeholder="Nama Suplier 3">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="tlp3">Kontak Suplier 3</label>
				<input type="text" class="form-control" required="required" id="tlp3" name="tlp3" placeholder="Nomor Telfon Suplier 3">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="lokasi3">Lokasi suplier 3</label>
				<input type="text" class="form-control" required="required" id="lokasi3" name="lokasi3" placeholder="Alamat Suplier 3">
        		<span class="help-block"></span>
			</div>
            
            <br><br>
            
            <div class="form-group ">
				<label for="$suplier4">Nama Suplier 4</label>
				<input type="text" class="form-control" id="$suplier4" name="suplier4" placeholder="Nama Suplier (Kontak)">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="tlp4">Kontak Suplier 4</label>
				<input type="text" class="form-control" id="tlp4" name="tlp4" placeholder="Nomor Telfon Suplier 4">
        		<span class="help-block"></span>
			</div>
            
            <div class="form-group ">
				<label for="lokasi4">Lokasi suplier 4</label>
				<input type="text" class="form-control" id="lokasi4" name="lokasi4" placeholder="Alamat Suplier 4">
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
