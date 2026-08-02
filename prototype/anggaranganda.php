<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

function generateRandomLetters($length = 2)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomLetters = '';
    for ($i = 0; $i < $length; $i++) {
        $randomLetters .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomLetters;
}

session_start();
include "../koneksi.php";
$id_user =  $_SESSION['id_user'];
$query_jenjang = mysqli_query($conn, "SELECT * from jenjang where id_user = '$id_user' ");
$row_jenjang = mysqli_fetch_array($query_jenjang);
$jenjang =  $row_jenjang['jenjang'];
$tanggal = date('d'); // Tanggal
$bulan = date('m');   // Bulan
$randomLetters = generateRandomLetters(); // 2 huruf acak
$id_proposal = $jenjang . '-' . $randomLetters . '-' . $tanggal . $bulan;

$query = mysqli_query($conn, "SELECT * from kasbon where id_proposal like '%$jenjang%'");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kasbon dan Rincian Kasbon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-4">
        <form action="proses.php" method="POST" enctype="multipart/form-data">
            <h3>Form Kasbon</h3>
            <div class="mb-3">
                <label for="id_proposal" class="form-label">ID Proposal</label>
                <input type="text" class="form-control" name="id_proposal" value="<?php echo "$id_proposal"; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $_SESSION['username']; ?>" readonly>
            </div>
            <div class="mb-3" hidden>
                <label for="id_user" class="form-label">ID User</label>
                <input type="text" class="form-control" id="id_user" name="id_user" value="<?php echo $_SESSION['id_user']; ?>" readonly>
            </div>
            <div class="mb-3">
                <label for="keperluan" class="form-label">Keperluan</label>
                <input type="text" class="form-control" name="keperluan" required>
            </div>
            <div class="mb-3">
                <label for="nominal_kasbon" class="form-label">Nominal Kasbon</label>
                <input type="number" class="form-control" name="nominal_kasbon" required>
            </div>
            <div class="mb-3">
                <label for="lampiran" class="form-label">Lampiran</label>
                <input type="file" class="form-control" name="lampiran" required>
            </div>

            <hr>

            <h3>Rincian Kasbon</h3>
            <div id="formContainer">
                <div class="form-group">
                    <label>Sumber Anggaran: <input type="text" name="sumber_anggaran[]" class="form-control" required></label>
                    <label>Kode Anggaran: <input type="text" name="kode_anggaran[]" class="form-control" required></label>
                    <label>Nominal: <input type="number" name="nominal_rincian[]" class="form-control" required></label>
                    <label>Jenjang: <input type="text" name="jenjang[]" class="form-control" required></label>
                    <label>Keterangan: <input type="text" name="keterangan[]" class="form-control" required></label>
                </div>
            </div>
            <button type="button" class="btn btn-secondary mt-2" onclick="addFormField()">Tambah Rincian</button>
            <br><br>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
        </form>
    </div>

    <script>
        function addFormField() {
            var formContainer = document.getElementById('formContainer');
            var newField = document.createElement('div');
            newField.className = 'form-group mt-2';
            newField.innerHTML = `
                <label>Sumber Anggaran: <input type="text" name="sumber_anggaran[]" class="form-control" required></label>
                <label>Kode Anggaran: <input type="text" name="kode_anggaran[]" class="form-control" required></label>
                <label>Nominal: <input type="number" name="nominal_rincian[]" class="form-control" required></label>
                <label>Jenjang: <input type="text" name="jenjang[]" class="form-control" required></label>
                <label>Keterangan: <input type="text" name="keterangan[]" class="form-control" required></label>
            `;
            formContainer.appendChild(newField);
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>