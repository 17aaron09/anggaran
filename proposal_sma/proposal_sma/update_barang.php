<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}

?>

<?php 
    require 'connection.php';
    $kode = null;
    if(!empty($_GET['kode']))
    {
        $kode = $_GET['kode'];
    }
    if($kode == null)
    {
        header("Location: index7614.php");
    }
	if ( !empty($_POST))
    {
              
        // post values
        //$kode  = $_POST['kode'];
        //$jenjang = $_POST['jenjang'];
        $nama_barang      = $_POST['nama_barang'];
        $spesifikasi      = $_POST['spesifikasi'];
        $volume           = $_POST['volume'];
        $satuan           = $_POST['satuan'];
        $suplier1         = $_POST['suplier1'];
        $suplier2         = $_POST['suplier2'];
        $suplier3         = $_POST['suplier3'];
        $suplier4         = $_POST['suplier4'];
        
		// Update data
        $query = "Update barang set nama_barang='$nama_barang',spesifikasi='$spesifikasi',volume='$volume',satuan='$satuan',suplier1='$suplier1',suplier2='$suplier2',suplier3='$suplier3',suplier4='$suplier4' where kode_barang = '$kode' ";
        mysqli_query($con,$query);
		 header("Location: index7614.php");
    }
	else
	{
		
		$query = "SELECT * FROM barang where kode_barang = '$kode' ";
		$res    = mysqli_query($con,$query);
		
		$data=mysqli_fetch_array($res);
		
		//$kode  = $data['kode'];
        //$jenjang = $data['jenjang'];
        $nama_barang      = $data['nama_barang'];
        $spesifikasi      = $data['spesifikasi'];
        $volume           = $data['volume'];
        $satuan           = $data['satuan'];
        $suplier1         = $data['suplier1'];
        $suplier2         = $data['suplier2'];
        $suplier3         = $data['suplier3'];
        $suplier4         = $data['suplier4'];
        
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Edit Barang</title>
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
      <h4><a href="https://ekonyontek23.blogspot.com" style='color:white;'target="_blank">Sistem Informasi Nusaputera</a></h4>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      
    </div>
  </div>
</nav>
<!-- /.navbar -->

<div class="container">
    <div class="row">
        <div class="row">
            <h3>Edit Barang</h3>
        </div>
            
        <form method="POST" action="update_barang.php?kode=<?php echo $kode;?>">
		<div class="col-sm-5 col-sm-offset-3">
			<div class="form-group">
				<label for="nama_barang">Nama Barang</label>
				<input type="text" class="form-control" required="required" id="nama_barang" value="<?php echo !empty($nama_barang)?$nama_barang:'';?>" name="nama_barang" placeholder="Nama Barang">
				<span class="help-block"></span>
			</div>
			
			<div class="form-group">
				<label for="spesifikasi">Spesifikasi</label>
				<input type="text" class="form-control" required="required" id="spesifikasi" value="<?php echo !empty($spesifikasi)?$spesifikasi:'';?>" name="spesifikasi" placeholder="Spesifikasi">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="volume">Volume</label>
				<input type="text" class="form-control" required="required" id="volume" value="<?php echo !empty($volume)?$volume:'';?>" name="volume" placeholder="Volume">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="satuan">Satuan</label>
				<input type="text" class="form-control" required="required" id="satuan" value="<?php echo !empty($satuan)?$satuan:'';?>" name="satuan" placeholder="satuan">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="suplier1">Harga Suplier 1</label>
				<input type="text" class="form-control" required="required" id="suplier1" value="<?php echo !empty($suplier1)?$suplier1:'';?>" name="suplier1" placeholder="Harga Suplier 1">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="suplier2">Harga Suplier 2</label>
				<input type="text" class="form-control" required="required" id="suplier2" value="<?php echo !empty($suplier2)?$suplier2:'';?>" name="suplier2" placeholder="Harga Suplier 2">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="suplier3">Harga Suplier 3</label>
				<input type="text" class="form-control" required="required" id="suplier3" value="<?php echo !empty($suplier3)?$suplier3:'';?>" name="suplier3" placeholder="Harga Suplier 3">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="suplier4">Harga Suplier 4</label>
				<input type="text" class="form-control" id="suplier4" value="<?php echo !empty($suplier4)?$suplier4:'';?>" name="suplier4" placeholder="Harga Suplier 4">
				<span class="help-block"></span>
			</div>
    
			<div class="form-actions">
					<button type="submit" class="btn btn-success">Update</button>
					<a class="btn btn btn-default" href="index7614.php">Kembali</a>
                    <br>
                    <br>
			</div>
            <br>
		</form>
		</div>
                
    </div> <!-- /row -->
</div> <!-- /container -->

</body>
</html>
