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
if (!empty($_GET['kode'])) {
	$kode = $_GET['kode'];
}
if ($kode == null) {
	header("Location: index7614.php");
} else {
	// read data

	$query = "SELECT * FROM barang where kode = '$kode'";
	$res    = mysqli_query($con, $query);

	//$data=mysqli_fetch_array($res);


}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="tutorial-boostrap-merubaha-warna">
	<meta name="author" content="ilmu-detil.blogspot.com">
	<title>Lihat Data</title>
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<script src="assets/js/bootstrap.min.js"></script>

	<style type="text/css">
		.navbar-default {
			background-color: #3b5998;
			font-size: 18px;
			color: #ffffff;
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
				<h4>Inputkan Data Kebutuhan</h4>
			</div>
			<div class="collapse navbar-collapse" id="myNavbar">

			</div>
		</div>
	</nav>
	<!-- /.navbar -->

	<div class="container">

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th>NAMA PROPOSAL</th>
						<th style="width: 25%">TANGGAL</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select nama_proposal,tanggal from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['nama_proposal'] . '</td>';
							echo '<td>' . $row['tanggal'] . '</td>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th>LATAR BELAKANG</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select latar_belakang from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['latar_belakang'] . '</td>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th>TUJUAN</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select tujuan from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['tujuan'] . '</td>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th>SUMBER ANGGARAN</th>
						<th style="width: 25%">KODE POS ANGGARAN (jika ada)</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select pos_anggaran, kode_pos_anggaran from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['pos_anggaran'] . '</td>';
							echo '<td>' . $row['kode_pos_anggaran'] . '</td>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<hr style="height:2px;border-width:0;color:gray;background-color:gray">

		<h3 class="text-center">Proposal Pembelian Barang</h3>
		<br>

		<div class="btn-toolbar">
			<a class="btn btn-primary" href="insert_suplier.php?kode=<?= $kode ?>"><i class="icon-plus"></i> Input / Edit Suplier</a>
			<a class="btn btn-primary" href="https://docs.google.com/spreadsheets/d/1Nwpir2_q7GMIAau_dY3BQWTW__ZlyBeWkWNqvgbUZcQ/edit#gid=0" target="_blank"><i class="icon-plus"></i> E Katalog Suplier</a>

			<div class="btn-group"> </div>
			<br><br>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 20%" class="text-center">Nama Suplier</th>
						<th style="width: 20%" class="text-center">Kontak</th>
						<th style="width: 60%" class="text-center">Lokasi</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select sup1,tlp1,lokasi1 from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['sup1'] . '</td>';
							echo '<td>' . $row['tlp1'] . '</td>';
							echo '<td>' . $row['lokasi1'] . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">

			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">

					<tbody>
						<?php
						include 'connection.php';
						$query  = "select sup2,tlp2,lokasi2 from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td style="width:20%">' . $row['sup2'] . '</td>';
							echo '<td style="width:20%">' . $row['tlp2'] . '</td>';
							echo '<td style="width:60%">' . $row['lokasi2'] . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">

					<tbody>
						<?php
						include 'connection.php';
						$query  = "select sup3,tlp3,lokasi3 from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td style="width:20%">' . $row['sup3'] . '</td>';
							echo '<td style="width:20%">' . $row['tlp3'] . '</td>';
							echo '<td style="width:60%">' . $row['lokasi3'] . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">

					<tbody>
						<?php
						include 'connection.php';
						$query  = "select sup4,tlp4,lokasi4 from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td style="width:20%">' . $row['sup4'] . '</td>';
							echo '<td style="width:20%">' . $row['tlp4'] . '</td>';
							echo '<td style="width:60%">' . $row['lokasi4'] . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>
		<br><br>


		<div class="btn-toolbar">
			<a class="btn btn-primary" href="insert_barang.php?kode=<?= $kode ?>"><i class="icon-plus"></i> Input Barang</a>
			<div class="btn-group"> </div>
			<br><br>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 10%" class="text-center">Nama Barang</th>
						<th class="text-center" style="display:none">kode</th>
						<th class="text-center">Spesifikasi</th>
						<th style="width: 3%" class="text-center">vol</th>
						<th style="width: 5%" class="text-center">Satuan</th>
						<th style="width: 10%" class="text-center">Harga Suplier 1</th>
						<th style="width: 10%" class="text-center">Harga Suplier 2</th>
						<th style="width: 10%" class="text-center">Harga Suplier 3</th>
						<th style="width: 10%" class="text-center">Harga Suplier 4</th>
						<th style="width: 9%" class="text-center">Tools</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "SELECT * FROM barang WHERE kode = '$kode'";
						$res    = mysqli_query($con, $query);

						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['nama_barang'] . '</td>';
							echo '<td class="hide">' . $row['kode_barang'] . '</td>';
							echo '<td>' . $row['spesifikasi'] . '</td>';
							echo '<td align="center">' . $row['volume'] . '</td>';
							echo '<td align="center">' . $row['satuan'] . '</td>';

							// Safely format suplier values
							$suplier1 = is_numeric($row['suplier1']) ? $row['suplier1'] : 0;
							$suplier2 = is_numeric($row['suplier2']) ? $row['suplier2'] : 0;
							$suplier3 = is_numeric($row['suplier3']) ? $row['suplier3'] : 0;
							$suplier4 = is_numeric($row['suplier4']) ? $row['suplier4'] : 0;

							echo '<td>' . 'Rp. ' . number_format($suplier1) . '</td>';
							echo '<td>' . 'Rp. ' . number_format($suplier2) . '</td>';
							echo '<td>' . 'Rp. ' . number_format($suplier3) . '</td>';
							echo '<td>' . 'Rp. ' . number_format($suplier4) . '</td>';

							echo '<td>
              <a class="btn btn-xs btn-primary" href="update_barang.php?kode=' . $row['kode_barang'] . '">Edit</a>
              <a class="btn btn-xs btn-danger" href="delete_barang.php?kode=' . $row['kode_barang'] . '">Hapus</a>
          </td>';
							echo '</tr>';
						}
						?>

					</tbody>
				</table>
			</div>
		</div>


		<br><br>
		<h4 class="text-left"><kbd>Daftar Barang yang di acc</kbd></h4>
		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 10%" class="text-center">Nama Barang</th>
						<th class="text-center" style="display:none">kode</th>
						<th class="text-center">Spesifikasi</th>
						<th style="width: 3%" class="text-center">vol</th>
						<th style="width: 5%" class="text-center">Satuan</th>
						<th style="width: 8%" class="text-center">Suplier Terpilih</th>
						<th style="width: 10%" class="text-center">Harga fix</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select * from barang where kode = '$kode' and suplier_terpilih != ''";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['nama_barang'] . '</td>';
							echo '<td class="hide">' . $row['kode_barang'] . '</td>';
							echo '<td>' . $row['spesifikasi'] . '</td>';
							echo '<td align="center">' . $row['volume'] . '</td>';
							echo '<td align="center">' . $row['satuan'] . '</td>';
							echo '<td align="center">' . $row['suplier_terpilih'] . '</td>';
							echo '<td>' . 'Rp. ' . number_format($row['nominal']) . '</td>';

							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>




		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th>Harga Total Suplier Terpilih</th>

					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select sum(total) as total from barang WHERE kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . 'Rp. ' . number_format($row['total']) . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<hr style="height:2px;border-width:0;color:gray;background-color:gray">
		<h3 class="text-center">Proposal non Barang</h3>
		<br>

		<div class="btn-toolbar">
			<a class="btn btn-primary" href="insert_sumber.php?kode=<?= $kode ?>"><i class="icon-plus"></i> Input Pemasukan</a>
			<div class="btn-group"> </div>
			<br><br>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 50%">Nama Sumber</th>
						<th class="text-center" style="display:none">kode</th>
						<th>Kode (jika ada)</th>
						<th>Jumlah Nominal</th>
						<th class="text-center" style="width: 10%">Tools</th>
					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select * from sumber where kode_proposal = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['nama'] . '</td>';
							echo '<td class="hide">' . $row['kode'] . '</td>';
							echo '<td>' . $row['kode_anggaran'] . '</td>';
							echo '<td>' . 'Rp. ' . number_format($row['jumlah']) . '</td>';
							echo '<td>
								  <a class="btn btn-xs btn-primary" href="update_sumber.php?kode=' . $row['kode'] . '">Edit</a>
								  <a class="btn btn-xs btn-danger" href="delete_sumber.php?kode=' . $row['kode'] . '">Hapus</a>
							  </td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>


		<div class="btn-toolbar">
			<a class="btn btn-primary" href="insert_nonbarang.php?kode=<?= $kode ?>"><i class="icon-plus"></i> Input Pengeluaran</a>
			<div class="btn-group"> </div>
			<br><br>
		</div>

		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 50%">Nama Pengeluaran</th>
						<th class="text-center" style="display:none">kode</th>
						<th style="width: 15%">Harga Satuan</th>
						<th style="width: 10%" class="text-center">Jumlah</th>
						<th style="width: 15%">Harga Total</th>
						<th class="text-center" style="width: 10%">Tools</th>
					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select * from nonbarang where kode_proposal = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td>' . $row['nama'] . '</td>';
							echo '<td class="hide">' . $row['kode'] . '</td>';
							echo '<td>' . 'Rp. ' . number_format($row['satuan']) . '</td>';
							echo '<td align="center">' . $row['jumlah'] . '</td>';
							echo '<td>' . 'Rp. ' . number_format($row['total']) . '</td>';
							echo '<td>
								  <a class="btn btn-xs btn-primary" href="update_nonbarang.php?kode=' . $row['kode'] . '">Edit</a>
								  <a class="btn btn-xs btn-danger" href="delete_nonbarang.php?kode=' . $row['kode'] . '">Hapus</a>
							  </td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<hr style="height:2px;border-width:0;color:gray;background-color:gray">
		<h3 class="text-center">Lampiran</h3>

		<form class="form-inline" method="POST" action="upload.php?kode=<?= $kode ?>" enctype="multipart/form-data">
			<input class="form-control" type="file" name="upload" />
			<button type="submit" class="btn btn-success form-control" name="submit"><span class="glyphicon glyphicon-upload"></span> Upload</button>
		</form>

		<br /><br />
		<div class="form-group">

			<table id="example" class="display responsive nowrap" style="width:100%">
				<thead>
					<tr>
						<th style="width: 15%">Kode Proposal</th>
						<th>File Name</th>
						<th style="width: 15%">Tools</th>
					</tr>
				</thead>
				<tbody class="alert-success">
					<?php
					require 'config.php';
					$row = $conn->query("SELECT * FROM `file` where kode = '$kode'") or die(mysqli_error());
					while ($fetch = $row->fetch_array()) {
					?>
						<tr>
							<?php
							$name = explode('./../lampiran/', $fetch['file']);
							?>
							<td><?php echo $fetch['kode'] ?></td>
							<td><?php echo $fetch['name'] ?></td>
							<td><a href="download.php?file=<?php echo $name[1] ?>" class="btn btn-primary"><span class="glyphicon glyphicon-download"></span> Download</a></td>

						</tr>
					<?php
					}
					?>
				</tbody>
				<br>
			</table>

		</div>


		<hr style="height:2px;border-width:0;color:gray;background-color:gray">

		<h3 class="text-center">Pembuat Proposal</h3>
		<br>
		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 33%" class="text-center">Nama 1</th>
						<th style="width: 33%" class="text-center">Nama 2</th>
						<th style="width: 33%" class="text-center">Nama 3</th>
					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select concat(pic1,' - ',jabatan1) as satu,concat(pic2,' - ',jabatan2) as dua,concat(pic3,' - ',jabatan3) as tiga from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td align="center">' . $row['satu'] . '</td>';
							echo '<td align="center">' . $row['dua'] . '</td>';
							echo '<td align="center">' . $row['tiga'] . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>

		<hr style="height:2px;border-width:0;color:gray;background-color:gray">

		<h3 class="text-center">Catatan Revisi</h3>
		<br>
		<div class="row">
			<div class="col-md-13">
				<table class="table table-striped table-bordered table-hover">
					<tr>

						<th style="width: 100%" class="text-center">Catatan</th>
					</tr>
					<tbody>
						<?php
						include 'connection.php';
						$query  = "select catatan1 from proposal where kode = '$kode'";
						$res    = mysqli_query($con, $query);
						while ($row = mysqli_fetch_array($res)) {
							echo '<tr>';
							echo '<td align="center">' . $row['catatan1'] . '</td>';
							echo '</tr>';
						}
						?>
					</tbody>
				</table>
			</div>
		</div>


		<div class="form-group col-sm-12">
			<a class="btn btn btn-default" href="index7614.php">Back</a>
			<a class="btn btn btn-default" href="cetak.php?kode=<?= $kode ?>" target="_blank">Cetak Proposal</a>

		</div>
	</div>

</body>

</html>