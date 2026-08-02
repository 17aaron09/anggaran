<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "nusaputera";

$koneksi = mysqli_connect($server, $user, $password, $database);
if($koneksi){
	
}
mysqli_select_db($koneksi, $database);
?>