<?php
include "../../koneksi.php";

// Ambil data dari tabel inkaso berdasarkan ID
$id_inkaso = $_GET['id_inkaso'];
$sql = "SELECT * FROM inkaso WHERE id_inkaso = $id_inkaso";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

function terbilang($angka)
{
    $angka = abs($angka);
    $baca = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    if ($angka < 12) {
        return " " . $baca[$angka];
    } elseif ($angka < 20) {
        return terbilang($angka - 10) . " belas";
    } elseif ($angka < 100) {
        return terbilang($angka / 10) . " puluh" . terbilang($angka % 10);
    } elseif ($angka < 200) {
        return " seratus" . terbilang($angka - 100);
    } elseif ($angka < 1000) {
        return terbilang($angka / 100) . " ratus" . terbilang($angka % 100);
    } elseif ($angka < 2000) {
        return " seribu" . terbilang($angka - 1000);
    } elseif ($angka < 1000000) {
        return terbilang($angka / 1000) . " ribu" . terbilang($angka % 1000);
    } elseif ($angka < 1000000000) {
        return terbilang($angka / 1000000) . " juta" . terbilang($angka % 1000000);
    }
}

// Konversi nominal ke dalam format rupiah
$nominal = number_format($data['nominal'], 0, ',', '.');
$terbilang_nominal = ucfirst(terbilang($data['nominal'])) . " rupiah";

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Inkaso</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
    body {
        font-family: Arial, sans-serif;
    }

    .print-container {
        width: 21cm;
        /* Ukuran A4 */
        padding: 2cm;
        margin: auto;
        border: 1px solid #000;
        background: #fff;
    }

    .header {
        text-align: center;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .content p {
        font-size: 16px;
        margin: 5px 0;
    }

    .underline {
        text-decoration: underline;
    }

    .signature {
        text-align: right;
        margin-top: 30px;
    }

    @media print {
        .no-print {
            display: none;
        }
    }
    </style>
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="print-container p-4 text-dark">
            <h4 class="text-right"><span class="underline"><?= $data['id_inkaso'] ?></span></h4>
            <h5 class="text-center">Sekolah Nasional Nusa Putera</h5>
            <p class="text-center">Jl. Ki Mangunsarkoro No. 59, Semarang Telp 3542444</p>
            <h2 class="text-center">TANDA TERIMA</h2>
            <hr>

            <p>Telah diterima dari: <span class="underline"><?= $data['diterima'] ?></span></p>
            <p><?= $data['jml_lbr'] ?> lembar nota No. <span class="underline"><?= $data['no_invoice'] ?></span>,
                tanggal <span class="underline"><?= $data['tanggal_inv'] ?></span>
                sejumlah Rp <span class="underline"><?= $nominal ?></span>
            </p>
            <p>Terbilang: <span class="underline"><?= $terbilang_nominal ?></span></p>
            <p>Catatan: <span class="underline"><?= $data['catatan'] ?></span></p>
            <p>Pengambilan Inkaso pada tanggal <span class="underline"><?= date("Y-m-d") ?></span></p>

            <div class="signature">
                <p>Semarang, <span>.......................................................</span></p>
                <p>Penerima Nota</p>
                <br><br>
                <p>( ____________________ )</p>
            </div>
        </div>

        <!-- Tombol Print -->
        <div class="text-center mt-3">
            <button class="btn btn-danger no-print" onclick="history.back()">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button class="btn btn-primary no-print" onclick="window.print()">
                <i class="fas fa-print"></i> Print Tanda Terima
            </button>
        </div>

    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

</body>

</html>