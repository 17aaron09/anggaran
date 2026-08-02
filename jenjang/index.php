<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";
$id_user =  $_SESSION['id_user'];
$query_jenjang = mysqli_query($conn, "SELECT * from jenjang where id_user = '$id_user' ");
$row_jenjang = mysqli_fetch_array($query_jenjang);
$jenjang =  $row_jenjang['jenjang'];

$query = mysqli_query($conn, "SELECT * from kasbon where id_proposal like '%$jenjang%' and status_hapus = '0'
");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Kasbon</title>
    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>

<body>
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div class="container-fluid">
                <h2 class="text-center h3 mt-6 mb-4 font-weight-bold text-gray-800">Tabel Kasbon</h2>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h3 class="text-primary">Selamat Datang <?php echo $_SESSION['username']; ?> jenjang
                            <?php echo $jenjang; ?></h3>
                        <a href="tambah_kasbon.php" class="btn btn-primary btn-sm">Tambah Kasbon</a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="kasbonTable" class="table table-striped table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>ID Kasbon</th>
                                        <th>ID Proposal</th>
                                        <th>Tanggal Kasbon</th>
                                        <th>Keperluan</th>
                                        <th>Anggaran Yang Disetujui</th>
                                        <th>Nominal Kasbon</th>
                                        <th>Lampiran</th>
                                        <th>Status</th>
                                        <th>catatan</th>
                                        <th>LPJ</th>
                                        <th>Bukti Terima Barang</th>
                                        <th>Aksi</th>
                                </thead>

                                <tbody>
                                    <?php
                                    while ($row_proposal = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo $row_proposal['id_kasbon']; ?></td>
                                        <td><?php echo $row_proposal['id_proposal']; ?></td>
                                        <td><?php echo $row_proposal['tanggal_kasbon']; ?></td>
                                        <td><?php echo $row_proposal['keperluan']; ?></td>
                                        <td><?php echo formatRupiah($row_proposal['anggaran_proposal']); ?></td>
                                        <td><?php echo formatRupiah($row_proposal['nominal_kasbon']); ?></td>
                                        <?php
                                            if ($row_proposal['lampiran']) {
                                                $file_content = $row_proposal['lampiran'];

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

                                                $file_name = "lampiran_{$row_proposal['id_kasbon']}.$ext";

                                                echo "<td>
                                                        <a href='data:$mime_type;base64," . base64_encode($file_content) . "' download='$file_name' class='btn btn-primary btn-sm'>Download</a>
                                                    </td>";
                                            } else {
                                            ?>
                                        <td>
                                            <a href="https://be.nusaputera.id/proposal_manajerial/proposal_keuangan/read_all.php?kode=<?php echo $row_proposal['id_proposal']; ?>"
                                                class="btn btn-primary btn-sm">
                                                Lihat Lampiran
                                            </a>
                                        </td>
                                        <?php
                                            }
                                            ?>


                                        <?php
                                            $acc_kepsek = $row_proposal['acc_kepsek'];
                                            $acc_manajer = $row_proposal['acc_manajer'];

                                            // Menentukan status keuangan
                                            switch ($row_proposal['status']) {
                                                case 'pending':
                                                    $keuangan = "menunggu persetujuan";
                                                    break;
                                                case '-':
                                                    $keuangan = "-";
                                                    break;
                                                case 'setujui':
                                                    $keuangan = "Disetujui oleh manajer Keuangan";
                                                    break;
                                                case 'ditolak':
                                                    $keuangan = "Ditolak oleh manajer Keuangan";
                                                    break;
                                                case 'revisi':
                                                    $keuangan = "Hasil revisi terkirim";
                                                    break;
                                                default:
                                                    $keuangan = "Status tidak diketahui, silakan hubungi tim IT";
                                                    break;
                                            }

                                            // Menentukan status akhir
                                            if ($row_proposal['status'] == 'setujui' || $row_proposal['status'] == 'ditolak' || $row_proposal['status'] == 'revisi') {
                                                $status = $keuangan;
                                            } elseif (!empty($acc_kepsek) && empty($acc_manajer)) {
                                                $status = $acc_kepsek;
                                            } elseif (empty($acc_kepsek) && !empty($acc_manajer)) {
                                                $status = $acc_manajer;
                                            } elseif (!empty($acc_kepsek) && !empty($acc_manajer)) {
                                                $status = $acc_kepsek . ", " . $acc_manajer;
                                            } elseif (empty($acc_kepsek) && empty($acc_manajer)) {
                                                $status = $keuangan;
                                            } else {
                                                $status = "Status tidak diketahui, silakan hubungi tim IT";
                                            }

                                            // Tampilkan status
                                            // echo $status;
                                            ?>

                                        <td><?php echo $status; ?></td>
                                        <td><?php echo $row_proposal['catatan']; ?></td>
                                        <?php
                                        $lpj = $row_proposal['lpj'];
                                        $id_kasbon = $row_proposal['id_kasbon'];

                                        echo "<td>";

                                        switch ($lpj) {
                                            case '-':
                                                echo "-";
                                                break;
                                            case 'tampil':
                                                echo "<a href='form_lpj.php?id_kasbon=$id_kasbon' class='btn btn-sm btn-warning text-dark'>Lihat LPJ</a>";
                                                break;
                                            case 'pending':
                                                echo "<span class='badge bg-warning text-dark w-100'>Dikumpulkan</span>";
                                                break;
                                            case 'setujui':
                                                echo "<span class='badge bg-success text-light w-100'>Setujui</span>";
                                                break;
                                        }

                                        echo "</td>";
                                        ?>

                                        <?php
                                        $idKasbon = $row_proposal['id_kasbon'];
                                        $lpjStatus = $row_proposal['lpj'];
                                        $buktiTerima = $row_proposal['bukti_terima_barang'];
                                        ?>

                                        <td>
                                            <?php
                                            if ($lpjStatus === 'pending' && is_null($buktiTerima)) {
                                                // Tombol oranye
                                                echo '<a href="bukti_terima.php?id_kasbon=' . $idKasbon . '" class="btn btn-warning btn-sm text-dark">Lihat Bukti Terima Barang</a>';
                                            } elseif ($lpjStatus === 'setujui' && is_null($buktiTerima)) {
                                                // Tombol biru
                                                echo '<a href="bukti_terima.php?id_kasbon=' . $idKasbon . '" class="btn btn-sm btn-primary">Lihat Bukti Terima Barang</a>';
                                            } elseif (!is_null($buktiTerima)) {
                                                // Tampilkan gambar bukti
                                                echo '<img src="../uploads/' . $buktiTerima . '" style="max-width: 150px; height: auto;">';
                                            } else {
                                                // Gambar default 404
                                                echo '<img src="404.jpg" alt="Gambar Tidak Ditemukan" style="max-width: 150px; height: auto;">';
                                            }
                                            ?>
                                        </td>

                                        <td>
                                            <a href="lihat.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-primary btn-sm">Lihat</a>
                                            <?php if ($row_proposal['status'] == 'ditolak') : ?>
                                            <a href="revisi.php?id_kasbon=<?= $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-warning btn-sm mt-1">Revisi</a>
                                            <?php endif; ?>
                                            <?php
                                            if($row_proposal['lpj'] === 'setujui' || $row_proposal['lpj'] === 'pending'){
                                            ?>
                                            <a href="cetakkasbon.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-primary btn-sm mt-1">Cetak</a>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="permohonanModal" tabindex="-1" aria-labelledby="permohonanModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="permohonanModalLabel">Permohonan Anggaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="submit_permohonan.php" method="post" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="kodeAccounting" class="form-label">Kode Accounting Kasbon</label>
                                    <input type="text" class="form-control" id="kodeAccounting" name="kode_accounting"
                                        readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="idproposal" class="form-label">ID Proposal</label>
                                    <input type="text" class="form-control" id="idproposal" name="id_proposal" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="keperluan" class="form-label">Untuk Keperluan</label>
                                    <input type="text" class="form-control" id="keperluan" name="keperluan" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="jenjang" class="form-label">Jenjang</label>
                                    <input type="text" class="form-control" id="jenjang" name="jenjang" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nominal" class="form-label">Nominal</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="nominalDiminta" class="form-label">Nominal Yang Diminta</label>
                                    <input type="text" class="form-control" id="nominal" name="nominal_kasbon" required
                                        oninput="handleInputNominal()">
                                    <small id="errorNominal" class="text-danger d-none">Nominal yang diminta tidak boleh
                                        lebih besar dari nominal yang tersedia.</small>
                                </div>

                                <hr>
                                <h3>Rincian Kasbon</h3>
                                <div id="formContainer">
                                    <div class="form-group">

                                        <label>Sumber Anggaran: <input type="text" name="sumber_anggaran[]"
                                                class="form-control" required></label>
                                        <label>Kode Anggaran: <input type="text" name="kode_anggaran[]"
                                                class="form-control" required></label>
                                        <label>Nominal: <input type="number" name="nominal_rincian[]"
                                                class="form-control" required></label>
                                        <label>Jenjang: <input type="text" name="jenjang[]" class="form-control"
                                                value="<?php echo $jenjang; ?>" readonly></label>
                                        <label>Keterangan: <input type="text" name="keterangan[]" class="form-control"
                                                required></label>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-circle btn-success mt-2"
                                    onclick="addFormField()"><i class="fas fa-plus"></i></button>
                                <button type="button" class="btn btn-circle btn-danger mt-2"
                                    onclick="removeFormField()"><i class="fas fa-minus"></i></button>
                                <br><br>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-success">Ajukan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php include "../footer.php"; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function addFormField() {
        var formContainer = document.getElementById('formContainer');
        var newField = document.createElement('div');
        newField.className = 'form-group mt-2';
        newField.innerHTML = `
            <label>Sumber Anggaran: <input type="text" name="sumber_anggaran[]" class="form-control" required></label>
            <label>Kode Anggaran: <input type="text" name="kode_anggaran[]" class="form-control" required></label>
            <label>Nominal: <input type="number" name="nominal_rincian[]" class="form-control" required></label>
            <label>Jenjang: <input type="text" name="jenjang[]" class="form-control" value="<?php echo $jenjang; ?>" readonly></label>
            <label>Keterangan: <input type="text" name="keterangan[]" class="form-control" required></label>
        `;
        formContainer.appendChild(newField);
    }

    function removeFormField() {
        var formContainer = document.getElementById('formContainer');
        var fields = formContainer.getElementsByClassName('form-group');

        if (fields.length > 0) {
            formContainer.removeChild(fields[fields.length - 1]); // Hapus field terakhir
        }
    }
    </script>

    <script>
    function handleInputNominal() {
        // Menunda eksekusi format rupiah dan validasi untuk memberikan waktu pemrosesan
        setTimeout(function() {
            // Format Rupiah
            var nominalInput = document.getElementById('nominalDiminta');
            nominalInput.value = formatRupiah(nominalInput.value);

            // Validasi Nominal
            validateNominal();
        }, 0);
    }

    function formatRupiah(angka) {
        var angka_str = angka.replace(/\D/g, '');
        var format_angka = '';
        for (var i = angka_str.length - 1, j = 1; i >= 0; i--, j++) {
            format_angka = angka_str.charAt(i) + format_angka;
            if (j % 3 == 0 && i != 0) {
                format_angka = '.' + format_angka;
            }
        }
        return 'Rp. ' + format_angka;
    }

    function validateNominal() {
        var nominalAvailable = parseFloat(document.getElementById('nominal').value.replace(/\D/g, '')) || 0;
        var nominalRequested = parseFloat(document.getElementById('nominalDiminta').value.replace(/[^0-9]/g, '')) || 0;
        var errorElement = document.getElementById('errorNominal');

        if (nominalRequested < nominalAvailable) {
            errorElement.classList.remove('d-none');
            document.getElementById('nominalDiminta').classList.add('is-invalid');
        } else {
            errorElement.classList.add('d-none');
            document.getElementById('nominalDiminta').classList.remove('is-invalid');
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
    <script>
    // Populate modal fields
    var permohonanModal = document.getElementById('permohonanModal');
    permohonanModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var kodeAccounting = button.getAttribute('data-kodeAccounting');
        var idproposal = button.getAttribute('data-idproposal');
        var keperluan = button.getAttribute('data-keperluan');
        var jenjang = button.getAttribute('data-jenjang');
        var anggaran = button.getAttribute('data-anggaran');
        var nama = button.getAttribute('data-nama');

        document.getElementById('kodeAccounting').value = kodeAccounting;
        document.getElementById('idproposal').value = idproposal;
        document.getElementById('keperluan').value = keperluan;
        document.getElementById('jenjang').value = jenjang;
        document.getElementById('nominal').value = anggaran;
        document.getElementById('nama').value = nama;
    });
    </script>
    <!-- SB Admin 2 and JS Dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#kasbonTable').DataTable({
            "order": [
                [2, "desc"]
            ]
        });
    });
    </script>
</body>

</html>