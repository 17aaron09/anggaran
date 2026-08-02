<?php
include '../../koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan id_inkaso ada di POST
    if (isset($_POST['id_inkaso'])) {
        $id_inkaso = $_POST['id_inkaso'];
        
        if (isset($_FILES['lpj']) && $_FILES['lpj']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['lpj']['tmp_name'];
            $file_size = $_FILES['lpj']['size'];
            $file_type = $_FILES['lpj']['type'];

            // Batasi ukuran file (maksimal 2MB)
            if ($file_size <= 2 * 1024 * 1024) {
                // Validasi tipe file (misalnya hanya gambar)
                $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
                if (in_array($file_type, $allowed_types)) {
                    // Mengambil file konten sebagai biner
                    $file_content = file_get_contents($file_tmp); // Baca file biner tanpa addslashes()

                    // Query untuk insert data
                    $stmt = $conn->prepare("UPDATE inkaso SET lpj = ? WHERE id_inkaso = ?");
                    $stmt->bind_param("si", $file_content, $id_inkaso);

                    // Eksekusi query
                    if ($stmt->execute()) {
                        $message = "File berhasil diunggah dan data disimpan.";
                    } else {
                        $message = "Terjadi kesalahan saat menyimpan data.";
                    }

                } else {
                    $message = "Tipe file tidak diperbolehkan. Hanya gambar (JPEG/PNG) atau PDF yang diperbolehkan.";
                }
            } else {
                $message = "Ukuran file terlalu besar. Maksimal 2MB.";
            }
        } else {
            $message = "Gagal mengunggah file. Pastikan file diunggah dengan benar.";
        }
    } else {
        $message = "ID Inkaso tidak ditemukan.";
    }
}
// Query untuk mendapatkan data terbaru dari tabel inkaso dengan status "-"
$queryInkaso = "SELECT * FROM inkaso WHERE status = '-' ORDER BY id_inkaso DESC LIMIT 1";
$resultInkaso = mysqli_query($conn, $queryInkaso);

// Query untuk mendapatkan nomor telepon user dengan jabatan keuangan
$queryKeuangan = "SELECT username, no_telp FROM users WHERE jabatan = 'keuangan' AND status_hapus = '0' LIMIT 1";
$resultKeuangan = mysqli_query($conn, $queryKeuangan);

$queryJenjang = "SELECT users.username, inkaso.keperluan, inkaso.anggaran, jenjang.jenjang 
                FROM users 
                JOIN inkaso ON users.id_user = inkaso.nama_pemohon 
                JOIN jenjang ON users.id_user = jenjang.id_user";
$resultJenjang = mysqli_query($conn, $queryJenjang);

if ($resultKeuangan && mysqli_num_rows($resultKeuangan) > 0) {
    $user = mysqli_fetch_assoc($resultKeuangan);
    $permohonan = mysqli_fetch_assoc($resultJenjang);
    $userPhone = $user['no_telp'];
    $username = $user['username'];
    $pemohon = $permohonan['username'];
    $keperluan = $permohonan['keperluan'];
    $anggaran = $permohonan['anggaran'];
    $jenjang = $permohonan['jenjang'];

    if ($resultInkaso && mysqli_num_rows($resultInkaso) > 0) {
        $inkaso = mysqli_fetch_assoc($resultInkaso);

        // Pesan yang akan dikirim
        $message = "Halo, $username\n" .
           "$pemohon dari jenjang $jenjang telah mengirimkan lpj untuk $keperluan.Mohon kunjungi website untuk memeriksa LPJ.";

        // Kirim pesan menggunakan Fonnte API
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => array(
                'target' => $userPhone,
                'message' => $message,
                'countryCode' => '62',
            ),
            CURLOPT_HTTPHEADER => array(
                'Authorization: iAYKEcSWG6GepdvgUiyP', // Ganti TOKEN dengan token Anda
            ),
        ));

        $response = curl_exec($curl);

        if ($response === false) {
            $error_msg = curl_error($curl);
            error_log("Error: $error_msg", 3, "error_log.txt");
        }

        curl_close($curl);

        // Simpan respon ke file log
        file_put_contents("status.txt", "ID Inkaso: " . $inkaso['id_inkaso'] . " - Response: $response\n", FILE_APPEND);
    } else {
        echo "Tidak ada data inkaso dengan status '-'.";
    }
} else {
    echo "Tidak ditemukan user dengan jabatan keuangan.";
}

header("Location: index.php");
?>
