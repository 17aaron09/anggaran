<!DOCTYPE html>
<html>
<head>
    <title>Bukti Kas Bon Sementara</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            width: 80%;
            margin: auto;
            border: 1px solid black;
            padding: 20px;
        }
        .header {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        .section {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .box {
            width: 48%;
            border: 1px solid black;
            padding: 10px;
        }
        .signatures {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 24%;
            text-align: center;
            border-top: 1px solid black;
            padding-top: 10px;
        }
        button {
            margin-top: 20px;
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <p>Perguruan Nusaputera Semarang</p>
            <p>Bukti Kas Bon Sementara</p>
        </div>
        <p>No: <input type="text" name="no" /></p>
        <p>Tanggal: <input type="date" name="tanggal" /></p>
        
        <div class="section">
            <div class="box">
                <p><strong>Bon Sementara</strong></p>
                <p>Nama: <input type="text" name="nama" /></p>
                <p>Jabatan: <input type="text" name="jabatan" /></p>
                <p>Nominal: <input type="text" name="nominal" /></p>
                <p>Untuk keperluan:</p>
                <textarea rows="4" style="width: 100%"></textarea>
            </div>
            <div class="box">
                <p><strong>Penyelesaian</strong></p>
                <p>Tanggal: <input type="date" name="tanggal_penyelesaian" /></p>
                <p>Terima Uang: Rp. <input type="text" name="terima_uang" /></p>
                <p>Pengeluaran: Rp. <input type="text" name="pengeluaran" /></p>
                <p>Sisa (Kurang): Rp. <input type="text" name="sisa" /></p>
                <p>Yang menyerahkan: <input type="text" name="yang_menyerahkan" /></p>
                <p>Yang menerima (Kasir): <input type="text" name="yang_menerima" /></p>
            </div>
        </div>
        
        <div class="signatures">
            <div class="signature-box">Disetujui</div>
            <div class="signature-box">Diketahui</div>
            <div class="signature-box">Diterima</div>
            <div class="signature-box">Dibuat</div>
        </div>
        <button onclick="window.print()">Cetak</button>
    </div>
</body>
</html>
