<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";
$id_kasbon = $_GET['id_kasbon'];
$id_user =  $_SESSION['id_user'];


$query = mysqli_query($conn, "SELECT * from kasbon where id_kasbon = '$id_kasbon'");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan LPJ</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <div id="wrapper" class="no-print"><?php include "../sidebar.php"; ?></div>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">

                    <div class="card shadow mb-4 mt-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">LPJ</h6>
                        </div>
                        <div class="card-body">
                            <?php
                            $row_lpj = mysqli_fetch_array($query);
                            ?>
                            <form action="proses_lpj.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <h4>BON</h4>
                                    <div class="mb-3">
                                        <label for="id_kasbon" class="form-label">ID kasbon</label>
                                        <input type="text" class="form-control" id="id_kasbon" name="id_kasbon"
                                            value="<?php echo $row_lpj['id_kasbon']; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="idproposal" class="form-label">ID Proposal</label>
                                        <input type="text" class="form-control" id="idproposal" name="id_proposal"
                                            value="<?php echo $row_lpj['id_proposal']; ?>" readonly>
                                    </div>
                                    <?php
                                    $qqq = mysqli_query($conn, "SELECT * from users where id_user = '$row_lpj[nama_pengaju]'");
                                    $rrr = mysqli_fetch_array($qqq)
                                    ?>
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama pengaju</label>
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            value="<?php echo $rrr['username']; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="keperluan" class="form-label">Untuk Keperluan</label>
                                        <input type="text" class="form-control" id="keperluan" name="keperluan"
                                            value="<?php echo $row_lpj['keperluan']; ?>" readonly>
                                    </div>
                                    <?php
                                    $qqqq = mysqli_query($conn, "SELECT * from jenjang where id_user = '$row_lpj[nama_pengaju]'");
                                    $rrrr = mysqli_fetch_array($qqqq);
                                    ?>
                                    <div class="mb-3">
                                        <label for="jenjang" class="form-label">dari Jenjang</label>
                                        <input type="text" class="form-control" id="jenjang" name="jenjang"
                                            value="<?php echo $rrrr['jenjang']; ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nominal" class="form-label">Nominal</label>
                                        <input type="text" class="form-control" id="nominal" name="nominal"
                                            value="<?php echo formatRupiah($row_lpj['anggaran_proposal']); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nominalDiminta" class="form-label">Nominal Yang Diminta</label>
                                        <input type="text" class="form-control" id="nominalDiminta"
                                            name="nominal_diminta"
                                            value="<?php echo formatRupiah($row_lpj['nominal_kasbon']); ?>" readonly>
                                    </div>

                                    <?php
                                    $query_lpj = mysqli_query($conn, "SELECT * from lpj where tipe_pembayaran = 'kasbon' and id = '$id_kasbon' ");
                                    $row = mysqli_fetch_array($query_lpj);
                                    ?>

                                    <?php
                                    if ($row_lpj['lampiran']) {
                                        $file_content = $row_lpj['lampiran'];
    
                                        // Deteksi MIME type menggunakan finfo
                                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                        $mime_type = finfo_buffer($finfo, $file_content);
                                        finfo_close($finfo);
    
                                        // Tentukan ekstensi file berdasarkan MIME type
                                        $ext = '';
                                        switch ($mime_type) {
                                            case 'image/jpeg':
                                                $ext = 'jpg';
                                                break;
                                            case 'application/pdf':
                                                $ext = 'pdf';
                                                break;
                                            case 'image/png':
                                                $ext = 'png';
                                                break;
                                            default:
                                                $ext = 'file'; // fallback
                                                break;
                                        }
    
                                        $file_name = "lampiran_{$row_lpj['id_kasbon']}.$ext";
    
                                        echo "<div class='mb-3 no-print'>
                                            <label for='lampiran' class='form-label'>Lampiran</label>
                                                            <a href='data:$mime_type;base64," . base64_encode($file_content) . "' download='$file_name' class='btn btn-primary btn-sm'>Download</a>
                                                        </div>";
                                    } else { ?>
                                    <div class="mb-3 no-print">
                                        <label for="lampiran" class="form-label">Lampiran</label>
                                        <a href="../proposal_keuangan/proposal_keuangan/read_all.php?kode=<?php echo htmlspecialchars($row_lpj['id_proposal']); ?>"
                                            class="btn btn-primary btn-sm">
                                            Lihat Lampiran
                                        </a>
                                    </div>
                                    <div class="mb-3">
                                        <div class="table-responsive">
                                            <table id="kasbonTable"
                                                class="table table-striped table-hover table-bordered">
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
                                            $sql_rincian = mysqli_query($conn, "SELECT sumber_anggaran, kode_anggaran, Nominal, Jenjang, keterangan FROM rincian_kasbon WHERE id_kasbon = '$row_lpj[id_kasbon]'");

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
                                        <?php } ?>
                                        <?php if (!empty($row_lpj['file_lpj'])): ?>
                                        <div class="mb-3">
                                            <label class="form-label">Laporan Realisasi Anggaran</label><br>
                                            <a href="../uploads/lpj/<?= $row_lpj['file_lpj']; ?>" download
                                                class="btn btn-primary btn-sm">
                                                <i class="fas fa-download"></i> Download Laporan Realisasi Anggaran
                                            </a>
                                        </div>
                                        <?php else: ?>
                                        <div class="mb-3 text-muted">
                                            <i class="fas fa-exclamation-circle"></i> Belum ada laporan yang
                                            diupload.
                                        </div>
                                        <?php endif; ?>
                                        <h4>penyelesaian</h4>

                                        <div class="mb-3">
                                            <label for="uang_terima" class="form-label">uang terima</label>
                                            <input type="text" class="form-control" id="uang_terima" name="uang_terima"
                                                value="<?php echo formatRupiah($row_lpj['nominal_kasbon']); ?>"
                                                readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="pengeluaran" class="form-label">pengeluaran</label>
                                            <input type="text" class="form-control" id="pengeluaran" name="pengeluaran"
                                                value="<?php echo formatRupiah($row['pengeluaran']); ?>" readonly>
                                        </div>
                                        <div class="mb-3">
                                            <label for="sisa" class="form-label">sisa</label>
                                            <input type="text" class="form-control" id="sisa" name="sisa"
                                                value="<?php echo formatRupiah($row['sisa']); ?>" readonly>
                                        </div>
                                        <?php if (isset($row['sisa']) && $row['sisa'] < 0): ?>
                                        <div class="mb-3">
                                            <label class="form-label">Kasbon Tambahan</label><br>
                                            <a href="lihat_tambahan.php?id_kasbon=<?= $row_lpj['id_kasbon']; ?>"
                                                class="btn btn-primary btn-sm">
                                                Lihat Kasbon Tambahan
                                            </a>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </form>
                            <a href="cetakkasbon.php?id_kasbon=<?php echo $row_lpj['id_kasbon']; ?>"
                                class="btn btn-success btn-sm">Print</a>

                        </div>
                    </div>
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
</body>

</html>