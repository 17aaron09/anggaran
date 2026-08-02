<?php

session_start();
include "../koneksi.php";
$id_kasbon = $_GET['id_kasbon'];
$id_user =  $_SESSION['id_user'];
$query_jenjang = mysqli_query($conn, "SELECT * from jenjang where id_user = '$id_user' ");
$row_jenjang = mysqli_fetch_array($query_jenjang);

$query = mysqli_query($conn, "SELECT * from kasbon where id_kasbon = '$id_kasbon'
");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form bukti terima</title>
    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>

<body>
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div class="container mt-5">
                <h2 class="text-center h3 mb-4 font-weight-bold text-gray-800">Tabel Kasbon</h2>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h4 class="m-0 font-weight-bold text-primary">Form Bukti Terima</h4>
                    </div>
                    <form action="proses_bukti_terima.php" method="post" enctype="multipart/form-data">
                        <?php
                            $row_lpj = mysqli_fetch_array($query);
                        ?>
                        <div class="card-body">
                            <h5 class="mb-4 text-gray-800">Bukti Terima</h5>
                            <div class="mb-3">
                                <label for="id_kasbon" class="form-label text-gray-800">ID kasbon</label>
                                <input type="text" class="form-control text-gray-800" id="id_kasbon" name="id_kasbon"
                                    value="<?php echo $row_lpj['id_kasbon']; ?>" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="bukti_terima" class="form-label text-gray-800">Bukti Terima</label>
                                <input type="file" class="form-control text-gray-800" id="bukti_terima"
                                    name="bukti_terima" accept="image/jpeg, image/png, image/gif" required>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-success">Edit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SB Admin 2 and JS Dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js"></script>


</body>

</html>