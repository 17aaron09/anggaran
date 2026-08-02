<?php 
include "koneksi.php";


$sql = "TRUNCATE TABLE data_siswa";
mysqli_query($koneksi,$sql);
$pesan = "Data berhasil dihapus";
$url   = "home.php";

echo "<script> 
  alert('$pesan'); 
  location='$url';
   </script>";

?>