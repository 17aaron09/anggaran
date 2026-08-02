<?php

use function PHPSTORM_META\elementType;

include "../koneksi.php";
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
$id_user = $_SESSION['id_user'];
$id_kasbon = $_GET['id_kasbon'];

$query = mysqli_query($conn, "SELECT * from kasbon where id_kasbon = '$id_kasbon'");
$row = mysqli_fetch_array($query);
$id_proposal = $row['id_proposal'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data Kasbon</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Tabel Data Kasbon</h1>

                    <!-- Form Input Kasbon -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data Kasbon</h6>
                        </div>
                        <div class="card-body">
                            <form action="proses_transfer.php" method="POST">
                                <div class="mb-3">
                                    <label for="id_kasbon" class="form-label">id kasbon</label>
                                    <input type="text" class="form-control" id="id_kasbon" name="id_kasbon"
                                        value="<?php echo $row['id_kasbon']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="idproposal" class="form-label">id proposal</label>
                                    <input type="text" class="form-control" id="idproposal" name="id_proposal"
                                        value="<?php echo $row['id_proposal']; ?>" readonly>
                                </div>
                                <?php
                                $querry = mysqli_query($conn, "SELECT * from users where id_user = '$row[nama_pengaju]'");
                                $roww = mysqli_fetch_array($querry);
                                ?>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        value="<?php echo $roww['username']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="keperluan" class="form-label">Untuk Keperluan</label>
                                    <input type="text" class="form-control" id="keperluan" name="keperluan"
                                        value="<?php echo $row['keperluan']; ?>" readonly>
                                </div>
                                <?php
                                $querryy = mysqli_query($conn, "SELECT * from jenjang where id_user = '$row[nama_pengaju]'");
                                $rowww = mysqli_fetch_array($querryy);
                                ?>
                                <div class="mb-3">
                                    <label for="jenjang" class="form-label">Jenjang</label>
                                    <input type="text" class="form-control" id="jenjang" name="jenjang"
                                        value="<?php echo $rowww['jenjang']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nominal" class="form-label">Nominal</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal"
                                        value="<?php echo formatRupiah($row['anggaran_proposal']); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nominalDiminta" class="form-label">Nominal Yang Diminta</label>
                                    <input type="text" class="form-control" id="nominalDiminta" name="nominal_diminta"
                                        value="<?php echo formatRupiah($row['nominal_kasbon']); ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <div class="table-responsive">
                                        <table id="kasbonTable" class="table table-striped table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Sumber Anggaran</th>
                                                    <th>Kode Anggaran</th>
                                                    <th>Nominal</th>
                                                    <th>Jenjang</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $sql_rincian = mysqli_query($conn, "SELECT sumber_anggaran, kode_anggaran, Nominal, Jenjang, keterangan FROM rincian_kasbon WHERE id_kasbon = '$id_kasbon'");

                                                while ($row_rincian = mysqli_fetch_assoc($sql_rincian)) { ?>
                                                <tr>
                                                    <td><?php echo $row_rincian['sumber_anggaran']; ?></td>
                                                    <td><?php echo $row_rincian['kode_anggaran']; ?></td>
                                                    <td><?php echo formatRupiah($row_rincian['Nominal']); ?></td>
                                                    <td><?php echo $row_rincian['Jenjang']; ?></td>
                                                    <td><?php echo $row_rincian['keterangan']; ?></td>
                                                </tr>
                                                <?php } ?>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- <div class="mb-3">
                                    <label for="lampiran" class="form-label">Lampiran</label>
                                    <input type="file" class="form-control" id="lampiran" name="lampiran" >
                                </div> -->
                                <div class="mb-3" id="catatanSection" style="display: none;">
                                    <label for="catatan" class="form-label">Catatan Penolakan</label>
                                    <textarea class="form-control" id="catatan" name="catatan" rows="3"
                                        placeholder="Tulis alasan penolakan..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary" name="terima">Transfer</button>
                                <button type="button" class="btn btn-danger" id="btnTolak">Tolak</button>
                                <button type="submit" class="btn btn-success d-none" name="tolak"
                                    id="submitTolakBtn">Konfirmasi Tolak</button>
                            </form>
                        </div>
                    </div>
                    <!-- Akhir Form -->

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#btnTolak').click(function() {
            $('#catatanSection').slideDown();
            $('#submitTolakBtn').removeClass('d-none');
            $(this).hide(); // sembunyikan tombol tolak awal
        });
    });
    </script>


</body>

</html>