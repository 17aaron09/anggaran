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

$sql = "SELECT id_user, username FROM users WHERE jabatan = 'manajer'";
$result = $conn->query($sql);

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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper" class=" d-flex">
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
                                <input type="text" class="form-control" name="id_proposal" value="<?= $id_proposal; ?>"
                                    readonly>
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama"
                                    value="<?= $_SESSION['username']; ?>" readonly>
                            </div>
                            <input type="hidden" name="id_user" value="<?= $_SESSION['id_user']; ?>">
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
                            <h5>Rincian Kasbon</h5>
                            <div id="formContainer">
                                <div class="form-group row">
                                    <div class="col-md-4 mb-3">
                                        <label>Sumber Anggaran</label>
                                        <input type="text" name="sumber_anggaran[]" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Kode Anggaran</label>
                                        <input type="text" name="kode_anggaran[]" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Nominal</label>
                                        <input type="number" name="nominal_rincian[]" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label>Jenjang</label>
                                        <input type="text" name="jenjang[]" class="form-control"
                                            value="<?= $jenjang; ?>" oninput="this.value = this.value.toUpperCase();">
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label>Keterangan</label>
                                        <input type="text" name="keterangan[]" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" onclick="addFormField()"><i
                                    class="fas fa-plus"></i></button>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeFormField()"><i
                                    class="fas fa-minus"></i></button>

                            <div class="mt-4">
                                <label for="manajer">Pilih Manajer</label>
                                <select name="selected_man" id="manajer" class="form-select" required>
                                    <option value="">-- Pilih Manajer --</option>
                                    <?php while ($row = $result->fetch_assoc()) { ?>
                                    <option value="<?= $row['username']; ?>"><?= htmlspecialchars($row['username']); ?>
                                    </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary mt-4">Simpan Data</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function addFormField() {
        const formContainer = document.getElementById('formContainer');
        const newField = document.createElement('div');
        newField.className = 'form-group row';
        newField.innerHTML = `
                <div class="col-md-4 mb-3">
                    <label>Sumber Anggaran</label>
                    <input type="text" name="sumber_anggaran[]" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Kode Anggaran</label>
                    <input type="text" name="kode_anggaran[]" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Nominal</label>
                    <input type="number" name="nominal_rincian[]" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Jenjang</label>
                    <input type="text" name="jenjang[]" class="form-control" value="<?= $jenjang; ?>" oninput="this.value = this.value.toUpperCase();">
                </div>
                <div class="col-md-8 mb-3">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan[]" class="form-control" required>
                </div>`;
        formContainer.appendChild(newField);
    }

    function removeFormField() {
        const formContainer = document.getElementById('formContainer');
        const fields = formContainer.getElementsByClassName('form-group');
        if (fields.length > 1) {
            formContainer.removeChild(fields[fields.length - 1]);
        }
    }
    </script>
</body>

</html>