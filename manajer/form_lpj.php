<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();

include "../koneksi.php";
$id_kasbon = $_GET['id_kasbon'];
$id_user = $_SESSION['id_user'];
$query_jenjang = mysqli_query($conn, "SELECT * FROM jenjang WHERE id_user = '$id_user'");
$row_jenjang = mysqli_fetch_array($query_jenjang);
$jenjang = $row_jenjang['jenjang'];

$query = mysqli_query($conn, "SELECT * FROM kasbon WHERE id_proposal LIKE '%$jenjang%' AND id_kasbon = '$id_kasbon'");
$row_lpj = mysqli_fetch_array($query);

if( $row_lpj === NULL){
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form LPJ</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- SB Admin 2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div class="container mt-5">
                <h2 class="text-center h3 mb-4 font-weight-bold text-gray-800">Form LPJ</h2>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h3>Isi Data LPJ</h3>
                    </div>
                    <div class="card-body">
                        <form action="submit_lpj.php" method="post" enctype="multipart/form-data">
                            <h4 class="mb-3">BON</h4>
                            <div class="mb-3">
                                <label for="id_kasbon" class="form-label">ID Kasbon</label>
                                <input type="text" class="form-control" id="id_kasbon" name="id_kasbon" value="<?= $row_lpj['id_kasbon']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="idproposal" class="form-label">ID Proposal</label>
                                <input type="text" class="form-control" id="idproposal" name="id_proposal" value="<?= $row_lpj['id_proposal']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= $_SESSION['username']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="keperluan" class="form-label">Untuk Keperluan</label>
                                <input type="text" class="form-control" id="keperluan" name="keperluan" value="<?= $row_lpj['keperluan']; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="jenjang" class="form-label">Jenjang</label>
                                <input type="text" class="form-control" id="jenjang" name="jenjang" value="<?= $jenjang; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="nominal" class="form-label">Nominal</label>
                                <input type="text" class="form-control" id="nominal" name="nominal" value="<?= formatRupiah($row_lpj['nominal_kasbon']); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="pengeluaran" class="form-label">Pengeluaran</label>
                                <input type="text" class="form-control" id="pengeluaran" name="pengeluaran" required>
                            </div>
                            <div class="mb-3">
                                <label for="sisa" class="form-label">Sisa</label>
                                <input type="text" class="form-control" id="sisa" name="sisa" readonly>
                            </div>
                            <button type="submit" class="btn btn-success">Ajukan</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php include "../footer.php"; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const uangTerima = <?= $row_lpj['nominal_kasbon'] ?>;
            const pengeluaranInput = document.getElementById('pengeluaran');
            const sisaInput = document.getElementById('sisa');

            pengeluaranInput.addEventListener('input', function() {
                const pengeluaranValue = parseFloat(pengeluaranInput.value.replace(/[^0-9]/g, '')) || 0;
                const sisa = uangTerima - pengeluaranValue;
                sisaInput.value = `Rp. ${sisa.toLocaleString('id-ID')}`;
            });
        });
    </script>
</body>

</html>
