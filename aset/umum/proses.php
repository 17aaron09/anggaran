<?php
include "koneksi.php";
include "fungsi.php";
	if(isset($_POST['aksi'])){
		if($_POST['aksi'] == "add"){
			
			$berhasil = tambah_data($_POST, $_FILES);
			
			if($berhasil){
				$_SESSION['eksekusi'] = "Data Berhasil Ditambahkan";
				echo"<script>alert('Berhasil Menginput Data');document.location='denah.php'</script>";
			} else {
				echo "Data Gagal Ditambahkan";
			}
		} else if($_POST['aksi'] == "edit") {
			$berhasil = ubah_data($_POST, $_FILES);
			if($berhasil){
			$_SESSION['eksekusi'] = "Data Berhasil Diedit";
			echo"<script>alert('Berhasil Mengedit Data');document.location='denah.php'</script>";
		} else {
			echo "Data Gagal Diedit";
		}
	}
	}
	if(isset($_GET['hapus'])) {
		$berhasil = hapus_data($_GET);
		
		if($berhasil){
		$_SESSION['eksekusi'] = "Data Berhasil Dihapus";
		echo"<script>alert('Berhasil Menghapus Data');document.location='denah.php'</script>";
	} else {
		echo "Data Gagal Dihapus";
	}
	}
?>