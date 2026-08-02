<?php
include "../../koneksi.php";
include "proses-inkaso.php";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Inkaso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link href="sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include "../../sidebar.php"; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div class="container-fluid">
                <h2 class="mb-4">Edit Data Inkaso</h2>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="POST" action="proses-inkaso.php">
                            <input type="hidden" name="id_inkaso" value="<?php echo $data['id_inkaso']; ?>">
                            <div class="mb-3">
                                <label class="form-label">Nama Pemohon</label>
                                <input type="text" class="form-control" name="nama_pemohon"
                                    value="<?php echo htmlspecialchars($data['nama_pemohon']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">ID Proposal</label>
                                <input type="text" class="form-control" name="id_proposal"
                                    value="<?php echo htmlspecialchars($data['id_proposal']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Inkaso</label>
                                <input type="date" class="form-control" name="tanggal_inkaso"
                                    value="<?php echo htmlspecialchars($data['tanggal_inkaso']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diterima</label>
                                <input type="text" class="form-control" name="diterima"
                                    value="<?php echo htmlspecialchars($data['diterima']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Lembar</label>
                                <input type="number" class="form-control" name="jml_lbr"
                                    value="<?php echo htmlspecialchars($data['jml_lbr']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No Invoice</label>
                                <input type="text" class="form-control" name="no_invoice"
                                    value="<?php echo htmlspecialchars($data['no_invoice']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Invoice</label>
                                <input type="date" class="form-control" name="tanggal_inv"
                                    value="<?php echo htmlspecialchars($data['tanggal_inv']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nominal</label>
                                <input type="number" class="form-control" name="nominal"
                                    value="<?php echo htmlspecialchars($data['nominal']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan</label>
                                <textarea class="form-control"
                                    name="catatan"><?php echo isset($data['catatan']) ? htmlspecialchars($data['catatan']) : ''; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <input type="text" class="form-control" name="status"
                                    value="<?php echo htmlspecialchars($data['status']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Bank</label>
                                <input type="text" class="form-control" name="nama_bank"
                                    value="<?php echo htmlspecialchars($data['nama_bank']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Rekening</label>
                                <input type="text" class="form-control" name="nomor_rekening"
                                    value="<?php echo htmlspecialchars($data['nomor_rekening']); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pemilik No Rek</label>
                                <input type="text" class="form-control" name="pemilik_no_rek"
                                    value="<?php echo htmlspecialchars($data['pemilik_no_rek']); ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
</body>

</html>