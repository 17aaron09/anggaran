<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";
$id_kasbon = $_GET['id_kasbon'];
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

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Bukti Terima</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.1/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include "../sidebar.php"; ?>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">

                <div class="container-fluid">
                    <h2 class="text-center h3 mb-4 font-weight-bold text-gray-800">Detail Kasbon</h2>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h3 class="m-0 font-weight-bold text-primary">Form Edit Kasbon</h3>
                        </div>
                        <div class="card-body">
                            <form action="../jenjang/submit_lpj.php" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="id_kasbon" class="form-label">ID Kasbon</label>
                                    <input type="text" class="form-control" id="id_kasbon" name="id_kasbon"
                                        value="<?= $row['id_kasbon']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="idproposal" class="form-label">ID Proposal</label>
                                    <input type="text" class="form-control" id="idproposal" name="id_proposal"
                                        value="<?= $row['id_proposal']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama"
                                        value="<?= $_SESSION['username']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="keperluan" class="form-label">Untuk Keperluan</label>
                                    <input type="text" class="form-control" id="keperluan" name="keperluan"
                                        value="<?= $row['keperluan']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="jenjang" class="form-label">Jenjang</label>
                                    <input type="text" class="form-control" id="jenjang" name="jenjang"
                                        value="<?= $row['jenjang'] ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label>Keperluan</label>
                                    <div class="form-control" contenteditable="true" data-field="keperluan" readonly>
                                        <?= $row['keperluan'] ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="nominal" class="form-label">Nominal</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal"
                                        value="<?= formatRupiah($row['nominal_kasbon']); ?>" readonly>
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
                                        <a href="../proposal_keuangan/proposal_keuangan/read_all.php?kode=<?php echo $row['id_proposal']; ?>"
                                            class="btn btn-primary btn-sm">
                                            Lihat Lampiran
                                        </a>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div class="mb-3">
                                    <label>Tanda Tangan</label>
                                    <div class="form-control" data-field="acc_kepsek" readonly>
                                        <?= $row['acc_kepsek']?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label>Status ACC Keuangan</label>
                                    <div class="form-control" data-field="status" readonly>
                                        <?= $row['status']?>
                                    </div>
                                </div>
                                <div class="mb-3 mt-4">
                                    <div class="table-responsive">
                                        <table border="1" id="dataTable" class="table table-bordered table-hover">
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
                                                    $sql_rincian = mysqli_query($conn, "SELECT * FROM rincian_kasbon WHERE id_kasbon = '$id_kasbon'");
                                                    while ($row_rincian = mysqli_fetch_assoc($sql_rincian)) { ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($row_rincian['sumber_anggaran']); ?></td>
                                                    <td><?= htmlspecialchars($row_rincian['kode_anggaran']); ?></td>
                                                    <td><?= htmlspecialchars($row_rincian['Nominal']); ?></td>
                                                    <td><?= htmlspecialchars($row_rincian['Jenjang']); ?></td>
                                                    <td><?= htmlspecialchars($row_rincian['keterangan']); ?></td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <h4>penyelesaian</h4>

                                <div class="mb-3">
                                    <label>Nominal Kasbon</label>
                                    <div class="form-control" contenteditable="true" data-field="nominal_kasbon"
                                        readonly>
                                        <?= $row['nominal_kasbon'] ?>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="pengeluaran" class="form-label">Pengeluaran</label>
                                    <input type="text" class="form-control" id="pengeluaran" name="pengeluaran"
                                        required>
                                </div>
                                <div class="mb-3">
                                    <label for="sisa" class="form-label">Sisa</label>
                                    <input type="text" class="form-control" id="sisa" name="sisa" readonly>
                                </div>
                                <!--<div id="kasbonTambahanDiv" style="display: none;" class="mt-3">
                                    <a href="kasbon_tambahan.php?id_kasbon=<?= $row['id_kasbon']; ?>"
                                        class="btn btn-warning">
                                        Tambah Kasbon
                                    </a>
                                </div>-->

                                <div class="d-flex align-items-center mb-4">
                                    <div class="me-3">
                                        <i class="fas fa-file-excel fa-4x text-success"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1 text-dark">
                                            Silakan kumpulkan laporan realisasi anggaran.
                                            <br> Klik tombol di bawah untuk mengunduh template Excel.
                                        </p>
                                        <a href="../assets/templates/template_laporan.xlsx" download
                                            class="btn btn-success btn-icon-split">
                                            <span class="icon text-white-50">
                                                <i class="fas fa-download"></i>
                                            </span>
                                            <span class="text">Download Template Excel</span>
                                        </a>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="file_lpj" class="form-label">Upload Laporan Realisasi Anggaran</label>
                                    <input type="file" class="form-control" name="file_lpj" id="file_lpj" required>
                                </div>

                                <div class="mb-3">
                                    <label for="metode_pengembalian" class="form-label">Metode Pengembalian</label>
                                    <select class="form-control" id="metode_pengembalian" name="metode_pengembalian"
                                        required>
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="Transfer">Transfer</option>
                                        <option value="Cash">Cash</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="buktiPengembalianDiv" style="display:none;">
                                    <label for="bukti_pengembalian" class="form-label">Upload Bukti Pengembalian</label>
                                    <input type="file" class="form-control" id="bukti_pengembalian"
                                        name="bukti_pengembalian">
                                </div>

                                <button type="submit" class="btn btn-primary">Ajukan</button>
                            </form>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Content Wrapper -->
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- SB Admin 2 Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.1/js/sb-admin-2.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const uangTerima = <?= $row['nominal_kasbon'] ?>;
        const pengeluaranInput = document.getElementById('pengeluaran');
        const sisaInput = document.getElementById('sisa');

        pengeluaranInput.addEventListener('input', function() {
            const pengeluaranValue = parseFloat(pengeluaranInput.value.replace(
                /[^0-9]/g, '')) || 0;
            const sisa = uangTerima - pengeluaranValue;
            sisaInput.value = `Rp. ${sisa.toLocaleString('id-ID')}`;
            const kasbonTambahanDiv = document.getElementById('kasbonTambahanDiv');
            if (sisa < 0) {
                kasbonTambahanDiv.style.display = 'block';
            } else {
                kasbonTambahanDiv.style.display = 'none';
            }

        });
    });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const uangTerima = <?= $row['nominal_kasbon'] ?>;
        const pengeluaranInput = document.getElementById('pengeluaran');
        const sisaInput = document.getElementById('sisa');
        const metodeSelect = document.getElementById('metode_pengembalian');
        const buktiDiv = document.getElementById('buktiPengembalianDiv');
        const buktiInput = document.getElementById('bukti_pengembalian');

        function updateSisa() {
            const pengeluaranValue = parseFloat(pengeluaranInput.value.replace(/[^0-9]/g, '')) || 0;
            const sisa = uangTerima - pengeluaranValue;
            sisaInput.value = `Rp. ${sisa.toLocaleString('id-ID')}`;

            // Jika sisa < 0, sembunyikan bukti pengembalian
            if (sisa < 0) {
                buktiDiv.style.display = 'none';
                buktiInput.required = false;
            } else {
                // Jika metode transfer dan sisa >= 0, tampilkan input
                if (metodeSelect.value === "Transfer") {
                    buktiDiv.style.display = 'block';
                    buktiInput.required = true;
                } else {
                    buktiDiv.style.display = 'none';
                    buktiInput.required = false;
                }
            }
        }

        // Event listener untuk pengeluaran dan metode pengembalian
        pengeluaranInput.addEventListener('input', updateSisa);
        metodeSelect.addEventListener('change', updateSisa);
    });
    </script>

</body>

</html>