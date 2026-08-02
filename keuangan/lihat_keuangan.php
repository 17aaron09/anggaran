<?php
session_start();
include "../koneksi.php";

if (!isset($_GET['id_kasbon']) || empty($_GET['id_kasbon'])) {
    die("ID kasbon tidak valid.");
}

$id_kasbon = $_GET['id_kasbon'];

// Query untuk mengambil data kasbon
$sql = "SELECT k.*, j.jenjang, u.username 
        FROM kasbon k
        LEFT JOIN users u ON k.nama_pengaju = u.id_user
        LEFT JOIN jenjang j ON u.id_user = j.id_user
        WHERE k.id_kasbon = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_kasbon);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

$id_proposal = $row['id_proposal'];

if (!$row) {
    die("Data kasbon tidak ditemukan.");
}

// Query untuk mengambil data LPJ
$query_lpj = mysqli_prepare($conn, "SELECT * FROM lpj WHERE tipe_pembayaran = 'kasbon' AND id = ?");
mysqli_stmt_bind_param($query_lpj, "i", $id_kasbon);
mysqli_stmt_execute($query_lpj);
$lpj_result = mysqli_stmt_get_result($query_lpj);
$lpj_row = mysqli_fetch_assoc($lpj_result);

// Fungsi format rupiah
function formatRupiah($angka)
{
    return number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan LPJ</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Laporan LPJ</h1>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Detail Kasbon</h6>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">ID Kasbon</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($row['id_kasbon'] ?? '') ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">ID Proposal</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($row['id_proposal'] ?? '') ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Kasbon</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($row['tanggal_kasbon'] ?? '') ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nama Pengaju</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($row['username'] ?? '') ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Jenjang</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($row['jenjang'] ?? '') ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Keperluan</label>
                                    <textarea class="form-control" rows="3"
                                        readonly><?= htmlspecialchars($row['keperluan'] ?? '') ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Anggaran Proposal</label>
                                    <input type="text" class="form-control"
                                        value="<?= formatRupiah($row['anggaran_proposal'] ?? 0) ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Nominal Kasbon</label>
                                    <input type="text" class="form-control"
                                        value="<?= formatRupiah($row['nominal_kasbon'] ?? 0) ?>" readonly>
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
                                <div class="mb-3">
                                    <label>Lampiran</label>
                                    <?php
                                    if (!empty($row['lampiran'])) {
                                        $file_content = $row['lampiran'];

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

                                        $file_name = "lampiran_{$row['id_kasbon']}.$ext";
                                    ?>
                                    <div><a href="data:<?= $mime_type ?>;base64,<?= base64_encode($file_content) ?>"
                                            download="<?= $file_name ?>" class="btn btn-primary btn-sm">Download</a>
                                    </div>
                                    <?php
                                    } else {
                                    ?>
                                    <div>
                                        <a href="https://be.nusaputera.id/proposal_manajerial/proposal_keuangan/read_all.php?kode=<?php echo $row['id_proposal']; ?>"
                                            class="btn btn-primary btn-sm">
                                            Lihat Lampiran
                                        </a>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="mb-3">
                                    <label for="pengeluaran" class="form-label">Pengeluaran</label>
                                    <input type="text" class="form-control" id="pengeluaran" name="pengeluaran"
                                        value="<?= isset($lpj_row['pengeluaran']) ? formatRupiah($lpj_row['pengeluaran']) : formatRupiah(0); ?>"
                                        readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Sisa</label>
                                    <input type="text" class="form-control"
                                        value="<?= formatRupiah($lpj_row['sisa'] ?? 0) ?>" readonly>
                                </div>
                                <?php if (isset($lpj_row['sisa']) && $lpj_row['sisa'] < 0): ?>
                                <div class="mb-3">
                                    <label class="form-label">Kasbon Tambahan</label><br>
                                    <a href="../keuangan/lihat_tambahan.php?id_kasbon=<?= $row['id_kasbon']; ?>"
                                        class="btn btn-primary btn-sm">
                                        Lihat Kasbon Tambahan
                                    </a>
                                </div>
                                <?php endif; ?>

                                <?php if (!empty($row['file_lpj'])): ?>
                                <div class="mb-3">
                                    <label class="form-label">Laporan Realisasi Anggaran</label><br>
                                    <a href="../uploads/lpj/<?= $row['file_lpj']; ?>" download
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-download"></i> Download Laporan Realisasi Anggaran
                                    </a>
                                </div>
                                <?php else: ?>
                                <div class="mb-3 text-muted">
                                    <i class="fas fa-exclamation-circle"></i> Belum ada laporan LPJ yang diupload.
                                </div>
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label>Tanda Tangan</label>
                                    <input type="text" class="form-control" value="<?= $row['acc_kepsek'] ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label>Status ACC Keuangan</label>
                                    <input type="text" class="form-control" value="<?= $row['status'] ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">LPJ</label>
                                    <a href="../keuangan/rincian_keuangan.php?id_kasbon=<?php echo $row['id_kasbon']; ?>"
                                        class="btn btn-primary btn-sm">
                                        Lihat LPJ
                                    </a>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Bukti Terima</label>
                                    <br>
                                    <?php if (!empty($row['bukti_terima_barang'])): ?>
                                    <img src="../uploads/<?= htmlspecialchars($row['bukti_terima_barang']) ?>"
                                        alt="Bukti Terima" class="img-fluid">
                                    <?php else: ?>
                                    <p class="text-muted">Tidak ada bukti terima</p>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Metode Pengembalian</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($lpj_row['metode_pengembalian'] ?? '-') ?>"
                                        readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Bukti Pengembalian</label><br>
                                    <?php if (!empty($lpj_row['bukti_pengembalian'])): ?>
                                    <?php
                                    $file = $lpj_row['bukti_pengembalian'];
                                    $ext = pathinfo($file, PATHINFO_EXTENSION);

                                    if (in_array(strtolower($ext), ['jpg','jpeg','png','gif'])) {
                                        // tampilkan gambar langsung
                                        echo '<img src="../uploads/bukti_pengembalian/' . htmlspecialchars($file) . '" alt="Bukti Pengembalian" class="img-fluid">';
                                    } else {
                                        // tampilkan link download
                                        echo '<a href="../uploads/bukti_pengembalian/' . htmlspecialchars($file) . '" download class="btn btn-primary btn-sm">
                                                <i class="fas fa-download"></i> Download Bukti
                                            </a>';
                                    }
                                    ?>
                                    <?php else: ?>
                                    <p class="text-muted">Tidak ada bukti pengembalian</p>
                                    <?php endif; ?>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
</body>

</html>