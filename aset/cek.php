<?php
include "koneksi.php";
session_start();
if (empty($_SESSION['username']) or empty($_SESSION['level'])) {
	echo "<script>alert('Maaf , Silahkan Login Terlebih Dahulu');document.location='index.php'</script>";
	}
?>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width-device-width, initial-scale=1">
<!-- Bootstrap -->
<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="js/bootstrap.bundle.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="fontawesome/css/font-awesome.min.css">

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="DataTables/datatables.css">
<script type="text/javascript" src="DataTables/datatables.js"></script>

<title>Halaman Admin</title>
</head>

<script type="text/javascript">
$(document).ready(function() {
    $('#dt').DataTable();
} );</script>

<body>
<nav class="navbar navbar-light bg-light">
<div class="container-fluid" style="display:flex;justify-content: left;align-items: center;">
<img src="logo/nusput.png" style="width:100px;height:100px;">
<p><a class="navbar-brand" href="#">&nbsp;&nbsp;&nbsp;SEKOLAH NASIONAL NUSAPUTERA SEMARANG</a></p>
</div>
</nav>
<br/>
  <a href="home.php" type="button" class="btn btn-danger mb-3"><i class="fa fa-reply" aria-hidden="true"></i> Back</a><br/>
    <div class="table-responsive">
<table id="dt" class="table-align-middle table-bordered table-striped table hover" style="width:175%";>
<thead>
<tr>
<th><center>No.</center></th>
<th>Nama Siswa</th>
<th>NIS</th>
<th>Jenjang</th>
<th>Jenis Kelamin</th>
<th>Agama</th>
<th>Tanggal Lahir</th>
<th>Tempat Lahir</th>
<th>Alamat</th>
<th>Nama Beasiswa</th>
<th>Nominal Beasiswa</th>
<th>Alasan Beasiswa</th>
<th>Sumber Beasiswa</th>
<th>Periode Beasiswa</th>
<th>Jenjang Beasiswa</th>
<th>Foto Siswa</th>
<th>Aksi</th>
</tr>
</thead>
            <?php
            include "koneksi.php";
            $no=0;
            $query    =mysqli_query($koneksi, "SELECT nis, COUNT(*) duplikat FROM data_siswa GROUP BY nis HAVING COUNT(duplikat) > 1");
            while($hasil    =mysqli_fetch_array($query)){
            $result1    =mysqli_query($koneksi, "SELECT * FROM data_siswa WHERE nis='$hasil[nis]'");
            while($result    =mysqli_fetch_array($result1)){
            $no++
            ?>
            <tr>
                <td><?php echo $no?></td>
				<td><?php echo $result['nama_siswa']; ?></td>
<td><?php echo $result['nis']; ?></td>
<td><?php echo $result['jenjang']; ?></td>
<td><?php echo $result['jenis_kelamin']; ?></td>
<td><?php echo $result['agama']; ?></td>
<td><?php echo $result['tgl_lahir']; ?></td>
<td><?php echo $result['tmp_lahir']; ?></td>
<td><?php echo $result['alamat']; ?></td>
<td><?php echo $result['nama_beasiswa']; ?></td>
<td><?php echo $result['nominal_beasiswa']; ?></td>
<td><?php echo $result['alasan_beasiswa']; ?></td>
<td><?php echo $result['sumber_beasiswa']; ?></td>
<td><?php echo $result['periode_beasiswa']; ?></td>
<td><?php echo $result['jenjang_beasiswa']; ?></td>
<td><img src="img/<?php echo $result['foto_siswa']; ?>" style="width:100px;"</td>
<td>
<a href="kelola.php?ubah=<?php echo $result['id']; ?>" type="button" class="btn btn-warning btn-sm">
<i class="fa fa-pencil"></i>
</a>
<a href="proses.php?hapus=<?php echo $result['id']; ?>" type="button" class="btn btn-success btn-sm" onclick="return confirm('Yakin Ingin Menghapus Data?')">
<i class="fa fa-trash"></i>
</a>
</td>
            </tr>
            <?php
            }
            }
            ?>
        </table>
    </p>
</body>
</html>