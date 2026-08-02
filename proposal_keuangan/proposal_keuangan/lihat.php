
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>SI Proposal Keuangan</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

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
      <h4><a href="" style='color:white;'target="_blank"></a></h4>Sistem Informasi Proposal Keuangan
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
<br>
<div class="container">
	<div class="btn-toolbar">
        <a class="btn btn-success" href="index8551.php"><i class="icon-plus"></i>Kembali</a>
        &nbsp&nbsp
        <h2 style="text-align:center">Data Seluruh Proposal</h2>
	</div>
</div>
<br>
<br>
	
<div class="container">
	<div class ="row">
		<div class="col-md-12">
			<table class="table table-striped table-bordered table-hover">
			    <thead class="thead-dark" style="position: sticky;top: 0">
				<tr>
					
					<th style="width: 8%">Kode Proposal</th>
					<th style="width: 30%">Nama Proposal</th>
					<th style="width: 5%">Tanggal Pembuatan</th>
					<th class="text-center" style="width: 5%">Jenjang</th>
                    <th class="text-center" style="width: 5%">Opsi</th>
                    <th class="text-center" style="width: 5%">Pendidikan</th>
                    <th class="text-center" style="width: 5%">SDM</th>
                    <th class="text-center" style="width: 5%">Sarpra</th>
                    <th class="text-center" style="width: 5%">Kesiswaan</th>
                    <th class="text-center" style="width: 5%">Humas</th>
                    <th class="text-center" style="width: 5%">Negosiator</th>
                    <th class="text-center" style="width: 5%">Keuangan</th>
                    <th class="text-center" style="width: 5%">Metode Pembayaran</th>
				</tr>
				</thead>
				<tbody>   
				<?php
					include 'connection.php';
					$query  = "select * from proposal where kepsek = 'acc' and sarpra != 'menunggu' and pendidikan != 'menunggu' and sdm != 'menunggu' and kesiswaan != 'menunggu' and humas != 'menunggu' and negosiator != 'menunggu' and sarpra != 'revisi' and pendidikan != 'revisi' and sdm != 'revisi' and kesiswaan != 'revisi' and humas != 'revisi' and negosiator != 'revisi' order by tanggal desc";
					$res    = mysqli_query($con,$query);
					while($row=mysqli_fetch_array($res)){
						echo '<tr>';
						
						echo '<td>'. $row['kode'] . '</td>';
						echo '<td>'. $row['nama_proposal'] . '</td>';
                        echo '<td align="center">'. $row['tanggal'] . '</td>';
						echo '<td align="center">'. $row['jenjang'] . '</td>';
						echo '<td><a class="btn btn-xs btn-info" href="read_all.php?kode='. $row['kode'] . '">Rincian</a>&nbsp;
							  </td>';
                        
                        echo '<td align="center">'. $row['pendidikan'] . '</td>';
                        echo '<td align="center">'. $row['sdm'] . '</td>';
                        echo '<td align="center">'. $row['sarpra'] . '</td>';
                        echo '<td align="center">'. $row['kesiswaan'] . '</td>';
                        echo '<td align="center">'. $row['humas'] . '</td>';
                        echo '<td align="center">'. $row['negosiator'] . '</td>';
                        echo '<td align="center">'. $row['keuangan'] . '</td>';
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
