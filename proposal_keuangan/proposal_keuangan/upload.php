<?php
require_once 'config.php';

if(ISSET($_POST['submit'])){
	if($_FILES['upload']['name'] != "") {
		$file = $_FILES['upload'];
		$kode = $_GET['kode'];
		$file_name = $file['name'];
		$file_temp = $file['tmp_name'];
		$name = explode('.', $file_name);
		$path = "./../lampiran/".$file_name;
		
		$conn->query("INSERT INTO `file` VALUES('', '$kode', '$name[0] - Revisi Keuangan', '$path')") or die(mysqli_error());
		
		move_uploaded_file($file_temp, $path);
		header("location:index8551.php");
		
	}else{
		echo "<script>alert('Required Field!')</script>";
		echo "<script>window.location='index8551.php'</script>";
	}
}
?>