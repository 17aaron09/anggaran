<?php
include "../koneksi.php";


$jenjang = $_GET['jenjang'];
$lokasi = $_GET['lokasi'];
$tahun_ajaran = $_GET['tahun_ajaran'];
$query = "SELECT * FROM data_barang where jenjang = '$jenjang' and lokasi = '$lokasi' and tahun_ajaran = '$tahun_ajaran' and hapus != 'penghapusan' ";
$sql = mysqli_query($koneksi, $query);
$no = 0;

$kode = $lokasi;

$querypics = "SELECT * FROM kode_ruangan WHERE kode = '$kode' and Jenjang = '$jenjang'";
$sqlpics = mysqli_query($koneksi, $querypics);

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width-device-width, initial-scale=1 , shrink-to-fit=no">
    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="fontawesome/css/font-awesome.min.css">

    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="DataTables/datatables.css">
    <script type="text/javascript" src="DataTables/datatables.js"></script>

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/aset_revisi.css">
    <title>Aset Nusaputera</title>
</head>

<script type="text/javascript">
    $(document).ready(function() {
        $('#dt').DataTable();
    });
</script>

<body>
    <div class="wrapper d-flex align-items-stretch">
        <?php
        include "sidebar.php"
        ?>
        <!-- Page Content  -->
        <div id="content" class="p-4 p-md-5 pt-5">
            
            <!-- Judul -->
            <div class="content-wrapper">
                <div class="container">
                    <h1 class="mt-0">Data Inventaris</h1>
                    <?php
                
                    $query_nama_ruangan = mysqli_query($koneksi,"SELECT * from kode_ruangan where kode='$lokasi' and Jenjang='$jenjang'");
                    $row_nama_ruangan = mysqli_fetch_array($query_nama_ruangan);
                    ?>
                    <h2 class="mt-0">Ruang <?php echo $row_nama_ruangan['lokasi']; ?> (<?php echo $lokasi; ?>)</h2>
                    <h2 class="mt-0">Tahun Ajaran 2023/2024</h2>
                    <a href="kelola.php" type="button" class="btn btn-primary mb-3">
                        <i class="fa fa-plus"></i>
                        Tambah Data
                    </a>
                    <?php
                    if (isset($_SESSION['eksekusi'])):
                    ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo $_SESSION['eksekusi']; ?>
                        </div>
                    <?php
                        session_destroy();
                    endif;
                    ?>

                    <a href="importcsv.php" button class="btn btn-warning mb-3"><i class="fa fa-file"></i> Import Data</a></button>
                    <a href="export.php?ruang=<?= $kode ?>&tahun=<?= $tahun ?>" class="btn btn-success mb-3"><i class="fa fa-file-o"></i> Export Data</a>
                    <a href="logout.php" type="button" class="btn btn-danger mb-3"><i class="fa fa-arrow-left"></i> Log Out</a>
                    <br>
                    <a href="https://aset.nusaputera.id/umum/mkeu.php" type="button" class="btn btn-info mb-3"><i class="fa fa-bars"></i> 2023/2024</a>

                    <div class="div1">
                        <table id="dt" class="table-align-middle table-bordered table-striped table hover" style="width:150%" ;>
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Aksi</center>
                                    </th>
                                    <th rowspan="2" style="width: 20%">
                                        <center>Nomor Label</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Sumber Dana</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Nama Barang</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Spesifikasi</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Tahun Pengadaan</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Jumlah Barang</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Satuan</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Lokasi</center>
                                    </th>
                                    <th colspan="2">
                                        <center>Kondisi</center>
                                    </th>
                                    <th rowspan="2" style="width: 5%">
                                        <center>Jenjang</center>
                                    </th>

                                </tr>
                                <tr>
                                    <th style="width: 5%">
                                        <center>Baik</center>
                                    </th>
                                    <th style="width: 5%">
                                        <center>Buruk</center>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($result = mysqli_fetch_assoc($sql)) { ?>
                                    <tr>
                                        <td style="width: 5%">
                                            <a href="kelola.php?ubah=<?php echo $result['kode']; ?>" type="button" class="btn btn-warning btn-sm">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="proses.php?hapus=<?php echo $result['kode']; ?>" type="button" class="btn btn-success btn-sm" onclick="return confirm('Yakin Ingin Menghapus Data?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </td>
                                        <td style="width: 20%"><?php echo $result['kode']; ?></td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['sumber_dana']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['nama_barang']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['spesifikasi']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['tahun_pembelian']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['jumlah']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['satuan']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['lokasi']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['baik']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['buruk']; ?>
                                        </td>
                                        <td style="width: 5%">
                                            <center><?php echo $result['jenjang']; ?></center>
                                        </td>


                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                        if ($sqlpics && $row = $sqlpics->fetch_assoc()) {
                            if (!empty($row['Gambar'])) {
                                ?>
                                <img src="picture/<?= htmlspecialchars($row['Gambar']); ?>" class="img-fluid">
                                <?php
                            }
                        }                    
                    ?>
                </div>
            </div>
        </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/popper.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>

</html>