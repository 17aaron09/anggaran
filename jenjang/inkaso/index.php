<?php
include('../../koneksi.php');
session_start();
$id_user = $_SESSION['id_user'];
$query_jenjang = mysqli_query($conn, "SELECT * from jenjang where id_user = '$id_user'");
$row_jenjang = mysqli_fetch_array($query_jenjang);
$jenjang = $row_jenjang['jenjang'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inkaso</title>
    <!-- Include SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include('../../sidebar.php'); ?>
        <!-- Content Wrapper -->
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
                                        $stmt = $conn->prepare("SELECT * FROM inkaso WHERE id_proposal LIKE ?");
                                        $searchTerm = "%$jenjang%";
                                        $stmt->bind_param("s", $searchTerm);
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

                                                // Kolom Nomor Rekening
                                                echo "<td>";
                                                if (empty($row['nomor_rekening'])) {
                                                    echo "<button class='btn btn-warning btn-sm text-dark' data-toggle='modal' data-target='#nomorRekeningModal' data-id_inkaso='{$row['id_inkaso']}' data-id_proposal='{$row['id_proposal']}' data-tanggal_inkaso='{$row['tanggal_inkaso']}' data-anggaran='{$row['anggaran']}'>Tambahkan Nomor Rekening</button>";
                                                } else {
                                                    echo "<span>{$row['nama_bank']}"." "."{$row['nomor_rekening']}"." A/n "."{$row['pemilik_no_rek']}</span>";
                                                }
                                                echo "</td>";

                                                // Kolom Status
                                                echo "<td>";
                                                if ($row['status'] === 'Setujui') {
                                                    echo "<span class='badge badge-success'>Setujui</span>";
                                                } elseif ($row['status'] === '-') {
                                                    echo "<span class='badge badge-warning text-dark'>Pending</span>";
                                                } else {
                                                    echo $row['status'];
                                                }
                                                echo "</td>";


                                                // Kolom LPJ
                                                if ($row['status'] === 'Setujui') {
                                                    if (empty($row['lpj'])) {
                                                        echo "<td><a href='buatlpj.php?id_inkaso={$row['id_inkaso']}' class='btn btn-warning btn-sm text-dark'>Upload LPJ</a></td>";
                                                    } else {
                                                        $file_content = $row['lpj'];
                                                        $mime_type = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $file_content);
                                                        $ext = $mime_type === 'image/jpeg' ? 'jpg' : ($mime_type === 'application/pdf' ? 'pdf' : 'png');
                                                        $file_name = "lpj_{$row['id_inkaso']}.$ext";
                                                        echo "<td><a href='data:$mime_type;base64," . base64_encode($file_content) . "' download='$file_name' class='btn btn-primary btn-sm'>Download LPJ</a></td>";
                                                    }
                                                } else {
                                                    echo "<td><span class='text-muted'>-</span></td>";
                                                }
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
    
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
            "order": [[2, "desc"]]
            });
        });
    </script>

</body>

</html>
