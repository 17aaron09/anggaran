<?php
include "../koneksi.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    // Ambil data dari form
    $id_kasbon = $_POST['id_kasbon'];
    $bukti_terima = $_FILES['bukti_terima'];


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
    'target' => $no_telp_keuangan,
    'message' =>  '*Halo ' . $nama_keuangan . '*,
     Bukti Barang Telah di kirim oleh:
        Nama: ' . $nama . '
        Jenjang: ' . $jenjang . '
        No Telp: '. $no_telp_jenjang .'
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

    // Periksa apakah file diunggah
    if ($bukti_terima['error'] === UPLOAD_ERR_OK) {
        // Validasi tipe file
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = mime_content_type($bukti_terima['tmp_name']);

        if (in_array($file_type, $allowed_types)) {
            // Tentukan folder tujuan
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate nama file unik
            $file_name = uniqid() . "_" . basename($bukti_terima['name']);
            $target_file = $upload_dir . $file_name;

            // Pindahkan file ke folder tujuan
            if (move_uploaded_file($bukti_terima['tmp_name'], $target_file)) {
                // Simpan data ke database
                $query = "UPDATE kasbon SET bukti_terima_barang = '$file_name' WHERE id_kasbon = '$id_kasbon'";
                if (mysqli_query($conn, $query)) {
                    header("Location:index.php");
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "Gagal mengunggah file.";
            }
        } else {
            echo "File harus berupa gambar (JPEG, PNG, atau GIF).";
        }
    } else {
        echo "Tidak ada file yang diunggah.";
    }
} else {
    echo "Metode tidak valid.";
}
?>
