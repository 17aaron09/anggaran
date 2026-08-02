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
        header("Location: index7843.php");
    } 
    if ( !empty($_POST))
    {
        
        // Delete Data
        $kode = $_POST['kode'];
       
        $query = "update proposal set kepsek = 'acc' where kode = '$kode' ";
		mysqli_query($con,$query);
        header("Location: index7843.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Setujui </title>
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
<nav class="navbar navbar-light" style="background-color: #02ab2c;">
  <div class="container">
    <H4 style="color:white;">Sistem Informasi Proposal</H4>
    </div>
  
</nav>
<!-- /.navbar -->

<div class="container">
    <div class="row">
        <div class="row">
            <h3>Setujui Proposal</h3>
        </div>
		<form method="POST" action="acc.php">
			<input type="hidden" name="kode" value="<?php echo $kode;?>" />
			<p class="bg-success" style="padding: 10px;">Apakah anda yakin ingin menyetujui dan melanjutkan proposal ini ?</p>
			<div class="form-actions">
				<button type="submit" class="btn btn-success">Ya</button>
				<a class="btn btn btn-default" href="index7843.php">Tidak</a>
			</div>
		</form>
                
    </div> <!-- /row -->
</div> 

</body>
</html>
