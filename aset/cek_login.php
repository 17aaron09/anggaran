<?php

//panggil koneksi database
include "koneksi.php";

$pass = md5($_POST['password']);
$username = mysqli_escape_string($koneksi, $_POST['username']);
$password = mysqli_escape_string($koneksi, $pass);
$level = mysqli_escape_string($koneksi, $_POST['level']);

//cek username , terdaftar atau tidak
$cek_user = mysqli_query($koneksi, "SELECT * FROM user WHERE username ='$username' and level='$level' ");
$user_valid = mysqli_fetch_array($cek_user);
//uji jika username terdaftar
if ($user_valid) {
	//jika username terdaftar
	//cek password sesuai atau tidak
	if ($password == $user_valid['password']) {
		//jika password sesuai
		//buat session
		session_start();
		$_SESSION['username'] = $user_valid['username'];
		$_SESSION['level'] = $user_valid['level'];
		
		//uji level user
		if($level == "Admin"){
			header('location:umum/denah.php');
		} else if ($level == "TK"){
			header('location:tk/denah_tk.php');
		} else if ($level == "SD"){
			header('location:sd/denah_sd.php');
		} else if ($level == "SMP"){
			header('location:smp/denah_smp.php');
		} else if ($level == "SMA"){
			header('location:sma/denah_sma.php');
		} else if ($level == "SMK1"){
			header('location:smk1/denah_smk1.php');
		} else if ($level == "SMK2"){
			header('location:smk2/denah_smk2.php');
		} else if ($level == "STIFERA"){
			header('location:stifera/denah_stifera.php');
		}
	}  else {
	echo "<script>alert('Maaf , Login Gagal , Cek Password Anda');document.location='home.php'</script>";
	}
} else {
	echo "<script>alert('Maaf , Login Gagal , Cek Username Anda');document.location='home.php'</script>";
}
?>