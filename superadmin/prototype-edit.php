<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";
$id_kasbon = $_GET['id_kasbon'];
$sql = "SELECT k.*, j.jenjang, u.username, lpj.* 
        FROM kasbon k
        LEFT JOIN users u ON k.nama_pengaju = u.id_user
        LEFT JOIN jenjang j ON u.id_user = j.id_user
        LEFT JOIN lpj ON k.id_kasbon = lpj.id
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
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
                            <form action="update_kasbon.php" method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="id_kasbon" class="form-label">ID Kasbon</label>
                                    <input type="text" class="form-control" id="id_kasbon" name="id_kasbon"
                                        value="<?= $row['id_kasbon']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="idproposal" class="form-label">ID Proposal</label>
                                    <input type="text" class="form-control" id="id_proposal" name="id_proposal"
                                        value="<?= $row['id_proposal']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama_pengaju" name="nama"
                                        value="<?= $row['nama_pengaju']; ?>" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="keperluan" class="form-label">Untuk Keperluan</label>
                                    <input type="text" class="form-control" id="keperluan" name="keperluan"
                                        value="<?= $row['keperluan']; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_kasbon">Tanggal Kasbon</label>
                                    <input type="date" class="form-control" id="tanggal_kasbon" name="tanggal_kasbon"
                                        value="<?= $row['tanggal_kasbon']; ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="jenjang" class="form-label">Jenjang</label>
                                    <input type="text" class="form-control" id="jenjang" name="jenjang"
                                        value="<?= $row['jenjang'] ?>" readonly>
                                </div>
                                <div class=" mb-3">
                                    <label for="nominal" class="form-label">Nominal Anggaran</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal"
                                        value="<?= formatRupiah($row['anggaran_proposal']); ?>">
                                </div>
                                <div class=" mb-3">
                                    <label for="nominal" class="form-label">Nominal</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal"
                                        value="<?= formatRupiah($row['nominal_kasbon']); ?>">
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
                                <!-- Tombol untuk buka modal upload -->
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#uploadLPJModal">
                                    <i class="fas fa-upload"></i> Upload LPJ
                                </button>

                                <div class="mb-3">
                                    <label>Status LPJ</label>
                                    <select class="form-control" name="lpj">
                                        <option value="pending" <?= ($row['lpj'] == 'pending') ? 'selected' : ''; ?>>
                                            Pending</option>
                                        <option value="setujui" <?= ($row['lpj'] == 'setujui') ? 'selected' : ''; ?>>
                                            Setujui</option>
                                        <option value="tampil" <?= ($row['lpj'] == 'tampil') ? 'selected' : ''; ?>>
                                            Buka akses</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label>Tanda Tangan</label>
                                    <input type="text" class="form-control" name="acc_kepsek"
                                        value="<?= $row['acc_kepsek']; ?>">
                                </div>

                                <div class="mb-3">
                                    <label>Status ACC Keuangan</label>
                                    <select class="form-control" name="status">
                                        <option value="pending" <?= ($row['status'] == 'pending') ? 'selected' : ''; ?>>
                                            Pending</option>
                                        <option value="setujui" <?= ($row['status'] == 'setujui') ? 'selected' : ''; ?>>
                                            Setujui</option>
                                        <option value="ditolak" <?= ($row['status'] == 'ditolak') ? 'selected' : ''; ?>>
                                            Tolak</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>Catatan</label>
                                    <input type="text" class="form-control" name="catatan"
                                        value="<?= $row['catatan']; ?>">
                                </div>
                                <div class="mb-3 mt-4">
                                    <div class="table-responsive">
                                        <table border="1" id="dataTable" class=" table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Sumber Anggaran</th>
                                                    <th>Kode Anggaran</th>
                                                    <th>Nominal</th>
                                                    <th>Jenjang</th>
                                                    <th>Keterangan</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include "../koneksi.php";
                                                $sql_rincian = mysqli_query($conn, "SELECT * FROM rincian_kasbon WHERE id_kasbon = '$id_kasbon'");

                                                while ($row_rincian = mysqli_fetch_assoc($sql_rincian)) { ?>
                                                <tr data-id="<?= $row_rincian['id_rincian']; ?>">
                                                    <td contenteditable="true" data-column="sumber_anggaran">
                                                        <?= $row_rincian['sumber_anggaran']; ?></td>
                                                    <td contenteditable="true" data-column="kode_anggaran">
                                                        <?= $row_rincian['kode_anggaran']; ?></td>
                                                    <td contenteditable="true" data-column="Nominal">
                                                        <?= $row_rincian['Nominal']; ?></td>
                                                    <td contenteditable="true" data-column="Jenjang">
                                                        <?= $row_rincian['Jenjang']; ?></td>
                                                    <td contenteditable="true" data-column="keterangan">
                                                        <?= $row_rincian['keterangan']; ?></td>
                                                    <td><button class="btn btn-danger btn-sm"
                                                            onclick="deleteItem(<?= $row_rincian['id_rincian']; ?>)">Delete</button>
                                                    </td>
                                                </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>

                                        <h3>Tambah Data</h3>
                                        <input type="hidden" id="id_kasbon" name="id_kasbon" value="<?= $id_kasbon ?>"
                                            readonly>

                                        <div id="formContainer">
                                            <div class="form-group">
                                                <label for="sumber_anggaran">Sumber Anggaran:
                                                    <input type="text" id="sumber_anggaran" name="sumber_anggaran"
                                                        class="form-control">
                                                </label>

                                                <label for="kode_anggaran">Kode Anggaran:
                                                    <input type="text" id="kode_anggaran" name="kode_anggaran"
                                                        class="form-control">
                                                </label>

                                                <label for="Nominal">Nominal:
                                                    <input type="number" id="Nominal" name="Nominal"
                                                        class="form-control">
                                                </label>

                                                <label for="Jenjang">Jenjang:
                                                    <input type="text" id="Jenjang" name="Jenjang" class="form-control">
                                                </label>

                                                <label for="keterangan">Keterangan:
                                                    <input type="text" id="keterangan" name="keterangan"
                                                        class="form-control">
                                                </label>

                                            </div>
                                        </div>
                                        <button onclick="addItem()" class="btn btn-primary btn-circle"> <i
                                                class="fas fa-plus"></i></button>

                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Metode Pengembalian</label>
                                    <select class="form-control" name="metode_pengembalian">
                                        <option value="">-- Belum Dipilih --</option>
                                        <option value="Transfer"
                                            <?= ($row['metode_pengembalian'] == "Transfer") ? "selected" : "" ?>>
                                            Transfer</option>
                                        <option value="Cash"
                                            <?= ($row['metode_pengembalian'] == "Cash") ? "selected" : "" ?>>Cash
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Bukti Pengembalian</label><br>
                                    <?php if (!empty($row['bukti_pengembalian'])): ?>
                                    <?php
                                    $file = $row['bukti_pengembalian'];
                                    $ext = pathinfo($file, PATHINFO_EXTENSION);

                                    if (in_array(strtolower($ext), ['jpg','jpeg','png','gif'])) {
                                        echo '<img src="../uploads/bukti_pengembalian/' . htmlspecialchars($file) . '" alt="Bukti" class="img-fluid mb-2" style="max-height:250px;">';
                                    } else {
                                        echo '<a href="../uploads/bukti_pengembalian/' . htmlspecialchars($file) . '" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-download"></i> Download Bukti</a>';
                                    }
                                    ?>
                                    <?php else: ?>
                                    <p class="text-muted">Belum ada bukti pengembalian</p>
                                    <?php endif; ?>

                                    <!-- Tombol ke halaman upload -->
                                    <a href="upload_bukti.php?id_kasbon=<?= $row['id_kasbon'] ?>"
                                        class="btn btn-secondary btn-sm mt-2">
                                        <i class="fas fa-upload"></i> Upload/Ganti Bukti
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-success">Ajukan</button>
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
    <!-- Modal Upload LPJ -->
    <div class="modal fade" id="uploadLPJModal" tabindex="-1" aria-labelledby="uploadLPJLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="upload_lpj.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadLPJLabel">Upload LPJ</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_kasbon" value="<?= $row['id_kasbon']; ?>">
                        <div class="mb-3">
                            <label for="file_lpj" class="form-label">Pilih File LPJ</label>
                            <input type="file" name="file_lpj" id="file_lpj" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- SB Admin 2 Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js">
    </script>
    <script>
    $(document).ready(function() {
        // Event listener untuk edit langsung di tabel
        $('#dataTable').on('blur', '[contenteditable="true"]', function() {
            let id = $(this).closest('tr').data('id');
            let column = $(this).data('column');
            let value = $(this).text();

            $.post('update_rincian.php', {
                id_rincian: id,
                column: column,
                value: value
            }, function(response) {
                console.log(response);
            });
        });
    });

    function addItem() {
        let id_kasbon = $('#id_kasbon').val(); // ← ambil id_kasbon yang benar
        let sumber_anggaran = $('#sumber_anggaran').val();
        let kode_anggaran = $('#kode_anggaran').val();
        let Nominal = $('#Nominal').val();
        let Jenjang = $('#Jenjang').val();
        let keterangan = $('#keterangan').val();

        $.post('add_rincian.php', {
            id_kasbon: id_kasbon,
            sumber_anggaran: sumber_anggaran,
            kode_anggaran: kode_anggaran,
            Nominal: Nominal,
            Jenjang: Jenjang,
            keterangan: keterangan
        }, function(response) {
            console.log(response);
            location.reload();
        });
    }



    function deleteItem(id) {
        $.post('delete_rincian.php', {
            id_rincian: id
        }, function() {
            location.reload();
        });
    }
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const uangTerima = <?= $row['nominal_kasbon'] ?>;
        const pengeluaranInput = document.getElementById('pengeluaran');
        const sisaInput = document.getElementById('sisa');

        pengeluaranInput.addEventListener('input', function() {
            const pengeluaranValue = parseFloat(pengeluaranInput.value.replace(/[^0-9]/g, '')) || 0;
            const sisa = uangTerima - pengeluaranValue;
            sisaInput.value = `Rp. ${sisa.toLocaleString('id-ID')}`;
        });
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>