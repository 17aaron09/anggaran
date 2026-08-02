<?php
function formatRupiah($angka)
{
    return 'Rp. ' . number_format($angka, 0, ',', '.');
}

session_start();
include "../koneksi.php";

$id_user = $_SESSION['id_user'];
$query_jenjang = mysqli_query($conn, "SELECT jenjang FROM jenjang WHERE id_user = '$id_user'");
$row_jenjang = mysqli_fetch_array($query_jenjang);
$jenjang = $row_jenjang['jenjang'];

$timestamp = date('iHdmY'); // Menit, Jam, Tanggal, Bulan, Tahun
$id_proposal = $jenjang . '-KAS-' . $timestamp;

$query = mysqli_query($conn, "SELECT * FROM kasbon WHERE id_proposal LIKE '%$jenjang%'");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kasbon dan Rincian Kasbon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.1/css/sb-admin-2.min.css"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include "../sidebar.php"; ?>
        <div id="content-wrapper">
            <div class="container-fluid mt-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h3 class="m-0 font-weight-bold text-primary">Form Kasbon</h3>
                    </div>
                    <div class="card-body">
                        <form action="proses_tambah_kasbon.php" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="id_proposal" class="form-label">ID Proposal</label>
                                <input type="text" class="form-control" name="id_proposal"
                                    value="<?php echo "$id_proposal"; ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama"
                                    value="<?php echo $_SESSION['username']; ?>" readonly>
                            </div>
                            <div class="mb-3" hidden>
                                <label for="id_user" class="form-label">ID User</label>
                                <input type="text" class="form-control" id="id_user" name="id_user"
                                    value="<?php echo $_SESSION['id_user']; ?>" readonly>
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
                                    <label>Sumber Anggaran: <input type="text" name="sumber_anggaran[]"
                                            class="form-control" required></label>
                                    <label>Kode Anggaran: <input type="text" name="kode_anggaran[]" class="form-control"
                                            required></label>
                                    <label>Nominal: <input type="number" name="nominal_rincian[]" class="form-control"
                                            required></label>
                                    <label>Jenjang: <input type="text" name="jenjang[]" class="form-control"
                                            value="<?php echo $jenjang; ?>" id="inputCaps"
                                            oninput="this.value = this.value.toUpperCase();"></label>
                                    <label>Keterangan: <input type="text" name="keterangan[]" class="form-control"
                                            required></label>
                                </div>
                            </div>
                            <button type="button" class="btn btn-circle btn-success mt-2" onclick="addFormField()"><i
                                    class="fas fa-plus"></i></button>
                            <button type="button" class="btn btn-circle btn-danger mt-2" onclick="removeFormField()"><i
                                    class="fas fa-minus"></i></button>
                            <br><br>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
            <label>Jenjang: <input type="text" name="jenjang[]" class="form-control" value="<?php echo $jenjang; ?>" id="inputCaps" oninput="this.value = this.value.toUpperCase();"></label>
            <label>Keterangan: <input type="text" name="keterangan[]" class="form-control" required></label>
        `;
        formContainer.appendChild(newField);
    }

    function removeFormField() {
        var formContainer = document.getElementById('formContainer');
        var fields = formContainer.getElementsByClassName('form-group');

        if (fields.length > 0) {
            formContainer.removeChild(fields[fields.length - 1]); // Hapus field terakhir
        }
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.1/js/sb-admin-2.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
</body>

</html>