<?php 
include "../../koneksi.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan id_inkaso ada di POST
    if (isset($_POST['id_inkaso'])) {
        $id_inkaso = $_POST['id_inkaso'];
        
        if (isset($_FILES['bukti_keperluan']) && $_FILES['bukti_keperluan']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['bukti_keperluan']['tmp_name'];
            $file_size = $_FILES['bukti_keperluan']['size'];
            $file_type = $_FILES['bukti_keperluan']['type'];

            // Batasi ukuran file (maksimal 2MB)
            if ($file_size <= 2 * 1024 * 1024) {
                // Validasi tipe file (misalnya hanya gambar)
                $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
                if (in_array($file_type, $allowed_types)) {
                    // Mengambil file konten sebagai biner
                    $file_content = file_get_contents($file_tmp); // Baca file biner tanpa addslashes()

                    // Query untuk insert data
                    $stmt = $conn->prepare("UPDATE inkaso SET bukti_keperluan = ? WHERE id_inkaso = ?");
                    $stmt->bind_param("si", $file_content, $id_inkaso);

                    // Eksekusi query
                    if ($stmt->execute()) {
                        $message = "File berhasil diunggah dan data disimpan.";
                    } else {
                        $message = "Terjadi kesalahan saat menyimpan data.";
                    }

                } else {
                    $message = "Tipe file tidak diperbolehkan. Hanya gambar (JPEG/PNG) atau PDF yang diperbolehkan.";
                }
            } else {
                $message = "Ukuran file terlalu besar. Maksimal 2MB.";
            }
        } else {
            $message = "Gagal mengunggah file. Pastikan file diunggah dengan benar.";
        }
    } else {
        $message = "ID Inkaso tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Bukti Keperluan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include('../../sidebar.php'); ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <h1 class="h3 mb-0 text-gray-800">Tambah Bukti Keperluan</h1>
                </nav>

                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Tambah Bukti Keperluan</h6>
                        </div>
                        <div class="card-body">
                            <?php if (isset($message)) : ?>
                                <div class="alert alert-info"><?php echo $message; ?></div>
                            <?php endif; ?>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="id_inkaso" value="<?php echo $_GET['id_inkaso']; ?>">
                                <div class="form-group">
                                    <label for="bukti_keperluan">Upload Bukti Keperluan</label>
                                    <input type="file" class="form-control" id="bukti_keperluan" name="bukti_keperluan" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
</body>

</html>
