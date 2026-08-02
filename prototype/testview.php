<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Print Kasbon - Nusa Putera</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
    @media print {

        .btn,
        .row-checkbox,
        th:nth-last-child(-n+2),
        td:nth-last-child(-n+2),
        #printButton {
            display: none !important;
        }

        table {
            border-collapse: collapse !important;
            width: 100% !important;
        }

        th,
        td {
            border: 1px solid black !important;
            padding: 6px !important;
            font-size: 12px;
        }

        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        tfoot {
            display: table-footer-group !important;
        }
    }
    </style>
</head>

<body>
    <div class="container mt-4">
        <h6 class="mb-2">Buka Cek</h6>
        <p>Tanggal: <span class="fw-bold"><?= date("Y-m-d") ?></span></p>
        <button id="printButton" class="btn btn-primary mb-2" onclick="printSelected()">Print Selected</button>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Rekening</th>
                    <th>JML</th>
                    <th>Bukti</th>
                    <th>Jenjang</th>
                    <th>Keterangan</th>
                    <th>Nominal</th>
                    <th>Select</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
      include "../koneksi.php";
      $sql = "SELECT u.username AS rekening,
                     k.id_kasbon,
                     SUBSTRING(k.id_kasbon, 5, 50) AS bukti,
                     j.jenjang,
                     k.keperluan AS keterangan,
                     k.nominal_kasbon
              FROM kasbon k
              JOIN users u ON k.nama_pengaju = u.id_user
              JOIN jenjang j ON k.nama_pengaju = j.id_user
              WHERE k.status_hapus = '0'
              ORDER BY u.username";
      $result = $conn->query($sql);
      foreach ($result as $row) {
        $rekening = $row['rekening'];
        echo "<tr data-rekening='{$rekening}' data-nominal='{$row['nominal_kasbon']}'>";
        echo "<td class='no-col'></td>";
        echo "<td class='rekening-col'>{$rekening}</td>";
        echo "<td class='jml-cell' data-rekening='{$rekening}'>0</td>";
        echo "<td>{$row['id_kasbon']}</td>";
        echo "<td>{$row['jenjang']}</td>";
        echo "<td>{$row['keterangan']}</td>";
        echo "<td>" . number_format($row['nominal_kasbon'], 0, ',', '.') . "</td>";
        echo "<td><input type='checkbox' class='row-checkbox' onchange='onCheckboxChange()' checked></td>";
        echo "<td>
                <button type='button' class='btn btn-danger btn-sm mt-3'
                        data-bs-toggle='modal' data-bs-target='#confirmDelete'
                        data-id='{$row['id_kasbon']}'>
                  <i class='fas fa-trash'></i>
                </button>
              </td>";
        echo "</tr>";
      }
      ?>
            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td><strong>Total</strong></td>
                    <td><strong id="totalJml">0</strong></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><strong id="totalNominal">0</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <a href="index.php" class="btn btn-danger btn-sm">Kembali</a>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="confirmDelete" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"><i
                            class="fas fa-times"></i></button>
                </div>
                <div class="modal-body">Apakah Anda yakin ingin menghapus data ini?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="deletekasbon.php" method="POST">
                        <input type="hidden" name="id_kasbon" id="hapusId">
                        <input type="hidden" name="status_hapus" value="1">
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script>
    function updateTotal() {
        const rekeningTotals = {};
        let totalNominal = 0;

        document.querySelectorAll('.jml-cell').forEach(td => {
            rekeningTotals[td.dataset.rekening] = 0;
        });

        document.querySelectorAll('tr[data-rekening]').forEach(row => {
            const rekening = row.dataset.rekening;
            const nominal = parseInt(row.dataset.nominal) || 0;
            const checkbox = row.querySelector('.row-checkbox');
            if (checkbox && checkbox.checked) {
                rekeningTotals[rekening] += nominal;
                totalNominal += nominal;
            }
        });

        let totalJml = 0;
        document.querySelectorAll('.jml-cell').forEach(td => {
            const rekening = td.dataset.rekening;
            const total = rekeningTotals[rekening] || 0;
            td.innerText = total.toLocaleString('id-ID');
            totalJml += total;
        });

        document.getElementById('totalJml').innerText = totalJml.toLocaleString('id-ID');
        document.getElementById('totalNominal').innerText = totalNominal.toLocaleString('id-ID');
    }

    function mergeRowsBySelection() {
        const rows = Array.from(document.querySelectorAll("tbody tr[data-rekening]"));
        const groups = {};

        rows.forEach(row => {
            const rekening = row.dataset.rekening;
            const checkbox = row.querySelector('.row-checkbox');
            if (checkbox && checkbox.checked) {
                if (!groups[rekening]) groups[rekening] = [];
                groups[rekening].push(row);
            }
        });

        rows.forEach(row => {
            row.querySelector('.no-col').style.display = '';
            row.querySelector('.rekening-col').style.display = '';
            row.querySelector('.jml-cell').style.display = '';
            row.querySelector('.no-col').removeAttribute('rowspan');
            row.querySelector('.rekening-col').removeAttribute('rowspan');
            row.querySelector('.jml-cell').removeAttribute('rowspan');
        });

        let no = 1;
        for (const rekening in groups) {
            const selectedRows = groups[rekening];
            const rowspan = selectedRows.length;
            if (rowspan > 0) {
                const firstRow = selectedRows[0];
                const noCell = firstRow.querySelector('.no-col');
                const rekCell = firstRow.querySelector('.rekening-col');
                const jmlCell = firstRow.querySelector('.jml-cell');

                noCell.innerText = no++;
                noCell.setAttribute('rowspan', rowspan);
                rekCell.setAttribute('rowspan', rowspan);
                jmlCell.setAttribute('rowspan', rowspan);

                for (let i = 1; i < rowspan; i++) {
                    const row = selectedRows[i];
                    row.querySelector('.no-col').style.display = 'none';
                    row.querySelector('.rekening-col').style.display = 'none';
                    row.querySelector('.jml-cell').style.display = 'none';
                }
            }
        }
    }

    function printSelected() {
        updateTotal();
        mergeRowsBySelection();

        const rows = document.querySelectorAll('tr[data-rekening]');
        const hiddenRows = [];

        rows.forEach(row => {
            const checkbox = row.querySelector('.row-checkbox');
            if (checkbox && !checkbox.checked) {
                row.style.display = 'none';
                hiddenRows.push(row);
            }
        });

        document.getElementById('printButton').style.visibility = 'hidden';
        document.querySelectorAll('.row-checkbox').forEach(cb => cb.style.visibility = 'hidden');

        window.print();

        setTimeout(() => {
            document.getElementById('printButton').style.visibility = 'visible';
            document.querySelectorAll('.row-checkbox').forEach(cb => cb.style.visibility = 'visible');
            hiddenRows.forEach(row => row.style.display = '');
            mergeRowsBySelection();
        }, 500);
    }

    function onCheckboxChange() {
        updateTotal();
        mergeRowsBySelection();
    }

    document.addEventListener("DOMContentLoaded", () => {
        updateTotal();
        mergeRowsBySelection();
    });

    window.addEventListener("beforeprint", () => {
        updateTotal();
        mergeRowsBySelection();
    });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
    $('#confirmDelete').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var idKasbon = button.data('id');
        $('#hapusId').val(idKasbon);
    });
    </script>
</body>

</html>