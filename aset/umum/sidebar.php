<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <nav id="sidebar">
        <div class="custom-menu">
            <button type="button" id="sidebarCollapse" class="btn btn-primary">
                <i class="fa fa-bars"></i>
                <span class="sr-only">Toggle Menu</span>
            </button>
        </div>
        <div class="p-4 pt-5">
            <h1><a href="hiden.html" class="logo">E-Aset</a></h1>
            <ul class="list-unstyled components mb-5">
                <li>
                    <a href="#">Data yang Baru Di Input</a>
                </li>
                <li class="active">
                    <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Umum</a>
                    <ul class="collapse list-unstyled" id="homeSubmenu">
                        <li>
                            <a href="https://aset.nusaputera.id/umum/denah.php">Denah Lokasi</a>
                        </li>
                        <?php

                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'UMUM'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=UMUM&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }

                        ?>
                    </ul>
                <li>
                    <a href="#pageSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">TK</a>
                    <ul class="collapse list-unstyled" id="pageSubmenu">
                        <li>
                            <a href="#">Denah</a>
                        </li>
                        <?php

                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'TK'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=TK&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }

                        ?>

                    </ul>
                </li>
                <li>
                    <a href="#page1Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SD</a>
                    <ul class="collapse list-unstyled" id="page1Submenu">
                        <li>
                            <a href="#">Denah</a>
                        </li>
                        <?php

                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'SD'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=SD&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </li>
                <li>
                    <a href="#page2Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMP</a>
                    <ul class="collapse list-unstyled" id="page2Submenu">
                        <?php

                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'SMP'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=SMP&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }
                        ?>

                    </ul>
                </li>
                <li>
                    <a href="#page3Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMA</a>
                    <ul class="collapse list-unstyled" id="page3Submenu">
                        <?php

                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'SMA'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=SMA&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }
                        ?>

                    </ul>
                </li>
                <li>
                    <a href="#page4Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMK 1</a>
                    <ul class="collapse list-unstyled" id="page4Submenu">
                    <?php
                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'SMK1'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=SMK1&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }
                        ?>
                    </ul>
                </li>
                <li>
                    <a href="#page5Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">SMK 2</a>
                    <ul class="collapse list-unstyled" id="page5Submenu">
                    <?php
                        $query_ruangan = mysqli_query($koneksi, "SELECT * From kode_ruangan where Jenjang = 'SMK2'");
                        while ($row_ruangan = mysqli_fetch_array($query_ruangan)) {
                        ?>
                            <li>
                                <a href="aset_revisi.php?jenjang=SMK2&lokasi=<?php echo $row_ruangan['kode']; ?>&tahun_ajaran=2023/2024">[<?php echo $row_ruangan['kode']; ?>] <?php echo $row_ruangan['singkatan']; ?></a>
                            </li>
                        <?php
                        }
                        ?>

                    </ul>
                </li>
                <li>
                    <a href="#page6Submenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">STIFERA</a>
                    <ul class="collapse list-unstyled" id="page6Submenu">
                        <li>
                            <a href="https://asset.stifera.ac.id/">Sistem Aset STIFERA</a>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </nav>
</body>

</html>