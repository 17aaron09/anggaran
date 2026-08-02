<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}

?>


<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>SI Proposal</title>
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
      <h4><a href="https://ekonyontek23.blogspot.com" style='color:white;'target="_blank"></a></h4>SIstem Informasi Proposal
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      
    </div>
  </div>
</nav>

<!-- /.navbar -->

<!--
<div class="container">
	<div class="jumbotron">
		<h3>Tutorial Bootstrap</h3>      
		<p>Create, Read, Update and Delete Data from Database</p>      
	</div>
</div>
-->	
<div class="container">
	<div class="btn-toolbar">
		<a class="btn btn-primary" href="insert.php"><i class="icon-plus"></i> Input Proposal</a>
        <a href="logout.php" type="button" class="btn btn-danger mb-3"><i class="fa fa-arrow-left"></i> Log Out</a>
		<div class="btn-group"> </div>
	</div>
</div>
<br>
<br>
	
<div class="container">
	<div class ="row">
		<div class="col-xl-12">
			<table class="table table-striped table-bordered table-hover">
				<tr>
					
					<th>Kode Proposal</th>
					<th style="width: 40%">Nama Proposal</th>
					<th style="width: 5%">Tanggal Pembuatan</th>
					<th class="text-center" style="width: 5%">Jenjang</th>
                    <th class="text-center" style="width: 18%">Opsi</th>
                    <th class="text-center" style="width: 5%">Status</th>
                    <th class="text-center" style="width: 5%">Metode Pembayaran</th>
				</tr>
				<tbody>   
				<?php
					include 'connection.php';
					$query  = "select * from proposal where jenjang = 'SMA' order by tanggal desc";
					$res    = mysqli_query($con,$query);
					while($row=mysqli_fetch_array($res)){
						echo '<tr>';
						
						echo '<td>'. $row['kode'] . '</td>';
						echo '<td>'. $row['nama_proposal'] . '</td>';
                        echo '<td align="center">'. $row['tanggal'] . '</td>';
						echo '<td align="center">'. $row['jenjang'] . '</td>';
						echo '<td><a class="btn btn-xs btn-info" href="read.php?kode='. $row['kode'] . '">Rincian</a>&nbsp;
								  <a class="btn btn-xs btn-primary" href="update.php?kode='. $row['kode'] . '">Ubah data</a>
								  <a class="btn btn-xs btn-danger" href="delete.php?kode='. $row['kode'] . '">Hapus</a>
							  </td>';
                        
                        echo '<td align="center">'. $row['status'] . '</td>';
                        echo '<td align="center">'. $row['bayar'] . '</td>';
                        
                        
						echo '</tr>';
					}
				?>
		 		</tbody>
			</table>
		</div> 
	</div>
	
</div>


  






    
</body>
</html>
