<?php

include "../koneksi.php";

$id_kasbon = $_POST['id_kasbon'];

if(isset($_POST['terima'])){
  $query_username = mysqli_query($conn,"SELECT * from kasbon where id_kasbon = '$id_kasbon'");
  $row = mysqli_fetch_array($query_username);

  $id_user = $row['nama_pengaju'];
  $keperluan = $row['keperluan']; 

  $query_user = mysqli_query($conn,"SELECT * from users where id_user = '$id_user'");
  $row_user = mysqli_fetch_array($query_user);

  $nama = $row_user['username'];
  $no_telp_jenjang = $row_user['no_telp'];



  $query_jenjang = mysqli_query($conn,"SELECT * from jenjang where id_user = '$id_user'");
  $row_jenjang = mysqli_fetch_array($query_jenjang);
  $jenjang = $row_jenjang['jenjang'];


  $query_telp_keuangan = mysqli_query($conn,"SELECT * from users where jabatan = 'keuangan'");
  $row_telp_keuangan = mysqli_fetch_array($query_telp_keuangan);
  $nama_keuangan = $row_telp_keuangan['username'];
  $no_telp_keuangan = $row_telp_keuangan['no_telp'];

  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
  'target' => $no_telp_jenjang,
  'message' =>  '*Halo ' . $nama . '*,
  Proposal Telah Di setujui oleh:
      Nama: ' . $nama_keuangan . '
      Jabatan: Keuangan
      No Telp: '. $no_telp_keuangan .'
      Keperluan:'. $keperluan .'
      
  mohon untuk anda mengecek website lpj',
  'countryCode' => '62', //optional
  ),
    CURLOPT_HTTPHEADER => array(
      'Authorization: czRfrq_oq+B8U4Lpro6f' //change TOKEN to your actual token
    ),
  ));

  $response = curl_exec($curl);
  if (curl_errno($curl)) {
    $error_msg = curl_error($curl);
  }
  curl_close($curl);

  if (isset($error_msg)) {
  echo $error_msg;
  }

  mysqli_query($conn, "UPDATE kasbon set status = 'setujui' , lpj = 'tampil' where id_kasbon = '$id_kasbon' ");
  header("Location:index.php");
}
elseif(isset($_POST['tolak'])){
  $query_username = mysqli_query($conn,"SELECT * from kasbon where id_kasbon = '$id_kasbon'");
  $row = mysqli_fetch_array($query_username);

  $id_user = $row['nama_pengaju'];
  $keperluan = $row['keperluan']; 

  $query_user = mysqli_query($conn,"SELECT * from users where id_user = '$id_user'");
  $row_user = mysqli_fetch_array($query_user);

  $nama = $row_user['username'];
  $no_telp_jenjang = $row_user['no_telp'];



  $query_jenjang = mysqli_query($conn,"SELECT * from jenjang where id_user = '$id_user'");
  $row_jenjang = mysqli_fetch_array($query_jenjang);
  $jenjang = $row_jenjang['jenjang'];


  $query_telp_keuangan = mysqli_query($conn,"SELECT * from users where jabatan = 'keuangan'");
  $row_telp_keuangan = mysqli_fetch_array($query_telp_keuangan);
  $nama_keuangan = $row_telp_keuangan['username'];
  $no_telp_keuangan = $row_telp_keuangan['no_telp'];

  $curl = curl_init();

  curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://api.fonnte.com/send',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => array(
  'target' => $no_telp_jenjang,
  'message' =>  '*Halo ' . $nama . '*,
  Proposal Telah Ditolak oleh:
      Nama: ' . $nama_keuangan . '
      Jabatan: Keuangan
      No Telp: '. $no_telp_keuangan .'
      
  mohon untuk anda mengecek website keuangan',
  'countryCode' => '62', //optional
  ),
    CURLOPT_HTTPHEADER => array(
      'Authorization: czRfrq_oq+B8U4Lpro6f' //change TOKEN to your actual token
    ),
  ));

  $response = curl_exec($curl);
  if (curl_errno($curl)) {
    $error_msg = curl_error($curl);
  }
  curl_close($curl);

  if (isset($error_msg)) {
  echo $error_msg;
  }
  
  $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
  mysqli_query($conn, "UPDATE kasbon SET status = 'ditolak', lpj = '-', catatan = '$catatan' WHERE id_kasbon = '$id_kasbon'");

  if (!headers_sent()) {
      header("Location: index.php");
      exit();
  }

}
?>