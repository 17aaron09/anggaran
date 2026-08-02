<?php
// submit_lpj.php

// Pastikan session sudah dimulai
session_start();

// Import koneksi database
include '../koneksi.php';

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $id_kasbon = $_POST['id_kasbon'];
    $id_proposal = $_POST['id_proposal'];
    $nama = $_POST['nama'];
    $keperluan = $_POST['keperluan'];
    $jenjang = $_POST['jenjang'];
    $nominal = $_POST['nominal'];
    $nominal_diminta = $_POST['nominal_diminta'];


    $sumber_anggaran = $_POST['sumber_anggaran'];
    $kode_anggaran = $_POST['kode_anggaran'];
    $uang_terima = $_POST['uang_terima'];

    $angka_bersih_uang_terima = str_replace(['Rp.', '.', ' '], '', $uang_terima);
    $pengeluaran = $_POST['pengeluaran'];
    $angka_bersih_uang_pengeluaran = str_replace(['Rp.', '.', ' '], '', $pengeluaran);
    $sisa = $_POST['sisa'];
    $angka_bersih_uang_sisa = str_replace(['Rp.', '.', ' '], '', $sisa);



    $no_telp_jenjang = $row_user['no_telp'];
    $q_no_telp = mysqli_query($conn, "SELECT * from users where jabatan = 'keuangan'");
    $row_no_telp = mysqli_fetch_array($q_no_telp);
    $no_telp_keuangan = $row_no_telp['no_telp'];
    $nama_keuangan = $row_no_telp['username'];

    mysqli_query($conn, "UPDATE kasbon set lpj = 'pending' where id_kasbon = '$id_kasbon'");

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
            'target' => $no_telp_keuangan,
            'message' =>  '*Halo ' . $nama_keuangan . '*,
LPJ yang di kirim oleh:
    Nama: ' . $nama . '
    Jenjang: ' . $jenjang . '
    No Telp: ' . $no_telp_jenjang . '
    Keperluan:' . $keperluan . '
    
mohon untuk menyetujui dengan mengecek website lpj',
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

    // Query untuk menyimpan data ke database
    $query = "INSERT INTO lpj (tipe_pembayaran, id, tanggal, dana_diterima, pengeluaran, sisa, Nomor_anggaran) 
          VALUES ('kasbon', '$id_kasbon', CURDATE(), '$angka_bersih_uang_terima', '$angka_bersih_uang_pengeluaran', '$angka_bersih_uang_sisa', '$kode_anggaran');";






    // Eksekusi query
    if (mysqli_query($conn, $query)) {
        // Redirect ke halaman sukses atau tampilan lainnya
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }



    // Tutup koneksi
    mysqli_close($conn);
} else {
    echo "Metode request tidak valid.";
}
