<?php
include "../../koneksi.php";
$sql = "SELECT * FROM inkaso WHERE status_hapus='0'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Inkaso</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include "../../sidebar.php";?>
        <div class="container-fluid">
            <h1 class="h3 mb-2 text-gray-800">Data Inkaso</h1>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tabel Inkaso</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>ID Inkaso</th>
                                    <th>ID Pemohon</th>
                                    <th>ID Proposal</th>
                                    <th>Tanggal Inkaso</th>
                                    <th>Diterima</th>
                                    <th>Jumlah Lembar</th>
                                    <th>No Invoice</th>
                                    <th>Tanggal Invoice</th>
                                    <th>Nominal</th>
                                    <th>Catatan</th>
                                    <th>Status</th>
                                    <th>Nomor Rekening</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td>{$row["id_inkaso"]}</td>";
                                        echo "<td>{$row["nama_pemohon"]}</td>";
                                        echo "<td>{$row["id_proposal"]}</td>";
                                        echo "<td>{$row["tanggal_inkaso"]}</td>";
                                        echo "<td>{$row["diterima"]}</td>";
                                        echo "<td>{$row["jml_lbr"]}</td>";
                                        echo "<td>{$row["no_invoice"]}</td>";
                                        echo "<td>{$row["tanggal_inv"]}</td>";
                                        echo "<td>{$row["nominal"]}</td>";
                                        echo "<td>{$row["catatan"]}</td>";
                                        echo "<td>{$row["status"]}</td>";
                                        echo "<td>";
                                        echo "<span>{$row['nama_bank']}"." "."{$row['nomor_rekening']}"." A/n "."{$row['pemilik_no_rek']}</span>";
                                        echo "</td>";
                                        echo "<td><a href='editinkaso.php?id_inkaso={$row["id_inkaso"]}' class='btn btn-warning btn-sm mb-3'><i class='fas fa-edit'></i></a><button type='button' class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#confirmDelete' data-id='{$row["id_inkaso"]}'><i class='fas fa-trash'></i></button></td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='16' class='text-center'>Tidak ada data</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                        <a href="deleted_inkaso.php" class="btn btn-sm btn-danger">
                            pulihkan data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="confirmDelete" tabindex="-1" aria-labelledby="confirmDeleteLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus data ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="deleteinkaso.php" method="POST">
                        <input type="hidden" name="id_inkaso" id="hapusId">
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
        $('#dataTable').DataTable({
            "order": [
                [2, "desc"]
            ],
            "paging": true,
            "searching": true,
            "info": true
        });
    });
    </script>
    <script>
    $('#confirmDelete').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var idInkaso = button.data('id');
        $(this).find('#hapusId').val(idInkaso);
    });
    </script>
</body>

</html>

<?php $conn->close(); ?>