<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";

$id_kasbon = mysqli_real_escape_string($conn, $_GET['id_kasbon']);

// Ambil semua data yang dibutuhkan dalam satu query
$query = mysqli_query($conn, "
    SELECT 
        k.id_kasbon,
        kt.keperluan,
        kt.nominal_kasbon,
        j.jenjang,
        u.username,
        u.id_user AS nama_pengaju,
        l.tanggal AS tanggal_lpj,
        l.pengeluaran,
        l.sisa
    FROM kasbon k
    LEFT JOIN kasbon_tambahan kt ON k.id_kasbon = kt.id_kasbon
    LEFT JOIN users u ON k.nama_pengaju = u.id_user
    LEFT JOIN jenjang j ON u.id_user = j.id_user
    LEFT JOIN lpj l ON k.id_kasbon = l.id AND l.tipe_pembayaran = 'kasbon'
    WHERE k.id_kasbon = '$id_kasbon'
");

$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Bukti Kas Bon Sementara</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <style>
    @media print {
        .no-print {
            display: none !important;
        }
    }

    .container {
        max-width: 900px;
        padding: 20px;
    }

    .header {
        text-align: center;
        font-weight: bold;
        text-transform: uppercase;
    }

    .signature-line {
        margin-top: 40px;
        border-top: 1px solid black;
        width: 100%;
        display: block;
    }

    textarea {
        width: 100%;
        resize: none;
    }
    </style>
</head>

<body>
    <div class="container mt-4 text-dark">
        <h4 class="text-end"><span class="underline"><?= $row['id_kasbon']; ?></span></h4>
        <div class="header mb-3">
            <p>Perguruan Nusaputera Semarang</p>
            <p>Bukti Kas Bon Tambahan</p>
        </div>
        <p class="text-end">Tanggal: <?= date("Y-m-d") ?></p>

        <div class="row">
            <!-- Kolom Bon Sementara -->
            <div class="col-md-6">
                <div class="border p-3">
                    <h5>Bon Sementara</h5>
                    <p><strong>Nama:</strong> <?= $row['username']; ?></p>
                    <p><strong>Jenjang:</strong> <?= $row['jenjang']; ?></p>
                    <p><strong>Nominal:</strong> <?= formatRupiah($row['nominal_kasbon']); ?></p>
                    <p><strong>Untuk keperluan:</strong></p>
                    <textarea rows="4" class="form-control" readonly><?= $row['keperluan']; ?></textarea>

                    <table class="table table-bordered mt-3">
                        <thead class="table-light">
                            <tr>
                                <th>Disetujui</th>
                                <th>Diketahui</th>
                                <th>Diterima</th>
                                <th>Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-4"></td>
                                <td class="py-4"></td>
                                <td class="py-4"></td>
                                <td class="py-4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Kolom Penyelesaian -->
            <div class="col-md-6">
                <div class="border p-3">
                    <h5>Penyelesaian</h5>
                    <p><strong>Tanggal:</strong> </p>
                    <p><strong>Terima Uang:</strong> </p>
                    <p><strong>Pengeluaran:</strong> </p>
                    <p><strong>Sisa (Kurang): </strong> </p>

                    <div class="row text-center mt-4">
                        <div class="col">
                            <p>Yang menyerahkan:</p><br><br><br>
                            <span class="signature-line"></span><br><br><br>
                        </div>
                        <div class="col">
                            <p>Yang menerima <br>(Kasir):</p><br><br>
                            <span class="signature-line"></span><br><br><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3" id="buttons-container">
            <button class="btn btn-danger" onclick="history.back()">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <button class="btn btn-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Print Tanda Terima
            </button>
        </div>
    </div>

    <script>
    window.onbeforeprint = function() {
        document.getElementById('buttons-container').style.display = 'none';
    };
    window.onafterprint = function() {
        document.getElementById('buttons-container').style.display = 'block';
    };
    </script>
</body>

</html>