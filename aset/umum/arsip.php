<?php
include "koneksi.php";

$query ="SELECT * FROM data_barang where jenjang = 'Umum' and lokasi = 'A50' and tahun_ajaran = '2023/2024' and hapus != 'penghapusan' ";
$sql = mysqli_query($koneksi, $query);
$no = 0;

?>

<?php 
    require 'koneksi.php';
    $kode = 'A50';
    $tahun = '2023/2024';

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width-device-width, initial-scale=1 , shrink-to-fit=no">
<!-- Bootstrap -->
<link href="css/bootstrap.min.css" rel="stylesheet">
<script src="js/bootstrap.bundle.min.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="fontawesome/css/font-awesome.min.css">

<!-- DataTables -->
<link rel="stylesheet" type="text/css" href="DataTables/datatables.css">
<script type="text/javascript" src="DataTables/datatables.js"></script>
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
		
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
		<link rel="stylesheet" href="css/style.css">
		
<style>
	.div1 {
    width: 1200px;
    height: 600px;
    overflow: scroll;
    border: 1px solid #777777;
}

.div1 table {
    border-spacing: 0;
}

.div1 th {
    border-left: none;
    border-right: 1px solid #bbbbbb;
    padding: 5px;
    width: 80px;
    min-width: 80px;
    position: sticky;
    top: 0;
    background: #727272;
    color: #e0e0e0;
    font-weight: normal;
}

.div1 td {
    border-left: none;
    border-right: 1px solid #bbbbbb;
    border-bottom: 1px solid #bbbbbb;
    padding: 5px;
    width: 80px;
    min-width: 80px;
}

.div1 th:nth-child(1),
.div1 td:nth-child(1) {
    position: sticky;
    left: 0;
    width: 20px;
    min-width: 20px;
}

.div1 th:nth-child(2),
.div1 td:nth-child(2) {
    position: sticky;
    /* 1st cell left/right padding + 1st cell width + 1st cell left/right border width */
    /* 0 + 5 + 150 + 5 + 1 */
    left: 90px;
    width: 50px;
    min-width: 50px;
}

.div1 td:nth-child(1),
.div1 td:nth-child(2) {
    background: #F1F1F1;
}

.div1 th:nth-child(1),
.div1 th:nth-child(2) {
    z-index: 2;
}
	</style>

<title>Aset Nusaputera</title>
</head>

<script type="text/javascript">
$(document).ready(function() {
    $('#dt').DataTable();
} );</script>

<body>
    
    <div class="wrapper d-flex align-items-stretch">
			<nav id="sidebar">
				<div class="custom-menu">
					<button type="button" id="sidebarCollapse" class="btn btn-primary">
	          <i class="fa fa-bars"></i>
	          <span class="sr-only">Toggle Menu</span>
	        </button>
        </div>
				<div class="p-4 pt-5">
		  		<h1><a href="hiden.html" class="logo">E-Aset</a></h1>
	        <ul class="list-unstyled components mb-5">
            <li>
              <a href="#">Data yang Baru Di Input</a>
	          </li>
	          <li class="active">
	            <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Umum</a>
	            <ul class="collapse list-unstyled" id="homeSubmenu">
                <li>
                    <a href="https://aset.nusaputera.id/umum/denah.php">Denah Lokasi</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/mkeu.php">[A19] M.Keu</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/mp.php">[A17] MP</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/sdm.php">[A20] SDM</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/fasilitator.php">[A18] Fasilitator</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/bmw.php">[A21] BMW</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/sarpra.php">[A36] R.Sarpra</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/perpustakaan.php">[A32] Perpustakaan</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/teknisi.php">[A41] Teknisi</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/mandarin.php">[A45] R.Mandarin</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/cadangan.php">[A46] Gudang A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/be.php">[A49] BE</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/arsip.php">[A50] Arsip</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/kantin.php">[A34] Kantin</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/aula.php">[A33] Aula</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/kedai.php">[A40] Kedai</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/tunggu.php">[A23] Ruko</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/islam.php">[A24] Ruang Kosong</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/isolasi.php">[A25] Asrama</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/gudangc.php">[A26][A27] Gudang C</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/hall.php">[A16] Hall</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/parkir.php">[A35] Area Parkir 1</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/parkir2.php">[A35] Area Parkir 2</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/umum/satpam.php">[A56] Satpam</a>
                </li>
	            </ul>
	          </li>
	          <li>
              <a href="#pageSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">TK</a>
              <ul class="collapse list-unstyled" id="pageSubmenu">
                <li>
                    <a href="#">Denah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a1.php">[A1] R. Kepala Sekolah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a2.php">[A2] R. UKS</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a3.php">[A3] R. Guru </a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a4.php">[A4] R. Tamu </a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a5.php">[A5] R. Kelompok Bermain</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a6.php">[A6] R. Kegiatan (Ekstra)</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a7.php">[A7] R. Excellent Class</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a8.php">[A8] R. Gudang</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a9.php">[A9] R. Tidur Daycare</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a10.php">[A10] R. Kegiatan Daycare</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a11.php">[A11] R. Kelompok TK A & TK B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a12.php">[A12] R. Dapur</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a13.php">[A13] Selasar</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/tk/a14.php">[A14] Kamar Mandi</a>
                </li>
              </ul>
	          </li>
	          <li>
              <a href="#page1Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SD</a>
              <ul class="collapse list-unstyled" id="page1Submenu">
                <li>
                    <a href="#">Denah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b1.php">[B1] R. Kepala Sekolah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b2.php">[B2] R. Tamu SD</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b3.php">[B3] R. Guru</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b4.php">[B4] R. 1A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b5.php">[B5] R. 1B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b6.php">[B6] Gudang</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b7.php">[B7] R. 2A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b8.php">[B8] R. 3A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b9.php">[B9] R. Toilet Putra </a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b10.php">[B10] R. Toilet putri</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b11.php">[B11] R. 4A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b12.php">[B12] R. 4B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b13.php">[B13] R. 5A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b14.php">[B14] R. UKS</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b15.php">[B15] R. TU</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b16.php">[B16] R. 5B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b17.php">[B17] R. Serba Guna</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b18.php">[B18] R. 6A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b19.php">[B19] R. 6B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b20.php">[B20] R. Gudang Olah Raga</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sd/b21.php">[B21] R. BK</a>
                </li>
                
              </ul>
	          </li>
	          <li>
              <a href="#page2Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMP</a>
              <ul class="collapse list-unstyled" id="page2Submenu">
                <li>
                    <a href="https://aset.nusaputera.id/smp/c1.php">[C1] R. Kepala Sekolah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c2.php">[C2] Ruang Tamu</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c3.php">[C3] Ruang TU</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c4.php">[C4] Ruang Guru</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c5.php">[C5] Ruang UKS</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c6.php">[C6] Ruang BK</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c7.php">[C7] R. Kelas Excellent</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c8.php">[C8] R. Kelas 7A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c9.php">[C9] R. Agama Kristen </a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c10.php">[C10] R. Kelas 8</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c11.php">[C11] Toilet Wanita</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c12.php">[C12] Toilet Laki-Laki</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c13.php">[C13] R. Kelas 7B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c14.php">[C14] R. Kelas 9B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c15.php">[C15] R. Dapur</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c16.php">[C16] R. OSIS</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c17.php">[C17] R. Kelas 9A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c18.php">[C18] Selasar</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c19.php">[C19] Toilet Guru</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c20.php">[C20] R. Meeting</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c21.php">[C21] R. Agama Budha</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c22.php">[C22] R. Agama Katolik</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smp/c35.php">[C35] R. Band</a>
                </li>
              </ul>
	          </li>
	          <li>
              <a href="#page3Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMA</a>
              <ul class="collapse list-unstyled" id="page3Submenu">
                <li>
                    <a href="https://aset.nusaputera.id/sma/a44.php">[A44] R. Kelas X2</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/a47.php">[A47] Ruang Kuliner</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b24.php">[B24] Ruang Kelas</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b25.php">[B25] Ruang Kelas</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b26.php">[B26] Ruang Kelas</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b27.php">[B27] Ruang Kelas</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b28.php">[B28] Ruang Kelas</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b29.php">[B29] Ruang Tamu</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b30.php">[B30] Ruang TU</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b31.php">[B31] R. Kepala Sekolah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b32.php">[B32] Kamar Mandi</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/b33.php">[B33] Selasar lt2</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c23.php">[C23] R. Kelas XII Excellent</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c24.php">[C24] Ruang BK</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c25.php">[C25] R. Kelas XI Excellent</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c26.php">[C26] LAB Komputer dan Lab Bahasa</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c27.php">[C27] Ruang Kelas X 1</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c28.php">[C28] LAB Fisika</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c29.php">[C29] R. Laboran</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c30.php">[C30] Gudang Laboran</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c31.php">[C31] LAB Kimia</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c32.php">[C32] LAB Biologi </a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c33.php">[C33] Ruang Gudang </a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/sma/c34.php">[C34] Selasar lt3</a>
                </li>
              </ul>
	          </li>
            <li>
              <a href="#page4Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMK 1</a>
              <ul class="collapse list-unstyled" id="page4Submenu">
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b34.php">[B34] Ruang E</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b35.php">[B35] Ruang D</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b36.php">[B36] Ruang C</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b37.php">[B37] Ruang Guru</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b38.php">[B38] Ruang A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b39.php">[B39] Ruang TU</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b40.php">[B40] R. Kepala Sekolah</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b41.php">[B41] R. SERVER</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b42.php">[B42] R. Lab TKJ</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b43.php">[B43] R. PKKWU</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b44.php">[B44] R. AULA</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b45.php">[B45] Ruang H</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b46.php">[B46] Ruang G</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b47.php">[B47] Ruang F</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b48.php">[B48] Selasar lt2</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b49.php">[B49] Selasar lt2</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b50.php">[B50] Selasar lt2</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/b51.php">[B51] Lapangan Basket</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c36.php">[C36] Ruang S</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c37.php">[C37] Ruang R</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c38.php">[C38] Ruang Q</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c39.php">[C39] Ruang P</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c40.php">[C40] R. Podcast</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c41.php">[C41] Lab DKV/MM Kuning</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c42.php">[C42] Lab DKV/MM Hijau</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk1/c43.php">[C43] Selasar lt3</a>
                </li>
              </ul>
	          </li>
                <li>
              <a href="#page5Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMK 2</a>
              <ul class="collapse list-unstyled" id="page5Submenu">
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a1.php">[A1] R Hotel</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a2.php">[A2] R Hotel</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a3.php">[A3] R Kasek</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a4.php">[A4] R Guru</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a5.php">[A5] R BK</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a6.php">[A6] R F&B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a7.php">[A7] R PKK</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a8.php">[A8] R Mushola</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a9.php">[A9] R. Kelas A</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a10.php">[A10] R Kelas B</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a11.php">[A11] R Kelas C</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a12.php">[A12] R Kelas O</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a13.php">[A13] R Teknisi</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a14.php">[A14] R Band</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a15.php">[A15] R Kelas D</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a16.php">[A16] R Kelas E</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a17.php">[A17] R Kelas F</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a18.php">[A18] R Kelas G</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a19.php">[A19] R Kelas H</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a20.php">[A20] R Lobby</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a21.php">[A21] R Area Tangga</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a22.php">[A22] Kamar Mandi</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a23.php">[A23] Selasar</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a24.php">[A24] Lapangan Basket</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/a25.php">[A25] Taman Bersama</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b1.php">[B1] R Kelas I</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b2.php">[B2] R Lab Resep</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b3.php">[B3] R Laboran</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b4.php">[B4] R Lab NOSI & KIMIA</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b5.php">[B5] R Kelas J</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b6.php">[B6] R Kelas K</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b7.php">[B7] R Kelas L</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b8.php">[B8] R Kelas M</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b9.php">[B9] R Kelas N</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b10.php">[B10] Kamar Mandi</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b11.php">[B11] R Gudang</a>
                </li>
                <li>
                    <a href="https://aset.nusaputera.id/smk2/b12.php">[B12] Selasar</a>
                </li>
              </ul>
	          </li>
                <li>
              <a href="#page6Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">STIFERA</a>
              <ul class="collapse list-unstyled" id="page6Submenu">
                <li>
                    <a href="https://asset.stifera.ac.id/">Sistem Aset STIFERA</a>
                </li>
              </ul>
	          </li>
	        </ul>

	      </div>
    	</nav>

        <!-- Page Content  -->
      <div id="content" class="p-4 p-md-5 pt-5">


<!-- Judul -->
<div class="container">
<h1 class="mt-0">Data Inventaris</h1>
<h2 class="mt-0">Ruang Arsip (Kode A50)</h2>
<h2 class="mt-0">Tahun Ajaran 2023/2024</h2>
<a href="kelola.php" type="button" class="btn btn-primary mb-3">
<i class="fa fa-plus"></i>
Tambah Data
</a>
<?php
if(isset($_SESSION['eksekusi'])):
?>
<div class="alert alert-success" role="alert">
 <?php echo $_SESSION['eksekusi']; ?>
</div>
<?php
session_destroy();
endif;
?>

<a href="importcsv.php" button class="btn btn-warning mb-3"><i class="fa fa-file"></i> Import Data</a></button>
<a href="export.php?ruang=<?=$kode?>&tahun=<?=$tahun?>" class="btn btn-success mb-3"><i class="fa fa-file-o"></i> Export Data</a>
<a href="logout.php" type="button" class="btn btn-danger mb-3"><i class="fa fa-arrow-left"></i> Log Out</a>
<br>
<a href="https://aset.nusaputera.id/umum/arsip.php" type="button" class="btn btn-info mb-3"><i class="fa fa-bars"></i> 2023/2024</a>
<div class="div1">
<table id="dt" class="table-align-middle table-bordered table-striped table hover" style="width:150%" max-height:"300px";>
<thead>
<tr>
<th rowspan="2" style="width: 5%" stickyColumn: "true"><center>Aksi</center></th>
<th rowspan="2" style="width: 20%"><center>Nomor Label</center></th>
<th rowspan="2" style="width: 5%"><center>Sumber Dana</center></th>
<th rowspan="2" style="width: 5%"><center>Nama Barang</center></th>
<th rowspan="2" style="width: 5%"><center>Spesifikasi</center></th>
<th rowspan="2" style="width: 5%"><center>Tahun Pengadaan</center></th>
<th rowspan="2" style="width: 5%"><center>Jumlah Barang</center></th>
<th rowspan="2" style="width: 5%"><center>Satuan</center></th>
<th rowspan="2" style="width: 5%"><center>Lokasi</center></th>
<th colspan="2"><center>Kondisi</center></th>    
<th rowspan="2" style="width: 5%"><center>Jenjang</center></th>

</tr>
        <tr>
        <th style="width: 5%"><center>Baik</center></th>
        <th style="width: 5%"><center>Buruk</center></th>
        </tr>
</thead>
<tbody>
<?php while($result = mysqli_fetch_assoc($sql)){?>
<tr>
<td style="width: 5%">
<a href="kelola.php?ubah=<?php echo $result['kode']; ?>" type="button" class="btn btn-warning btn-sm">
<i class="fa fa-pencil"></i>
</a>
<a href="proses.php?hapus=<?php echo $result['kode']; ?>" type="button" class="btn btn-success btn-sm" onclick="return confirm('Yakin Ingin Menghapus Data?')">
<i class="fa fa-trash"></i>
</a>
</td>
<td style="width: 20%"><?php echo $result['kode']; ?></td>
<td style="width: 5%"><center><?php echo $result['sumber_dana']; ?></td>
<td style="width: 5%"><center><?php echo $result['nama_barang']; ?></td>
<td style="width: 5%"><center><?php echo $result['spesifikasi']; ?></td>
<td style="width: 5%"><center><?php echo $result['tahun_pembelian']; ?></td>
<td style="width: 5%"><center><?php echo $result['jumlah']; ?></td>
<td style="width: 5%"><center><?php echo $result['satuan']; ?></td>
<td style="width: 5%"><center><?php echo $result['lokasi']; ?></td>
<td style="width: 5%"><center><?php echo $result['baik']; ?></td>
<td style="width: 5%"><center><?php echo $result['buruk']; ?></td>
<td style="width: 5%"><center><?php echo $result['jenjang']; ?></center></td>


</tr>
<?php } ?>
</tbody>
</table>
</div>
<img src="img/A50.png" class="img-fluid" alt="Responsive image">
</div>
    </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>