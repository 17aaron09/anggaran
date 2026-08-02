<?php
include "../../koneksi.php";

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari tabel users
$sql = "SELECT * FROM users WHERE status_hapus = 0";
$result = $conn->query($sql);

// Proses update status_hapus menjadi 1
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id_user = (int) $_POST['delete_id'];
    $update_sql = "UPDATE users SET status_hapus = '1' WHERE id_user = $id_user";
    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Akun berhasil dihapus!'); window.location.href='index.php';</script>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna</title>

    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include "../../sidebar.php"; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h2 class="mb-4">Daftar Pengguna</h2>
                    <div class="card shadow">
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Password</th>
                                        <th>Level Akses</th>
                                        <th>No. Telepon</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($user = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $user['id_user']; ?></td>
                                        <td><?= $user['username']; ?></td>
                                        <td><a href="password.php?id=<?= $user['id_user']; ?>"
                                                class="btn btn-warning btn-sm text-dark"><i class="fas fa-key"></i> Ubah
                                                Password</a></td>
                                        <td><?= $user['jabatan']; ?></td>
                                        <td><?= $user['no_telp'] ?: '-'; ?></td>
                                        <td>
                                            <a href="edit_user.php?id_user=<?= $user['id_user']; ?>"
                                                class="btn btn-success btn-sm"><i class="fas fa-edit"></i> Edit</a>
                                            <button class="btn btn-danger btn-sm"
                                                onclick="confirmDelete(<?= $user['id_user']; ?>)"><i
                                                    class="fas fa-trash"></i> Hapus</button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus akun ini?
                </div>
                <div class="modal-footer">
                    <form method="POST">
                        <input type="hidden" name="delete_id" id="delete_id">
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

    <script>
    function confirmDelete(id) {
        document.getElementById('delete_id').value = id;
        $('#deleteModal').modal('show'); // Menampilkan modal
    }

    // Tutup modal secara manual jika tombol batal atau X ditekan
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelector(".cancel").addEventListener("click", function() {
            $('#deleteModal').modal('hide'); // Menutup modal secara manual
        });

        document.querySelector(".close").addEventListener("click", function() {
            $('#deleteModal').modal('hide'); // Menutup modal saat klik tombol X
        });
    });
    </script>

</body>

</html>

<?php $conn->close(); ?>