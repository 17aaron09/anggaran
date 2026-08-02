<?php
  include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Export Data Barang</title>
	<link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.1.0/css/buttons.dataTables.min.css">
</head>
<style>
    table {width : 200%; border-collapse: collapse; border: 1px solid #ACACAC;}
    table tr td {border: 1px solid black;}
</style>
<body style="border: 0.1pt solid #ccc">
    <table id="dt" class="display nowrap" style="width:100%">
        <thead>
        <tr>
            <td>No</td>
            <td>Kode</td>
            <td>Nama Barang</td>
            <td>Sumber Dana</td>
            <td>Spesifikasi</td>
			<td>Tahun Pembelian</td>
			<td>Batas Pemakaian</td>
			<td>Tahun Habis Pakai</td>
            <td>Jumlah</td>
            <td>Satuan</td>
            <td>Lokasi</td>
			<td>Baik</td>
            <td>Buruk</td>
            <td>Jenjang</td>

        </tr>
        </thead>
        <tbody>
        <?php 
        
        $no = 1;
        $ruang= $_GET['ruang'];
        $tahun= $_GET['tahun'];
        $conn = mysqli_query($koneksi, "SELECT * FROM data_barang where jenjang = 'Umum' and lokasi = '$ruang' and tahun_ajaran = '$tahun' ORDER BY kode");
        while($row = mysqli_fetch_array($conn)){
            
            
            ?>
            <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['kode']; ?></td>
            <td><?php echo $row['nama_barang']; ?></td>
            <td><?php echo $row['sumber_dana']; ?></td>
            <td><?php echo $row['spesifikasi']; ?></td>
            <td><?php echo $row['tahun_pembelian']; ?></td>
            <td><?php echo $row['batas_pemakaian']; ?></td>
            <td><?php echo $row['habis_pakai']; ?></td>
            <td><?php echo $row['jumlah']; ?></td>
            <td><?php echo $row['satuan']; ?></td>
			<td><?php echo $row['lokasi']; ?></td>
			<td><?php echo $row['baik']; ?></td>
			<td><?php echo $row['buruk']; ?></td>
			<td><?php echo $row['jenjang']; ?></td>
			
            </tr>
           <?php } ?>
        </tbody>
    </table>
	<button><a href="denah.php" button class="btn btn-primary">&nbsp;Back</a></button>
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
	<script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
	<script src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js"></script>
	<script>
	$(document).ready(function() {
    $('#dt').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel'
        ]
    } );
} );
</script>
</body>
</html>