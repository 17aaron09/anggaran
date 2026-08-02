<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "testing_aset";

$koneksi = mysqli_connect($server, $user, $password, $database);
if($koneksi){
	
}
mysqli_select_db($koneksi, $database);
?>