<?php
include "../koneksi.php";


// Ambil data dari tabel inkaso berdasarkan ID
$id_inkaso = $_GET['id_inkaso']; // Gantilah dengan ID yang sesuai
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
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #000;
        }

        .container2 {
            width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #000;
            background-color: yellowgreen;
        }

        .header {
            text-align: center;
            font-weight: bold;
        }

        .section {
            margin-bottom: 10px;
        }

        .section span {
            display: inline-block;
            width: 150px;
        }

        @media print {
            body {
                font-family: Arial, sans-serif;
            }

            .print-container {
                width: 21cm;
                /* Ukuran A4 */
                height: 29.7cm;
                padding: 2cm;
                margin: auto;
            }

            .no-print {
                display: none;
                /* Sembunyikan tombol atau elemen lain yang tidak perlu dicetak */
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h4 style="text-align: right;"><span class="underline"><?= $data['id_inkaso'] ?></h4>
        <h5 class="mb-3">Sekolah Nasional Nusa Putera <br> Jl. Ki Mangunsarkoro No. 59, Semarang Telp 3542444</h5>
        <h2 class="title" style="text-align: center;">TANDA TERIMA</h2>
        <p class="content">Telah diterima dari: <span class="underline"><?= $data['diterima'] ?></span></p>
        <p class="content"><?= $data['jml_lbr'] ?> lembar nota No. <span class="underline"><?= $data['no_invoice'] ?></span>, tanggal <span class="underline"><?= $data['tanggal_inv'] ?></span> sejumlah Rp <span class="underline"><?= $nominal ?></span></p>
        <p class="content">Terbilang: <span class="underline"><?= $terbilang_nominal ?></span></p>
        <p class="content">Catatan: <span class="underline"><?= $data['catatan'] ?></span></p>
        <p class="content">Pengambilan Inkaso <br> Tanggal <span class="underline"><?= date("Y-m-d") ?></span></p>

        <div class="signature" style=" text-align: right;">
            <p>Semarang, <span class="underline">.......................................................</span></p>
            <p>Penerima Nota</p>
            <br><br>
            <p>( ____________________ )</p>
        </div>
    </div>

    <!-- Tombol Print -->
    <button class="no-print" onclick="window.print()">Print Tanda Terima</button>

</body>

</html>