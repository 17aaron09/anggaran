<?php
include "../koneksi.php";

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query untuk mendapatkan data dari kasbon dan rincian_kasbon
$sql = "
    SELECT k.id_kasbon AS bukti, k.nama_pengaju AS rekening, k.nominal_kasbon AS jml,
           r.Jenjang AS jenjang, r.keterangan AS keterangan, r.Nominal AS nominal
    FROM kasbon k
    LEFT JOIN rincian_kasbon r ON k.id_kasbon = r.id_kasbon
";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pengeluaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            width: 21cm;
            margin: auto;
            padding: 2cm;
            border: 1px solid black;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
        .no-print {
            margin-top: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
            .hide {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <h2 style="text-align: center;">Laporan Pengeluaran</h2>
    <table>
        <tr>
            <th><input type="checkbox" id="selectAll" onclick="toggleAllCheckboxes()"></th>
            <th>Bukti</th>
            <th>Rekening</th>
            <th>JML</th>
            <th>Jenjang</th>
            <th>Keterangan</th>
            <th>Nominal</th>
        </tr>
        
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr id='row{$row['bukti']}'>
                        <td><input type='checkbox' class='rowCheckbox' onclick='toggleRow({$row['bukti']})'></td>
                        <td>{$row['bukti']}</td>
                        <td>{$row['rekening']}</td>
                        <td>{$row['jml']}</td>
                        <td>{$row['jenjang']}</td>
                        <td>{$row['keterangan']}</td>
                        <td>{$row['nominal']}</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align: center;'>Tidak ada data</td></tr>";
        }
        ?>
    </table>

    <button class="no-print" onclick="printSelected()">Print Laporan</button>
</div>

<script>
    function toggleAllCheckboxes() {
        let checkboxes = document.querySelectorAll('.rowCheckbox');
        let selectAll = document.getElementById('selectAll').checked;
        checkboxes.forEach(cb => {
            cb.checked = selectAll;
            toggleRow(cb.closest('tr').id.replace('row', ''));
        });
    }

    function toggleRow(id) {
        let row = document.getElementById('row' + id);
        row.classList.toggle('hide', !document.querySelector(`#row${id} .rowCheckbox`).checked);
    }

    function printSelected() {
        let rows = document.querySelectorAll("tr");
        rows.forEach(row => {
            if (row.querySelector(".rowCheckbox") && !row.querySelector(".rowCheckbox").checked) {
                row.classList.add("hide");
            }
        });
        window.print();
        rows.forEach(row => row.classList.remove("hide"));
    }
</script>

</body>
</html>

<?php
$conn->close();
?>
