<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";
$id_kasbon = mysqli_real_escape_string($conn, $_GET['id_kasbon']);
$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "SELECT * FROM kasbon WHERE id_kasbon = '$id_kasbon'");
$row_lpj = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Kas Bon Sementara</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">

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
        <h4 class="text-end"><span class="underline"><?php echo $row_lpj['id_kasbon']; ?></span></h4>
        <div class="header mb-3">
            <p>Perguruan Nusaputera Semarang</p>
            <p>Bukti Kas Bon Sementara</p>
        </div>
        <p class="text-end">Tanggal: <?= date("Y-m-d") ?></p>

        <div class="row">
            <!-- Kolom Bon Sementara -->
            <div class="col-md-6">
                <?php
                $qqq = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '{$row_lpj['nama_pengaju']}'");
                $rrr = mysqli_fetch_array($qqq);

                $qqqq = mysqli_query($conn, "SELECT * FROM jenjang WHERE id_user = '{$row_lpj['nama_pengaju']}'");
                $rrrr = mysqli_fetch_array($qqqq);
                ?>
                <div class="border p-3">
                    <h5>Bon Sementara</h5>
                    <p><strong>Nama:</strong> <?php echo $rrr['username']; ?></p>
                    <p><strong>Jenjang:</strong> <?php echo $rrrr['jenjang']; ?></p>
                    <p><strong>Nominal:</strong> <?php echo formatRupiah($row_lpj['nominal_kasbon']); ?></p>
                    <p><strong>Untuk keperluan:</strong></p>
                    <textarea rows="4" class="form-control" readonly><?php echo $row_lpj['keperluan']; ?></textarea>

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
                <?php
                $query_lpj = mysqli_query($conn, "SELECT * FROM lpj WHERE tipe_pembayaran = 'kasbon' AND id = '$id_kasbon'");
                $row = mysqli_fetch_array($query_lpj);
                ?>
                <div class="border p-3">
                    <h5>Penyelesaian</h5>
                    <p><strong>Tanggal:</strong> <?php echo $row['tanggal']; ?></p>
                    <p><strong>Terima Uang:</strong> <?php echo formatRupiah($row_lpj['nominal_kasbon']); ?></p>
                    <p><strong>Pengeluaran:</strong> <?php echo formatRupiah($row['pengeluaran']); ?></p>
                    <p><strong>Sisa (Kurang):</strong> <?php echo formatRupiah($row['sisa']); ?></p>

                    <div class="row text-center mt-4">
                        <div class="col">
                            <p>Yang menyerahkan:</p>
                            <br>
                            <br>
                            <br>
                            <span class="signature-line"></span>
                            <br>
                            <br>
                            <br>
                        </div>
                        <div class="col">
                            <p>Yang menerima <br>(Kasir):</p>
                            <br>
                            <br>
                            <span class="signature-line"></span>
                            <br>
                            <br>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mt-3" style="display: block !important;" id="buttons-container">
        <button class="btn btn-danger" onclick="history.back()">
            <i class="fas fa-arrow-left"></i> Kembali
        </button>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Print Tanda Terima
        </button>
    </div>
    <script>
        window.onbeforeprint = function() {
            document.getElementById('buttons-container').style.display = 'none';
        };
        window.onafterprint = function() {
            document.getElementById('buttons-container').style.display = 'block';
        };
    </script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

</body>

</html>