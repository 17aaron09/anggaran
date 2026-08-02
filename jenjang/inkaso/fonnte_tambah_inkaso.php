<?php
include '../../koneksi.php';
session_start();

// Pastikan sesi user ada sebelum mengaksesnya
if (!isset($_SESSION['id_user'])) {
    die("Sesi user tidak ditemukan.");
}

$id_user = $_SESSION['id_user'];

// Mendapatkan nama jenjang berdasarkan id_user
$query_jenjang = mysqli_query($conn, "SELECT jenjang FROM jenjang WHERE id_user = '$id_user'");
if ($query_jenjang && mysqli_num_rows($query_jenjang) > 0) {
    $row_jenjang = mysqli_fetch_assoc($query_jenjang);
    $jenjang = strtoupper($row_jenjang['jenjang']); // Pastikan huruf besar
} else {
    die("Jenjang tidak ditemukan untuk user ini.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Membuat ID Proposal
    $timestamp = date('iHdmY'); // Menit, Jam, Tanggal, Bulan, Tahun
    $id_proposal = $jenjang . '-INK-' . $timestamp;

    // Input lainnya dari form (gunakan mysqli_real_escape_string untuk keamanan)
    $tanggal_inkaso = mysqli_real_escape_string($conn, $_POST['tanggal_inkaso']);
    $diterima = mysqli_real_escape_string($conn, $_POST['diterima']);
    $jml_lbr = (int) $_POST['jml_lbr'];
    $no_invoice = mysqli_real_escape_string($conn, $_POST['no_invoice']);
    $tanggal_inv = mysqli_real_escape_string($conn, $_POST['tanggal_inv']);
    $nominal = (int) $_POST['nominal'];
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);
    $nama_bank = mysqli_real_escape_string($conn, $_POST['nama_bank']);
    $nomor_rekening = mysqli_real_escape_string($conn, $_POST['nomor_rekening']);
    $pemilik_no_rek = mysqli_real_escape_string($conn, $_POST['pemilik_no_rek']);

    // Set nilai default untuk status dan status_hapus
    $status = '-';
    $status_hapus = '0';
    $nama_pemohon = $id_user;

    // Query Insert ke Database
    $sqlquery = "INSERT INTO inkaso 
        (nama_pemohon, id_proposal, tanggal_inkaso, diterima, jml_lbr, no_invoice, tanggal_inv, nominal, catatan, status, nama_bank, nomor_rekening, pemilik_no_rek, status_hapus) 
        VALUES 
        ('$nama_pemohon', '$id_proposal', '$tanggal_inkaso', '$diterima', $jml_lbr, '$no_invoice', '$tanggal_inv', $nominal, '$catatan', '$status', '$nama_bank', '$nomor_rekening', '$pemilik_no_rek', '$status_hapus')";

    if (!mysqli_query($conn, $sqlquery)) {
        die("Error saat menyimpan data: " . mysqli_error($conn));
    }
}

// Query untuk mendapatkan data terbaru dari tabel inkaso dengan status "-"
$queryInkaso = "SELECT * FROM inkaso WHERE status = '-' ORDER BY id_inkaso DESC LIMIT 1";
$resultInkaso = mysqli_query($conn, $queryInkaso);

// Query untuk mendapatkan nomor telepon user dengan jabatan keuangan
$queryKeuangan = "SELECT username, no_telp FROM users WHERE jabatan = 'keuangan' AND status_hapus = '0' LIMIT 1";
$resultKeuangan = mysqli_query($conn, $queryKeuangan);

// Query untuk mendapatkan informasi jenjang
$queryJenjang = "SELECT users.username, inkaso.diterima, inkaso.jml_lbr, inkaso.no_invoice, inkaso.tanggal_inv, inkaso.catatan, inkaso.nominal, jenjang.jenjang 
                FROM users 
                JOIN inkaso ON users.id_user = inkaso.nama_pemohon 
                JOIN jenjang ON users.id_user = jenjang.id_user
                ORDER BY id_inkaso DESC LIMIT 1";
$resultJenjang = mysqli_query($conn, $queryJenjang);

if ($resultKeuangan && mysqli_num_rows($resultKeuangan) > 0) {
    $user = mysqli_fetch_assoc($resultKeuangan);
    $permohonan = mysqli_fetch_assoc($resultJenjang);
    $userPhone = $user['no_telp'];
    $username = $user['username'];
    $diterima = $permohonan['diterima'];
    $jumlah = $permohonan['jml_lbr'];
    $invoice = $permohonan['no_invoice'];
    $invoiceDate = $permohonan['tanggal_inv'];
    $catatan = $permohonan['catatan'];
    $nominal = $permohonan['nominal'];

    if ($resultInkaso && mysqli_num_rows($resultInkaso) > 0) {
        $inkaso = mysqli_fetch_assoc($resultInkaso);

        // Pesan yang akan dikirim
        $message = "Halo, $username\n" .
           "Telah diterima dari : $diterima\n" .
           "$jumlah lbr nota No. $invoice tanggal $invoiceDate Rp. $nominal\n" .
           "Catatan : $catatan\n" .
           "Mohon kunjungi website untuk memberikan respon.\n" .
           "Abaikan pesan ini jika inkaso telah disetujui";

        // Kirim pesan menggunakan Fonnte API
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode([
                'target' => $userPhone,
                'message' => $message,
                'countryCode' => '62',
            ]),
            CURLOPT_HTTPHEADER => array(
                'Authorization: iAYKEcSWG6GepdvgUiyP',
                'Content-Type: application/json'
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
exit();
?>
