<?php
include('../../koneksi.php');
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_inkaso'], $_POST['approve'])) {
    $id_inkaso = intval($_POST['id_inkaso']);

    // Validasi ID Inkaso
    if ($id_inkaso > 0) {
        $sql = "UPDATE inkaso SET status = 'Setujui' WHERE id_inkaso = ? AND status_hapus = 0";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_inkaso);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Query Data Inkaso
            $queryInkaso = "SELECT users.username, users.no_telp, inkaso.keperluan, inkaso.nomor_rekening, inkaso.anggaran
                            FROM users 
                            JOIN inkaso ON users.id_user = inkaso.nama_pemohon 
                            WHERE inkaso.id_inkaso = ?";
            $stmtInkaso = $conn->prepare($queryInkaso);
            $stmtInkaso->bind_param("i", $id_inkaso);
            $stmtInkaso->execute();
            $resultInkaso = $stmtInkaso->get_result();

            if ($resultInkaso && $resultInkaso->num_rows > 0) {
                $user = $resultInkaso->fetch_assoc();
                $userPhone = $user['no_telp'];
                $username = $user['username'];
                $keperluan = $user['keperluan'];
                $no_rek = $user['nomor_rekening'];
                $anggaran = $user['anggaran'];

                // Pesan yang akan dikirim
                $message = "Halo, $username\n" .
                           "Pihak Keuangan telah menyetujui inkaso untuk $keperluan dan dana sebesar Rp $anggaran sudah dikirim ke $no_rek. Mohon kunjungi Website untuk mengumpulkan LPJ";

                // Kirim pesan menggunakan Fonnte API
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://api.fonnte.com/send',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => array(
                        'target' => $userPhone,
                        'message' => $message,
                        'countryCode' => '62',
                    ),
                    CURLOPT_HTTPHEADER => array(
                        'Authorization: iAYKEcSWG6GepdvgUiyP',
                    ),
                ));

                $response = curl_exec($curl);

                if ($response === false) {
                    $error_msg = curl_error($curl);
                    error_log("Error: $error_msg", 3, "error_log.txt");
                } else {
                    file_put_contents("status.txt", "ID Inkaso: $id_inkaso - Response: $response\n", FILE_APPEND);
                }

                curl_close($curl);

                echo json_encode(['success' => true, 'message' => 'Status berhasil diperbarui dan pesan terkirim.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Data inkaso tidak ditemukan.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui status.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'ID Inkaso tidak valid.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Permintaan tidak valid.']);
}
?>
