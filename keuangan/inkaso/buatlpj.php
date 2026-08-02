<?php
include('../../koneksi.php');
session_start();

// Periksa apakah ada parameter id_inkaso
if (!isset($_GET['id_inkaso'])) {
    die("ID Inkaso tidak ditemukan.");
}

$id_inkaso = $_GET['id_inkaso'];

// Proses penyimpanan file ke database
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['lpj_file']) && $_FILES['lpj_file']['error'] === UPLOAD_ERR_OK) {
        // Ambil file
        $fileTmpPath = $_FILES['lpj_file']['tmp_name'];
        $fileSize = $_FILES['lpj_file']['size'];

        // Batasi ukuran file (maksimal 2MB)
        if ($fileSize <= 2 * 1024 * 1024) {
            // Ambil konten file dan encode menjadi BLOB
            $fileContent = addslashes(file_get_contents($fileTmpPath));

            // Update database dengan menyimpan file sebagai BLOB
            $stmt = $conn->prepare("UPDATE inkaso SET lpj = ? WHERE id_inkaso = ?");
            $stmt->bind_param('si', $fileContent, $id_inkaso);

            if ($stmt->execute()) {
                $message = "LPJ berhasil diunggah.";
            } else {
                $message = "Gagal mengunggah LPJ: " . $stmt->error;
            }
        } else {
            $message = "Ukuran file terlalu besar. Maksimal 2MB.";
        }
    } else {
        $message = "Gagal mengunggah file. Pastikan file diunggah dengan benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload LPJ</title>
    <!-- CSS Bootstrap dan SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <!-- Wrapper -->
    <div id="wrapper" class="d-flex">
        <!-- Sidebar -->
        <?php include('../../sidebar.php'); ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content" class="p-4">
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Upload LPJ</h1>

                    <!-- Tampilkan pesan jika ada -->
                    <?php if (isset($message)) : ?>
                        <div class="alert alert-info"><?= $message ?></div>
                    <?php endif; ?>

                    <!-- Form Upload -->
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group mb-3">
                            <label for="lpj_file">Pilih File LPJ</label>
                            <input type="file" class="form-control" id="lpj_file" name="lpj_file" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Wrapper -->



    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
