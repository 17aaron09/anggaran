<?php
include '../../koneksi.php';
session_start();

// Ambil data jenjang dari database
$queryJenjang = "SELECT * FROM daftar_jenjang";
$resultJenjang = mysqli_query($conn, $queryJenjang);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Inkaso</title>
    <!-- Include SB Admin 2 CSS from CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include('../../sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h1 class="h3 mb-0 text-gray-800">Tambah Data Inkaso</h1>
                </nav>
                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Data Inkaso</h6>
                        </div>
                        <div class="card-body">
                            <form action="fonnte_tambah_inkaso.php" method="POST" enctype="multipart/form-data">
                                <!-- Dropdown Jenjang -->
                                <div class="card-body">
                                    <label for="jenjang">Jenjang</label>
                                    <select class="form-control" id="jenjang" name="jenjang" required>
                                        <option value="">-- Pilih Jenjang --</option>
                                        <?php while ($row = mysqli_fetch_assoc($resultJenjang)) : ?>
                                            <option value="<?= $row['jenjang']; ?>" ><?= $row['jenjang']; ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="card-body">
                                    <form action="fonnte_tambah_inkaso.php" method="POST" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="tanggal_inkaso">Tanggal Inkaso</label>
                                            <input type="date" class="form-control" id="tanggal_inkaso" name="tanggal_inkaso" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="diterima">Diterima dari</label>
                                            <input type="text" class="form-control" id="diterima" name="diterima" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="jml_lbr">Jumlah Lembar</label>
                                            <input type="number" class="form-control" id="jml_lbr" name="jml_lbr" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="no_invoice">Nomor Invoice</label>
                                            <input type="text" class="form-control" id="no_invoice" name="no_invoice" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="tanggal_inv">Tanggal Invoice</label>
                                            <input type="date" class="form-control" id="tanggal_inv" name="tanggal_inv" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nominal">Nominal</label>
                                            <input type="number" class="form-control" id="nominal" name="nominal" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="catatan">Catatan</label>
                                            <textarea class="form-control" id="catatan" name="catatan"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="nama_bank">Nama Bank</label>
                                            <input type="text" class="form-control" id="nama_bank" name="nama_bank" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nomor_rekening">Nomor Rekening</label>
                                            <input type="text" class="form-control" id="nomor_rekening" name="nomor_rekening" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="pemilik_no_rek">Pemilik Rekening</label>
                                            <input type="text" class="form-control" id="pemilik_no_rek" name="pemilik_no_rek" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                                    </form>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
</body>

</html>