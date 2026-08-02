<?php
include "koneksi.php";
function tambah_data($data, $files){
			$nama_barang = $data['nama_barang'];
			$sumber_dana = $data['sumber_dana'];
			$bantuan = $data['bantuan'];
			$spesifikasi = $data['spesifikasi'];
			$tahun_pembelian = $data['tahun_pembelian'];
			$batas_pemakaian = $data['batas_pemakaian'];
			$jumlah = $data['jumlah'];
			$satuan = $data['satuan'];
			$lokasi = $data['lokasi'];
			$baik = $data['baik'];
			$buruk = $data['buruk'];
			$jenjang = $data['jenjang'];
            $tahun_ajaran = $data['tahun_ajaran'];
						
			move_uploaded_file($tmpFile, $dir.$foto);
			
			$query = "INSERT INTO data_barang VALUES(concat('UMUM','/','$lokasi','/','$nama_barang','/','1','-','$jumlah','/','$sumber_dana',' $bantuan','/','$tahun_pembelian'), '$nama_barang', concat('$sumber_dana',' $bantuan'),'$spesifikasi', '$tahun_pembelian', '$batas_pemakaian', '$tahun_pembelian'+'$batas_pemakaian', '$jumlah', 
			'$satuan', '$lokasi', '$baik', '$buruk', '$jenjang','','$tahun_ajaran','','','')";
			$sql = mysqli_query($GLOBALS['koneksi'], $query);
			
			return true;
}
 function ubah_data($data, $files){
			$kode = $data['kode'];
			$nama_barang = $data['nama_barang'];
			$sumber_dana = $data['sumber_dana'];
			$bantuan = $data['bantuan'];
			$spesifikasi = $data['spesifikasi'];
			$tahun_pembelian = $data['tahun_pembelian'];
			$batas_pemakaian = $data['batas_pemakaian'];
			$jumlah = $data['jumlah'];
			$satuan = $data['satuan'];
			$lokasi = $data['lokasi'];
			$baik = $data['baik'];
			$buruk = $data['buruk'];
			$jenjang = $data['jenjang'];
            $tahun_ajaran = $data['tahun_ajaran'];
			
			$queryShow = "SELECT * FROM data_barang WHERE kode = '$kode';";
			$sqlShow = mysqli_query($GLOBALS['koneksi'], $queryShow);
			$result = mysqli_fetch_assoc($sqlShow);
			
			
			$query = "UPDATE data_barang SET kode=concat('UMUM','/','$lokasi','/','$nama_barang','/','1','-','$jumlah','/','$sumber_dana',' $bantuan','/','$tahun_pembelian') ,nama_barang='$nama_barang', sumber_dana=concat('$sumber_dana',' $bantuan'), spesifikasi='$spesifikasi', tahun_pembelian='$tahun_pembelian', batas_pemakaian='$batas_pemakaian', habis_pakai='$tahun_pembelian'+'$batas_pemakaian',
			jumlah='$jumlah', satuan='$satuan', lokasi='$lokasi', baik='$baik', buruk='$buruk', jenjang='$jenjang', tahun_ajaran='$tahun_ajaran' WHERE kode = '$kode';";
			$sql = mysqli_query($GLOBALS['koneksi'], $query);
			
			return true;
 }
 
 function hapus_data($data){
		$kode = $data['hapus'];
		
		$queryShow = "SELECT * FROM data_barang WHERE kode = '$kode';";
		$sqlShow = mysqli_query($GLOBALS['koneksi'], $queryShow);
		$result = mysqli_fetch_assoc($sqlShow);
		unlink("img/"	.$result['foto_siswa']);
		
		$query = "UPDATE data_barang SET hapus = 'penghapusan' WHERE kode = '$kode';";
		$sql = mysqli_query($GLOBALS['koneksi'], $query);
		
		return true;
 }
?>