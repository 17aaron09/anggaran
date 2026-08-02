<?php
include "../koneksi.php";

function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "SELECT * FROM kasbon where acc_manajer is not null and acc_kepsek is not null OR STATUS = 'setujui'");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Data Kasbon</title>

    <!-- CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h6 class="h5 mt-3 text-gray-800">Tabel Data Kasbon</h6>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h3 class="m-0 text-primary mb-3">Daftar Kasbon</h3>
                            <a href="cetak.php" class="btn btn-primary btn-sm">Cetak Rekap Kasbon</a>
                            <a href="print_group_lpj.php" class="btn btn-primary btn-sm">Cetak Rekap LPJ</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="kasbonTable" class="table table-striped table-hover table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID Kasbon</th>
                                            <th>ID Proposal</th>
                                            <th>Tanggal</th>
                                            <th>Keperluan</th>
                                            <th>Anggaran Disetujui</th>
                                            <th>Anggaran Diminta</th>
                                            <th>Lampiran</th>
                                            <th>Status</th>
                                            <th>Setujui</th>
                                            <th>catatan</th>
                                            <th>LPJ</th>
                                            <th>Bukti Terima</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['id_kasbon']); ?></td>
                                            <td><?= htmlspecialchars($row['id_proposal']); ?></td>
                                            <td><?= htmlspecialchars($row['tanggal_kasbon']); ?></td>
                                            <td><?= htmlspecialchars($row['keperluan']); ?></td>
                                            <td><?= formatRupiah($row['anggaran_proposal']); ?></td>
                                            <td><?= formatRupiah($row['nominal_kasbon']); ?></td>
                                            <?php
                                                if ($row['lampiran']) {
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

                                                    echo "<td>
                                                        <a href='data:$mime_type;base64," . base64_encode($file_content) . "' download='$file_name' class='btn btn-primary btn-sm'>Download</a>
                                                    </td>";
                                                } else {
                                                ?>
                                            <td>
                                                <a href="https://be.nusaputera.id/proposal_manajerial/proposal_keuangan/read_all.php?kode=<?php echo $row['id_proposal']; ?>"
                                                    class="btn btn-primary btn-sm">
                                                    Lihat Lampiran
                                                </a>
                                            </td>
                                            <?php
                                                }
                                                ?>
                                            <?php
                                            $acc_kepsek = $row['acc_kepsek'];
                                            $acc_manajer = $row['acc_manajer'];

                                            // Menentukan status keuangan
                                            switch ($row['status']) {
                                                case 'pending':
                                                    $keuangan = "menunggu persetujuan";
                                                    break;
                                                case 'revisi':
                                                    $keuangan = "Revisi diterima";
                                                    break;
                                                case 'selesai':
                                                    $keuangan = "Selesai";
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
                                            if ($row['status'] == 'setujui' || $row['status'] == 'ditolak' || $row['status'] == 'revisi' || $row['status'] == 'selesai') {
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
                                            <td>
                                                <?php
                                                    if ($row['status'] == 'pending' || $row['status'] == 'revisi') {
                                                        echo '<a href="transfer.php?id_kasbon=' . $row['id_kasbon'] . '" class="btn btn-danger btn-sm">ACC</a>';
                                                    } elseif ($row['status'] == 'setujui') {
                                                        echo 'Sudah di ACC';
                                                    } elseif ($row['status'] == 'ditolak') {
                                                        echo "<span class='text-danger'>Kasbon ditolak</span>";
                                                    } elseif ($row['status'] == 'selesai') {
                                                        echo "<span class='text-success'>Selesai</span>";
                                                    } elseif ($row['status'] == '-'){
                                                        echo "<span class='badge bg-warning text-dark w-100'>Menunggu pengajuan</span>";
                                                    } else{
                                                        echo "<span class='badge bg-warning text-dark w-100'>Status <br> tidak diketahui <br> silakan hubungi <br> tim IT</span>";
                                                    }
                                                    ?>
                                            </td>
                                            <td><?= htmlspecialchars($row['catatan']); ?></td>
                                            <td>
                                                <?php
                                                    if ($row['lpj'] == 'pending') {
                                                        echo '<a href="rincian_keuangan.php?id_kasbon=' . $row['id_kasbon'] . '" class="btn btn-primary btn-sm">Rincian</a>';
                                                    } elseif ($row['lpj'] == 'setujui') {
                                                        echo 'Sudah Disetujui';
                                                    } elseif ($row['lpj'] == '-') {
                                                        echo '-';
                                                    } else {
                                                        echo "<span class='badge bg-warning text-dark w-100'>menunggu dikirim</span>";
                                                    }
                                                    ?>
                                            </td>
                                            <td>
                                                <?php
                                                    // Memeriksa apakah `bukti_terima_terima` adalah null
                                                    if ($row['bukti_terima_barang'] == null) {
                                                    ?>
                                                <!-- Menampilkan gambar 404 jika nilai null -->
                                                <img src="404.jpg" alt="Gambar Tidak Ditemukan"
                                                    style="max-width: 150px; height: auto;">
                                                <?php
                                                    } elseif (!empty($row['bukti_terima_barang'])) {
                                                    ?>
                                                <!-- Menampilkan gambar jika nilai tidak null -->
                                                <img src="../uploads/<?= htmlspecialchars($row['bukti_terima_barang']); ?>"
                                                    alt="Bukti Terima" style="max-width: 150px; height: auto;">
                                                <?php
                                                    }
                                                    ?>
                                            </td>

                                            <td>
                                                <a href="lihat_keuangan.php?id_kasbon=<?= $row['id_kasbon']; ?>"
                                                    class="btn btn-primary btn-sm">Lihat</a>

                                                <button class="btn btn-success btn-sm btn-selesai mt-3"
                                                    data-id="<?= $row['id_kasbon']; ?>" data-toggle="modal"
                                                    data-target="#modalSelesai">Selesai</button>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include "../footer.php"; ?>
        </div>
    </div>
    <div class="modal fade" id="modalSelesai" tabindex="-1" role="dialog" aria-labelledby="modalSelesaiLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah kamu yakin ingin menyelesaikan transaksi ini?
                </div>
                <div class="modal-footer">
                    <input type="hidden" id="kasbonIdSelesai" value="">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tidak</button>
                    <button type="button" class="btn btn-success" id="confirmSelesai">Ya, Selesaikan</button>
                </div>
            </div>
        </div>
    </div>


    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#kasbonTable').DataTable({
            order: [
                [2, "desc"]
            ],
            responsive: true,
            autoWidth: false,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
    </script>
    <script>
    $(document).on('click', '.btn-selesai', function() {
        var idKasbon = $(this).data('id');
        $('#kasbonIdSelesai').val(idKasbon);
    });

    $('#confirmSelesai').click(function() {
        var idKasbon = $('#kasbonIdSelesai').val();
        $.ajax({
            url: 'selesaikan_kasbon.php',
            type: 'POST',
            data: {
                id_kasbon: idKasbon
            },
            success: function(response) {
                $('#modalSelesai').modal('hide');
                alert('Transaksi diselesaikan!');
                location.reload(); // refresh halaman agar status diperbarui
            },
            error: function() {
                alert('Gagal menyelesaikan transaksi. Coba lagi nanti.');
            }
        });
    });
    </script>
</body>

</html>