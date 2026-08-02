<?php 
include "koneksi.php";

$folder   = 'file';
$tmp_name = $_FILES["filecsv"]["tmp_name"];
$name     = "file_upload.csv";
move_uploaded_file($tmp_name, "$folder/$name");

//cek apakah delimiter menggunakan , atau ;
$file = fopen("file/file_upload.csv","r"); //buka file csv
$cek  = fgetcsv($file,0,','); //baca isi csv perbaris dengan koma
if(!empty($cek[1])) { 
 $delimiter=",";
}
else { 
 $delimiter=";";
}
fclose($file);
//batas

//insert ke database
$file = fopen("file/file_upload.csv","r"); //buka file csv
$no= 0;
while(!feof($file)) //cari akhir baris csv
{
  $data = fgetcsv($file,0,$delimiter);
  if(!empty($data[0])) //tidak mengikutkan spasi kosong
  { 
  if($no >= 1) //karena baris 0 adalah judul kolom/field
  {

$kode   = $data[0];
$nama_barang = $data[1];
$sumber_dana  = $data[2];
$spesifikasi  = $data[3];
$tahun_pembelian  = $data[4];
$batas_pemakaian   = $data[5];
$habis_pakai   = $data[6];
$jumlah   = $data[7];
$satuan   = $data[8];
$lokasi   = $data[9];
$baik   = $data[10];
$buruk   = $data[11];
$jenjang   = $data[12];
$catatan   = $data[13];
$tahun_ajaran  = $data[14];
$tahun_ajaran1  = $data[15];
$tahun_ajaran2 = $data[16];
$tahun_ajaran3  = $data[17];

$sql = "INSERT INTO data_barang 
   (kode, nama_barang, sumber_dana, spesifikasi, tahun_pembelian, batas_pemakaian, habis_pakai, jumlah, satuan, lokasi, baik, buruk, jenjang, catatan, tahun_ajaran, hapus, cadangan2, cadangan3) 
   VALUES 
   ('$kode', '$nama_barang', '$sumber_dana', '$spesifikasi', '$tahun_pembelian', '$batas_pemakaian', '$habis_pakai', '$jumlah', '$satuan', '$lokasi', '$baik', '$buruk', '$jenjang', '$catatan', '$tahun_ajaran', '', '', '')";
mysqli_query($koneksi,$sql);

  } 
  }
$no++;
}
fclose($file); //tutup akses file csv

$pesan = "Data berhasil diimport";
$url   = "denah.php";

echo "<script> 
  alert('$pesan'); 
  location='$url';
   </script>";

?>