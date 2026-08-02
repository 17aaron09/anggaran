<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}

?>

<?php
	require 'connection.php';
    $kode= null;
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
        
        // Delete Data
        $kode = $_POST['kode'];
       
        $query = "Delete from proposal where kode = '$kode' and keuangan = 'menunggu' ";
        $query1 = "Delete from barang where kode = '$kode' and keuangan = 'menunggu' ";
		mysqli_query($con,$query);
        mysqli_query($con,$query1);
        header("Location: index7614.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Tutorial Boostrap </title>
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
            <h3>Hapus Proposal</h3>
        </div>
		<form method="POST" action="delete.php">
			<input type="hidden" name="kode" value="<?php echo $kode;?>" />
			<p class="bg-danger" style="padding: 10px;">Apakah anda yakin ingin menghapus proposal ini ?</p>
			<div class="form-actions">
				<button type="submit" class="btn btn-danger">Ya</button>
				<a class="btn btn btn-default" href="index7614.php">Tidak</a>
			</div>
		</form>
                
    </div> <!-- /row -->
</div> 

</body>
</html>
