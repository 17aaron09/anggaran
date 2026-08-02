<?php
include('../../koneksi.php');
session_start();

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inkaso</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include('../../sidebar.php'); ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Data Inkaso</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Daftar Inkaso</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID Inkaso</th>
                                            <th>Tanggal Inkaso</th>
                                            <th>Diterima dari</th>
                                            <th>Jumlah lembar</th>
                                            <th>Nomor nota</th>
                                            <th>Tanggal</th>
                                            <th>Nominal</th>
                                            <th>Catatan</th>
                                            <th>Nomor Rekening</th>
                                            <th>Status</th>
                                            <th>LPJ</th>
                                            <th>cetak kasbon</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $stmt = $conn->prepare("SELECT * FROM inkaso");
                                        
                                        
                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td>{$row['id_inkaso']}</td>";
                                                echo "<td>{$row['tanggal_inkaso']}</td>";
                                                echo "<td>{$row['diterima']}</td>";
                                                echo "<td>{$row['jml_lbr']}</td>";
                                                echo "<td>{$row['no_invoice']}</td>";
                                                echo "<td>{$row['tanggal_inv']}</td>";
                                                echo "<td>Rp " . number_format($row['nominal'], 0, ',', '.') . "</td>";
                                                echo "<td>{$row['catatan']}</td>";
                                                echo "<td>";
                                                if (empty($row['nomor_rekening'])) {
                                                    echo "<button class='btn btn-warning btn-sm text-dark' data-toggle='modal' data-target='#nomorRekeningModal' data-id_inkaso='{$row['id_inkaso']}' data-id_proposal='{$row['id_proposal']}' data-tanggal_inkaso='{$row['tanggal_inkaso']}' data-anggaran='{$row['anggaran']}'>Tambahkan Nomor Rekening</button>";
                                                } else {
                                                    echo "<span>{$row['nama_bank']}"." "."{$row['nomor_rekening']}"." A/n "."{$row['pemilik_no_rek']}</span>";
                                                }
                                                echo "</td>";
                                                if (strtolower($row['status']) == '-') {
                                                    echo "<td>
                                                        <button 
                                                            class='btn btn-success btn-sm approve-btn' 
                                                            data-id='{$row['id_inkaso']}'>
                                                            Setujui
                                                        </button>
                                                    </td>";
                                                } else {
                                                    echo "<td>{$row['status']}</td>";
                                                }
                                                // Kolom LPJ
                                                echo "<td>";
                                                if ($row['status'] === 'Setujui') { // Periksa apakah status adalah 'Setujui'
                                                    if (is_null($row['lpj']) || empty($row['lpj'])) { // Cek apakah LPJ kosong atau null
                                                        echo "<a href='buatlpj.php?id_inkaso={$row['id_inkaso']}' class='btn btn-warning btn-sm text-dark'>Upload LPJ</a>";
                                                    } else {
                                                        // Jika LPJ terisi, tampilkan tombol download
                                                        $file_content = $row['lpj'];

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

                                                        $file_name = "lpj_{$row['id_inkaso']}.$ext";

                                                        echo "<a href='data:$mime_type;base64," . base64_encode($file_content) . "' download='$file_name' class='btn btn-primary btn-sm'>Download LPJ</a>";
                                                    }
                                                } else {
                                                    echo "<span class='text-muted'>-</span>";
                                                }
                                                echo "</td>";
                                                echo "<td><a href='print.php?id_inkaso=" . $row['id_inkaso'] . "' class='btn btn-primary btn-sm'>Cetak</a></td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='9'>Tidak ada data</td></tr>";
                                        }
                                        ?>


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <a href="tambahinkaso.php" class="btn btn-sm btn-primary">Buat Inkaso</a>
                </div>
            </div>
            <?php include "../../footer.php"; ?>
        </div>
    </div>
    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Persetujuan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menyetujui inkaso ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" id="confirmApproveBtn" class="btn btn-primary">Setujui</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "order": [
                [1, "desc"]
            ]
        });

        let inkasoId; // Variable to store selected ID

        // When approve button is clicked
        $('.approve-btn').on('click', function() {
            inkasoId = $(this).data('id');
            $('#confirmModal').modal('show');
        });

        // When confirm approve button is clicked
        $('#confirmApproveBtn').on('click', function() {
            $.post('update_status.php', {
                id_inkaso: inkasoId,
                approve: true
            }, function(response) {
                location.reload(); // Reload page to update table
            });
        });
    });
    </script>

</body>

</html>