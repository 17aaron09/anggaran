<?php 
    require 'connection.php';
    $kode = null;
    if(!empty($_GET['kode']))
    {
        $kode = $_GET['kode'];
    }
    if($kode == null)
    {
        header("Location: index8551.php");
    }
	if ( !empty($_POST))
    {
              
        // post values
        //$kode  = $_POST['kode'];
        //$jenjang = $_POST['jenjang'];
        $nama            = $_POST['nama'];
        $satuan          = $_POST['satuan'];
        $jumlah          = $_POST['jumlah'];
        $total           = $_POST['total'];
        $nama_editor     = $_POST['nama_editor'];
        $harga_editor    = $_POST['harga_editor'];
        $jumlah_editor   = $_POST['jumlah_editor'];
        
        
		// Update data
        $query = "Update nonbarang set nama_fix='$nama',harga_fix='$satuan',jumlah_fix='$jumlah',total='$total',jumlah_editor='$jumlah_editor',nama_editor='$nama_editor',harga_editor='$harga_editor' where kode = '$kode' ";
        mysqli_query($con,$query);
		 header("Location: index8551.php");
    }
	else
	{
		
		$query = "SELECT * FROM nonbarang where kode = '$kode' ";
		$res    = mysqli_query($con,$query);
		
		$data=mysqli_fetch_array($res);
		
		//$kode  = $data['kode'];
        //$jenjang = $data['jenjang'];
        $nama           = $data['nama'];
        $satuan         = $data['satuan'];
        $jumlah         = $data['jumlah'];
        $total          = $data['total'];
        $nama_fix       = $data['nama_fix'];
        $nama_editor    = $data['nama_editor'];
        $harga_fix      = $data['harga_fix'];
        $harga_editor   = $data['harga_editor'];
        $jumlah_fix     = $data['jumlah_fix'];
        $jumlah_editor  = $data['jumlah_editor'];
        
        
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
				<input type="text" class="form-control"  id="nama" value="<?php echo !empty($nama)?$nama:'';?>" name="nama" placeholder="Nama Pengeluaran">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="nama">Editor</label>
				<input type="text" class="form-control"  id="nama_editor" value="<?php echo !empty($nama_editor)?$nama_editor:'';?>" name="nama_editor" placeholder="">
				<span class="help-block"></span>
			</div>
            <br><br>
            <div class="form-group">
				<label for="satuan">Harga Satuan</label>
				<input type="text" class="form-control" required="required" id="satuan" value="<?php echo !empty($satuan)?$satuan:'';?>" name="satuan" placeholder="Silahkan isi Harga Satuan">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="nama">Editor</label>
				<input type="text" class="form-control"  id="harga_editor" value="<?php echo !empty($harga_editor)?$harga_editor:'';?>" name="harga_editor" placeholder="">
				<span class="help-block"></span>
			</div>
            <br><br>
            <div class="form-group">
				<label for="jumlah">Jumlah</label>
				<input type="text" class="form-control" required="required" id="jumlah" value="<?php echo !empty($jumlah)?$jumlah:'';?>" name="jumlah" placeholder="Isikan Jumlah">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="nama">Editor</label>
				<input type="text" class="form-control"  id="jumlah_editor" value="<?php echo !empty($jumlah_editor)?$jumlah_editor:'';?>" name="jumlah_editor" placeholder="">
				<span class="help-block"></span>
			</div>
            
            <div class="form-group">
				<label for="total">Total</label>
				<input type="text" class="form-control" id="total" value="<?php echo !empty($total)?$total:'';?>" name="total" placeholder="Total Pengeluaran">
				<span class="help-block"></span>
			</div>
    
			<div class="form-actions">
				<button type="submit" class="btn btn-primary">Update</button>
				<a class="btn btn btn-default" href="index8551.php">Back</a>
			</div>
            <br>
		</form>
		</div>
                
    </div> <!-- /row -->
</div> <!-- /container -->

</body>
</html>
