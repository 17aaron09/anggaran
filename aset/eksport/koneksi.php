<?php
$server = "localhost";
$user = "nusg7898_aset";
$password = "@Nusaputera2022";
$database = "nusg7898_aset";

$koneksi = mysqli_connect($server, $user, $password, $database);
if($koneksi){
	
}
mysqli_select_db($koneksi, $database);
?>