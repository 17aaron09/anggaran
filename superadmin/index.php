<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";
$id_user =  $_SESSION['id_user'];

$query = mysqli_query($conn, "SELECT * from kasbon where status_hapus = 0");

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
                        <h3 class="text-primary">Selamat Datang <?php echo $_SESSION['username']; ?></h3>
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
                                        <th>cetak</th>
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
                                                        <a href='lampiran.php?id_kasbon=" . $row_proposal["id_kasbon"] . "' class='btn btn-warning btn-sm text-dark mt-3'>Edit</a>
                                                    </td>";

                                        } else {
                                        ?>
                                        <td>
                                            <a href="../proposal_keuangan/proposal_keuangan/read_all.php?kode=<?php echo $row_proposal['id_proposal']; ?>"
                                                class="btn btn-primary btn-sm">
                                                Lihat Lampiran
                                            </a>
                                            <a href="lampiran.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-warning btn-sm text-dark mt-3">edit</a>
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
                                                default:
                                                    $keuangan = "Status tidak diketahui, silakan hubungi tim IT";
                                                    break;
                                            }

                                            // Menentukan status akhir
                                            if ($row_proposal['status'] == 'setujui' || $row_proposal['status'] == 'ditolak') {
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
                                            if ($row_proposal['lpj'] == '-') {
                                            ?>
                                        <td>-</td>
                                        <?php
                                            } elseif ($row_proposal['lpj'] == 'tampil') {
                                            ?>
                                        <td><span class="badge bg-danger text-light w-100">menunggu dibuat</span></td>
                                        <?php
                                            } elseif ($row_proposal['lpj'] == 'pending' || $row_proposal['lpj'] == 'setujui') {
                                            ?>

                                        <td><a href="rincian_keuangan.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-primary btn-sm">
                                                Lihat LPJ
                                            </a></td>

                                        <?php
                                            }
                                            ?>


                                        <?php
                                            if ($row_proposal['bukti_terima_barang'] !== null) {
                                            ?>
                                        <td>
                                            <img src="../uploads/<?php echo $row_proposal['bukti_terima_barang']; ?>"
                                                style="max-width: 150px; height: auto;">
                                            <a href="bukti_terima.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-warning btn-sm text-dark mt-3">edit</a>
                                        </td>


                                        <?php
                                            } else {
                                            ?>
                                        <td><img src="404.jpg" alt="Gambar Tidak Ditemukan"
                                                style="max-width: 150px; height: auto;">
                                            <a href="bukti_terima.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-warning btn-sm text-dark mt-3">edit</a>

                                        </td>
                                        <?php
                                            }
                                            ?>
                                        <td>
                                            <a href="prototype-edit.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-warning btn-sm">
                                                <i class='fas fa-edit'></i>
                                            </a>

                                            <button type='button' class='btn btn-danger btn-sm mt-3'
                                                data-bs-toggle='modal' data-bs-target='#confirmDelete'
                                                data-id='<?php echo $row_proposal["id_kasbon"]; ?>'><i
                                                    class='fas fa-trash'></i></button>
                                        </td>
                                        <td>
                                            <?php
                                            if($row_proposal['lpj'] === 'setujui' || $row_proposal['lpj'] === 'pending'){
                                            ?>
                                            <a href="cetakkasbon.php?id_kasbon=<?php echo $row_proposal['id_kasbon']; ?>"
                                                class="btn btn-primary btn-sm">Cetak</a>
                                            <?php } ?>

                                        </td>
                                    </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <a href="deleted_kasbon.php" class="btn btn-sm btn-success">
                                pulihkan data
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Konfirmasi Hapus -->
    <!-- Modal Hapus -->
    <div class="modal fade" id="confirmDelete" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">Apakah Anda yakin ingin menghapus data ini?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="deletekasbon.php" method="POST">
                        <input type="hidden" name="id_kasbon" id="hapusId">
                        <input type="hidden" name="status_hapus" value="1">
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#kasbonTable').DataTable();
    });

    $('#confirmDelete').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var idKasbon = button.data('id');
        $('#hapusId').val(idKasbon);
    });
    </script>

</body>

</html>