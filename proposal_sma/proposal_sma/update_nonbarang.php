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
        $nama        = $_POST['nama'];
        $satuan      = $_POST['satuan'];
        $jumlah      = $_POST['jumlah'];
        $total       = $_POST['total'];
        
        
		// Update data
        $query = "Update nonbarang set nama='$nama',satuan='$satuan',jumlah='$jumlah',total='$total' where kode = '$kode' ";
        mysqli_query($con,$query);
		 header("Location: index7614.php");
    }
	else
	{
		
		$query = "SELECT * FROM nonbarang where kode = '$kode' ";
		$res    = mysqli_query($con,$query);
		
		$data=mysqli_fetch_array($res);
		
		//$kode  = $data['kode'];
        //$jenjang = $data['jenjang'];
        $nama        = $data['nama'];
        $satuan      = $data['satuan'];
        $jumlah      = $data['jumlah'];
        $total       = $data['total'];
        
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Edit Pengeluaran</title>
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
            <h3>Edit Pengeluaran</h3>
        </div>
            
        <form method="POST" action="update_nonbarang.php?kode=<?php echo $kode;?>">
		<div class="col-sm-5 col-sm-offset-3">
			<div class="form-group">
				<label for="nama">Nama Pengeluaran</label>
				<input type="text" class="form-control" required="required" id="nama" value="<?php echo !empty($nama)?$nama:'';?>" name="nama" placeholder="Nama Proposal">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="satuan">Harga Satuan</label>
				<input type="text" class="form-control" required="required" id="satuan" value="<?php echo !empty($satuan)?$satuan:'';?>" name="satuan" placeholder="Silahkan isi Harga Satuan">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="jumlah">Jumlah</label>
				<input type="text" class="form-control" required="required" id="jumlah" value="<?php echo !empty($jumlah)?$jumlah:'';?>" name="jumlah" placeholder="Isikan Jumlah">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="total">Total</label>
				<input type="text" class="form-control" id="total" value="<?php echo !empty($total)?$total:'';?>" name="total" placeholder="Total Pengeluaran">
				<span class="help-block"></span>
			</div>
    
			<div class="form-actions">
				<button type="submit" class="btn btn-primary">Update</button>
				<a class="btn btn btn-default" href="index7614.php">Back</a>
			</div>
            <br>
		</form>
		</div>
                
    </div> <!-- /row -->
</div> <!-- /container -->

</body>
</html>
