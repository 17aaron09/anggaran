<?php 
include "../koneksi.php";
// Query untuk mengambil data kasbon
$query = "SELECT * FROM kasbon where status_hapus = 1";
$result = mysqli_query($conn, $query);

// Simpan hasil query dalam array
$kasbon = [];
while ($row = mysqli_fetch_assoc($result)) {
    $kasbon[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kasbon</title>
    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <?php include "../sidebar.php"?>
        <!-- End of Sidebar -->

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Data Kasbon</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tabel Inkaso</h6>
                        </div>
                        <div class="card-body">
                            <table id="dataTable" class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID Kasbon</th>
                                        <th>ID Proposal</th>
                                        <th>Tanggal Kasbon</th>
                                        <th>Nama Pengaju</th>
                                        <th>Keperluan</th>
                                        <th>Anggaran Proposal</th>
                                        <th>Nominal Kasbon</th>
                                        <th>Status</th>
                                        <th>LPJ</th>
                                        <th>Pulihkan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kasbon as $row): ?>
                                    <tr>
                                        <td><?= $row['id_kasbon']; ?></td>
                                        <td><?= $row['id_proposal']; ?></td>
                                        <td><?= $row['tanggal_kasbon']; ?></td>
                                        <td><?= $row['nama_pengaju']; ?></td>
                                        <td><?= $row['keperluan']; ?></td>
                                        <td><?= number_format($row['anggaran_proposal'], 0, ',', '.'); ?></td>
                                        <td><?= number_format($row['nominal_kasbon'], 0, ',', '.'); ?></td>
                                        <td><?= $row['status']; ?></td>
                                        <td><?= $row['lpj']; ?></td>
                                        <td><button type='button' class='btn btn-success btn-sm' data-bs-toggle='modal'
                                                data-bs-target='#confirmDelete'
                                                data-id='<?php echo $row["id_kasbon"]; ?>'><i
                                                    class='fas fa-redo'></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <a href='index.php' class="btn btn-danger">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SB Admin 2 Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js">
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <div class="modal fade" id="confirmDelete" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pemulihan Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">Apakah Anda ingin pulihkan data ini?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="deletekasbon.php" method="POST">
                        <input type="hidden" name="id_kasbon" id="hapusId">
                        <input type="hidden" name="status_hapus" value="0">
                        <button type="submit" class="btn btn-success">Pulihkan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
        var idKasbon = button.data('id');
        $('#hapusId').val(idKasbon);
    });
    </script>
</body>

</html>