<?php
include '../koneksi.php'; // Pastikan file koneksi database tersedia

// Ambil data kasbon berdasarkan ID
if (isset($_GET['id_kasbon'])) {
    $id_kasbon = $_GET['id_kasbon'];
    $query = "SELECT * FROM kasbon WHERE id_kasbon = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_kasbon);
    $stmt->execute();
    $result = $stmt->get_result();
    $kasbon = $result->fetch_assoc();
}

// Proses update data
if (isset($_POST['update'])) {
    $id_kasbon = $_POST['id_kasbon'];
    $id_proposal = $_POST['id_proposal'];
    $tanggal_kasbon = $_POST['tanggal_kasbon'];
    $nama_pengaju = $_POST['nama_pengaju'];
    $keperluan = $_POST['keperluan'];
    $anggaran_proposal = $_POST['anggaran_proposal'];
    $nominal_kasbon = $_POST['nominal_kasbon'];
    $acc_kepsek = $_POST['acc_kepsek'];
    $status = $_POST['status'];
    $lpj = $_POST['lpj'];
    $status_hapus = $_POST['status_hapus'];
    
    $query = "UPDATE kasbon SET id_proposal=?, tanggal_kasbon=?, nama_pengaju=?, keperluan=?, anggaran_proposal=?, nominal_kasbon=?, acc_kepsek=?, status=?, lpj=?, status_hapus=? WHERE id_kasbon=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssiissssi", $id_proposal, $tanggal_kasbon, $nama_pengaju, $keperluan, $anggaran_proposal, $nominal_kasbon, $acc_kepsek, $status, $lpj, $status_hapus, $id_kasbon);
    
    if ($stmt->execute()) {
        echo "<script>alert('Data kasbon berhasil diperbarui!'); window.location.href='daftar_kasbon.php';</script>";
    } else {
        echo "Terjadi kesalahan: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kasbon</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">
        <h2>Edit Kasbon</h2>
        <form method="POST">
            <input type="hidden" name="id_kasbon" value="<?php echo $kasbon['id_kasbon']; ?>">

            <div class="form-group">
                <label>ID Proposal</label>
                <input type="text" name="id_proposal" class="form-control" value="<?php echo $kasbon['id_proposal']; ?>"
                    required>
            </div>
            <div class="form-group">
                <label>Tanggal Kasbon</label>
                <input type="date" name="tanggal_kasbon" class="form-control"
                    value="<?php echo $kasbon['tanggal_kasbon']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Pengaju</label>
                <input type="text" name="nama_pengaju" class="form-control"
                    value="<?php echo $kasbon['nama_pengaju']; ?>" required>
            </div>
            <div class="form-group">
                <label>Keperluan</label>
                <textarea name="keperluan" class="form-control" required><?php echo $kasbon['keperluan']; ?></textarea>
            </div>
            <div class="form-group">
                <label>Anggaran Proposal</label>
                <input type="number" name="anggaran_proposal" class="form-control"
                    value="<?php echo $kasbon['anggaran_proposal']; ?>" required>
            </div>
            <div class="form-group">
                <label>Nominal Kasbon</label>
                <input type="number" name="nominal_kasbon" class="form-control"
                    value="<?php echo $kasbon['nominal_kasbon']; ?>" required>
            </div>
            <div class="form-group">
                <label>ACC Kepsek</label>
                <textarea name="acc_kepsek" class="form-control"><?php echo $kasbon['acc_kepsek']; ?></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <input type="text" name="status" class="form-control" value="<?php echo $kasbon['status']; ?>" required>
            </div>
            <div class="form-group">
                <label>LPJ</label>
                <input type="text" name="lpj" class="form-control" value="<?php echo $kasbon['lpj']; ?>">
            </div>
            <div class="form-group">
                <label>Status Hapus</label>
                <input type="text" name="status_hapus" class="form-control"
                    value="<?php echo $kasbon['status_hapus']; ?>">
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
            <a href="daftar_kasbon.php" class="btn btn-secondary">Batal</a>
        </form>
        <div class="mb-3 mt-4">
            <div class="table-responsive">
                <table border="1" id="dataTable" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Sumber Anggaran</th>
                            <th>Kode Anggaran</th>
                            <th>Nominal</th>
                            <th>Jenjang</th>
                            <th>Keterangan</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $id_kasbon = $kasbon['id_proposal'];
                        $sql_rincian = mysqli_query($conn, "SELECT * FROM rincian_kasbon WHERE id_kasbon = '$id_kasbon'");
                        while ($row_rincian = mysqli_fetch_assoc($sql_rincian)) { ?>
                        <tr data-id="<?= $row_rincian['id_rincian']; ?>">
                            <td contenteditable="true" data-column="sumber_anggaran">
                                <?= htmlspecialchars($row_rincian['sumber_anggaran']); ?></td>
                            <td contenteditable="true" data-column="kode_anggaran">
                                <?= htmlspecialchars($row_rincian['kode_anggaran']); ?></td>
                            <td contenteditable="true" data-column="Nominal">
                                <?= htmlspecialchars($row_rincian['Nominal']); ?></td>
                            <td contenteditable="true" data-column="Jenjang">
                                <?= htmlspecialchars($row_rincian['Jenjang']); ?></td>
                            <td contenteditable="true" data-column="keterangan">
                                <?= htmlspecialchars($row_rincian['keterangan']); ?></td>
                            <td><button class="btn btn-danger btn-sm"
                                    onclick="deleteItem(<?= $row_rincian['id_rincian']; ?>)">Delete</button></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <h3>Tambah Data</h3>
                <input type="hidden" id="id_kasbon" value="<?= $kasbon['id_kasbon']; ?>">
                <div id="formContainer">
                    <div class="form-group">
                        <label>Sumber Anggaran:
                            <input type="text" id="sumber_anggaran" class="form-control" required>
                        </label>
                        <label>Kode Anggaran:
                            <input type="text" id="kode_anggaran" class="form-control" required>
                        </label>
                        <label>Nominal:
                            <input type="number" id="nominal_rincian" class="form-control" min="0" required>
                        </label>
                        <label>Jenjang:
                            <input type="text" id="jenjang" class="form-control" required>
                        </label>
                        <label>Keterangan:
                            <input type="text" id="keterangan" class="form-control" required>
                        </label>
                    </div>
                </div>
                <button onclick="addItem()" class="btn btn-primary">Tambah</button>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        $('#dataTable').on('blur', '[contenteditable="true"]', function() {
            let id = $(this).closest('tr').data('id');
            let column = $(this).data('column');
            let value = $(this).text();
            $.post('update_rincian.php', {
                id_rincian: id,
                column: column,
                value: value
            }, function(response) {
                console.log(response);
            });
        });
    });

    function addItem() {
        let id_kasbon = $('#id_kasbon').val();
        let sumber_anggaran = $('#sumber_anggaran').val();
        let kode_anggaran = $('#kode_anggaran').val();
        let nominal_rincian = $('#nominal_rincian').val();
        let jenjang = $('#jenjang').val();
        let keterangan = $('#keterangan').val();

        if (!sumber_anggaran || !kode_anggaran || !nominal_rincian || !jenjang || !keterangan) {
            alert("Harap isi semua bidang!");
            return;
        }

        $.post('add_rincian.php', {
            id_kasbon: id_kasbon,
            sumber_anggaran: sumber_anggaran,
            kode_anggaran: kode_anggaran,
            nominal_rincian: nominal_rincian,
            jenjang: jenjang,
            keterangan: keterangan
        }, function(response) {
            console.log(response);
            location.reload();
        });
    }

    function deleteItem(id) {
        if (confirm("Apakah Anda yakin ingin menghapus item ini?")) {
            $.post('delete_rincian.php', {
                id_rincian: id
            }, function() {
                location.reload();
            });
        }
    }
    </script>
</body>

</html>