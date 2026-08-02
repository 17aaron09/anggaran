<?php
include "../../koneksi.php";

// Ambil data pengguna berdasarkan ID
if (isset($_GET['id_user'])) {
    $id_user = (int) $_GET['id_user'];
    $sql = "SELECT * FROM users WHERE id_user = $id_user";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();
}

// Proses update data pengguna
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $jabatan = $_POST['jabatan'];
    $no_telp = $_POST['no_telp'];

    $update_sql = "UPDATE users SET username = '$username', jabatan = '$jabatan', no_telp = '$no_telp' WHERE id_user = $id_user";
    
    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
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
    <title>Edit Pengguna</title>

    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
</head>

<body id="page-top">
    <!-- Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include "../../sidebar.php"; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <!-- Main Content -->
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="card shadow-lg border-0 rounded-lg">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">Edit Pengguna</h3>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="form-group">
                                            <label>Username:</label>
                                            <input type="text" name="username" class="form-control"
                                                value="<?= $user['username']; ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label>Jabatan:</label>
                                            <select name="jabatan" class="form-control" required>
                                                <option value="superadmin"
                                                    <?= $user['jabatan'] == 'superadmin' ? 'selected' : ''; ?>>
                                                    Superadmin</option>
                                                <option value="jenjang"
                                                    <?= $user['jabatan'] == 'jenjang' ? 'selected' : ''; ?>>Jenjang
                                                </option>
                                                <option value="manajer"
                                                    <?= $user['jabatan'] == 'manajer' ? 'selected' : ''; ?>>Manajer
                                                </option>
                                                <option value="keuangan"
                                                    <?= $user['jabatan'] == 'keuangan' ? 'selected' : ''; ?>>Keuangan
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>No. Telepon:</label>
                                            <input type="text" name="no_telp" class="form-control"
                                                value="<?= $user['no_telp']; ?>">
                                        </div>

                                        <div class="form-group text-center">
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Main Content -->

            </div>
        </div>
    </div>

    <!-- SB Admin 2 JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php $conn->close(); ?>