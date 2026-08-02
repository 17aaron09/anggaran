<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nusa Putera</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
    @media print {

        th.select-column,
        th.delete-column,
        td.select-column,
        td.delete-column {
            display: none !important;
        }
    }

    th.select-column,
    td.select-column {
        display: none !important;
    }
    </style>
    <script>
    function printSelected() {
        lanjutkanCetak();
    }

    function lanjutkanCetak() {
        const printButton = document.getElementById('printButton');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        const selectColumn = document.querySelectorAll('td:last-child, th:last-child');
        let kembaliButton = document.querySelector('a.btn-danger.btn-sm');

        // Ambil semua id_kasbon yang dicentang
        const selectedIds = [];
        document.querySelectorAll('.row-checkbox:checked').forEach(cb => {
            const row = cb.closest('tr');
            const idKasbon = row.getAttribute('data-idkasbon');
            if (idKasbon) selectedIds.push(idKasbon);
        });

        // Kirim AJAX ke server untuk update status_print
        if (selectedIds.length > 0) {
            fetch('update_status_print.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: selectedIds
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Update sukses:', data);
                    // Lanjut print setelah update
                    window.print();
                })
                .catch(error => {
                    console.error('Gagal update status_print:', error);
                    // Masih lanjut print walau gagal update
                    window.print();
                });
        } else {
            window.print();
        }

        // Sembunyikan kolom & checkbox seperti biasa
        if (printButton) printButton.style.display = 'none';
        checkboxes.forEach(cb => cb.closest('td').style.display = 'none');
        selectColumn.forEach(col => col.style.display = 'none');

        document.querySelectorAll('tr').forEach(row => {
            if (row.querySelector('.row-checkbox') && !row.querySelector('.row-checkbox').checked) {
                row.style.display = 'none';
            }
        });

        if (kembaliButton) kembaliButton.style.display = 'none';

        // Kembalikan tampilan
        setTimeout(() => {
            if (printButton) printButton.style.display = 'block';
            checkboxes.forEach(cb => cb.closest('td').style.display = 'table-cell');
            selectColumn.forEach(col => col.style.display = 'table-cell');
            document.querySelectorAll('tr').forEach(row => row.style.display = '');
            if (kembaliButton) kembaliButton.style.display = 'inline-block';
        }, 500);
    }

    function updateTotal() {
        const usernameTotals = {};
        let totalNominal = 0;

        // Reset semua nilai kolom JML ke 0
        document.querySelectorAll('td[data-jml-user]').forEach(td => {
            td.innerText = '0';
        });

        // Hitung total per username untuk baris yang dicentang
        document.querySelectorAll('tr[data-username]').forEach(row => {
            const username = row.getAttribute('data-username');
            const nominal = parseInt(row.getAttribute('data-nominal')) || 0;
            const checkbox = row.querySelector('.row-checkbox');

            if (!usernameTotals[username]) {
                usernameTotals[username] = 0;
            }

            if (checkbox && checkbox.checked) {
                usernameTotals[username] += nominal;
                totalNominal += nominal;
            }
        });

        // Tampilkan total JML per username di baris yang sesuai
        for (const username in usernameTotals) {
            const jmlCell = document.querySelector(`td[data-jml-user="${username}"]`);
            if (jmlCell) {
                jmlCell.innerText = usernameTotals[username].toLocaleString('id-ID');
            }
        }

        // Total keseluruhan (untuk footer)
        document.getElementById('totalNominal').innerText = totalNominal.toLocaleString('id-ID');

        // Total JML gabungan (jumlah semua JML per user)
        const totalJml = Object.values(usernameTotals).reduce((a, b) => a + b, 0);
        document.getElementById('totalJml').innerText = totalJml.toLocaleString('id-ID');
    }
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        updateTotal();
    });
    </script>
</head>

<body>
    <div class="container mt-4">
        <h6 class="mb-2">Buka Cek</h6>
        <p class="content">Tanggal <span class="underline"><?= date("Y-m-d") ?></span></p>
        <button id="printButton" class="btn btn-primary mb-2" onclick="printSelected()">Print Selected</button>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Rekening</th>
                    <th>JML</th>
                    <th>Bukti</th>
                    <th>Jenjang</th>
                    <th>Keterangan</th>
                    <th>Nominal</th>
                    <th>Pengeluaran</th>
                    <th>Sisa</th>
                    <th>Metode Pengembalian</th>
                    <th class="select-column">Select</th>
                    <th class="delete-column">Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include "../koneksi.php";

                $sql = "SELECT u.username,
                            k.nama_pengaju,
                             k.id_kasbon,
                             SUBSTRING(k.id_kasbon, 5, 50) AS bukti,
                             j.jenjang AS Jenjang,
                             k.keperluan AS keterangan,
                             k.nominal_kasbon AS Nominal,
                             lpj.pengeluaran,
			                 lpj.sisa,
                             lpj.metode_pengembalian
                      FROM kasbon k
                      JOIN users u ON k.nama_pengaju = u.id_user
                      JOIN jenjang j ON k.nama_pengaju = j.id_user
                      JOIN lpj ON k.id_kasbon=lpj.id 
                      WHERE k.status_hapus = '0'AND k.status_print = 'y'
                      ORDER BY u.username
                        ";
                $result = $conn->query($sql);

                $dataKasbon = [];
                while ($row = $result->fetch_assoc()) {
                    $id_kasbon = $row['id_kasbon'];
                    if (!isset($dataKasbon[$id_kasbon])) {
                        $dataKasbon[$id_kasbon] = [
                            'nama_pengaju' => $row['nama_pengaju'],
                            'total_jml' => 0,
                            'details' => []
                        ];
                    }
                    $dataKasbon[$id_kasbon]['total_jml'] += $row['Nominal'];
                    $dataKasbon[$id_kasbon]['details'][] = $row;
                }

                
                    $no = 1;
                    $usernameTotals = [];   // Menyimpan total per username
                    $usernameFirstRow = []; // Tandai sudah ditampilkan atau belum

                    // Hitung total JML per username
                    foreach ($dataKasbon as $id_kasbon => $kasbon) {
                        foreach ($kasbon['details'] as $detail) {
                            $username = $detail['username'];
                            if (!isset($usernameTotals[$username])) {
                                $usernameTotals[$username] = 0;
                            }
                            $usernameTotals[$username] += $detail['Nominal'];
                        }
                    }

                    // Reset last username agar bisa dibandingkan di loop
                    $lastUsername = null;

                    foreach ($dataKasbon as $id_kasbon => $kasbon) {
                        foreach ($kasbon['details'] as $detail) {
                            $username = $detail['username'];
                            $isFirst = !isset($usernameFirstRow[$username]);

                            echo "<tr data-nominal='{$detail['Nominal']}' data-idkasbon='{$id_kasbon}' data-username='{$username}'>";

                            // Kolom No hanya di baris pertama username
                            if ($isFirst) {
                                echo "<td>{$no}</td>";
                                $no++;
                            } else {
                                echo "<td></td>";
                            }

                            if ($isFirst) {
                                echo "<td>{$username}</td>";
                                echo "<td data-jml-user='{$username}'>0</td>";
                                $usernameFirstRow[$username] = true;
                            } else {
                                echo "<td></td><td></td>";
                            }

                            echo "<td>{$detail['bukti']}</td>";
                            echo "<td>{$detail['Jenjang']}</td>";
                            echo "<td>{$detail['keterangan']}</td>";
                            echo "<td>" . number_format($detail['Nominal'], 0, ',', '.') . "</td>";
                            echo "<td>" . number_format($detail['pengeluaran'], 0, ',', '.') . "</td>";
                            echo "<td>" . number_format($detail['sisa'], 0, ',', '.') . "</td>";
                            echo "<td>{$detail['metode_pengembalian']}</td>";
                            echo "<td class='select-column'><input type='checkbox' class='row-checkbox' onclick='updateTotal()' checked></td>";
                            echo "<td class='delete-column'>
                                <button type='button' class='btn btn-danger btn-sm mt-3 row-checkbox'
                                        data-bs-toggle='modal' data-bs-target='#confirmDelete'
                                        data-id='{$detail['id_kasbon']}'>
                                    <i class='fas fa-trash'></i>
                                </button>
                            </td>";
                            echo "</tr>";
                        }
                    }

                $conn->close();
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-end"><strong>Total</strong></td>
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
    <div class="modal fade" id="confirmDelete" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
    <script>
    updateTotal();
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