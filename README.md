# Sistem Informasi Pengeluaran Keuangan (Nusa Putera)

Aplikasi web PHP untuk pengelolaan **kasbon**, **inkaso**, dan alur **proposal anggaran**, dengan integrasi ke sistem akuntansi (WebSocket atau HTTP tunnel).

---

## Fitur utama

- Login multi peran: superadmin, jenjang, manajer, kepsek, keuangan
- Pengajuan dan persetujuan proposal anggaran
- Pencatatan kasbon, LPJ, dan modul inkaso per role
- Ekspor/cetak (PHPExcel, PDF di beberapa modul)
- Pengiriman data kasbon ke sistem akuntansi eksternal

---

## Teknologi

| Layer        | Stack                                      |
|-------------|---------------------------------------------|
| Backend     | PHP, mysqli, session                        |
| Database    | MySQL (`nusaputera`)                        |
| Frontend    | Bootstrap 5, DataTables (modul tertentu)    |
| Integrasi   | Composer `textalk/websocket`, cURL (tunnel) |

---

## Persyaratan

- PHP 7.x atau lebih baru (mis. via XAMPP)
- MySQL / MariaDB
- Apache
- Composer (untuk client WebSocket)
- Ekstensi PHP: `mysqli`, `curl` (jika memakai tunnel)

---

## Instalasi (lokal)

1. Salin proyek ke folder web server, misalnya `C:\xampp\htdocs\nusa_putra`.
2. Import database MySQL (nama default: `nusaputera`).
3. Atur koneksi aplikasi di `koneksi.php`:

   ```php
   $host = "localhost";
   $username = "root";
   $password = "";
   $database = "nusaputera";
   ```

4. Pasang dependensi Composer di root proyek:

   ```bash
   composer install
   ```

5. Buka `http://localhost/nusa_putra/` dan login dengan akun di tabel `users`.

> **Keamanan:** Beberapa skrip `send_kasbon*.php` masih memakai koneksi database terpisah. Untuk development, sebaiknya disatukan ke `koneksi.php` atau file config env; jangan commit kredensial production ke repository.

---

## Struktur folder (ringkas)

```text
nusa_putra/
├── index.php, proses_login.php, koneksi.php
├── superadmin/          # admin & manajemen kasbon
├── jenjang/
├── manajer/
├── kepsek/
├── keuangan/
├── proposal_keuangan/   # web proposal keuangan
├── proposal_sma/
├── aset/
├── prototype/           # uji coba
├── send_kasbon.php              # kirim kasbon via WebSocket + redirect
├── send_kasbon_prototype.php    # uji WebSocket (tampil respons di layar)
├── send_kasbon_tunnel.php       # kirim via HTTPS tunnel
├── composer.json
└── vendor/
```

---

## Peran pengguna

Setelah login (`proses_login.php`), pengguna diarahkan ke dashboard sesuai kolom `jabatan` di tabel `users`:

| Jabatan    | Entry point              |
|-----------|---------------------------|
| superadmin | `superadmin/index.php`   |
| jenjang    | `jenjang/index.php`      |
| manajer    | `manajer/index.php`      |
| kepsek     | `kepsek/index.php`       |
| keuangan   | `keuangan/index.php`     |

---

## Integrasi kasbon → akuntansi

Semua endpoint menerima **`id`** kasbon lewat query string, misalnya:

```text
GET /send_kasbon.php?id=1301250034
```

Payload JSON yang dikirim (umum):

```json
{
  "id_kasbon": "...",
  "id_proposal": "...",
  "tanggal": "...",
  "keperluan": "...",
  "nominal": "..."
}
```

### Perbandingan skrip

| File | Mekanisme | Perilaku setelah sukses |
|------|-----------|-------------------------|
| `send_kasbon.php` | WebSocket ke server akuntansi | Redirect ke `HTTP_REFERER` atau `index.php` |
| `send_kasbon_prototype.php` | WebSocket (sama) | Menampilkan respons server (debug) |
| `send_kasbon_tunnel.php` | POST JSON ke endpoint tunnel HTTPS | Mengembalikan JSON hasil tunnel |

### Konfigurasi yang perlu disesuaikan

| Setting | Lokasi tipikal | Catatan |
|---------|----------------|---------|
| Koneksi DB aplikasi | `koneksi.php` | Dev: localhost |
| Koneksi DB skrip kirim | `send_kasbon*.php` | Disarankan disatukan |
| URL WebSocket | `send_kasbon.php`, `send_kasbon_prototype.php` | Host/port server akuntansi |
| URL tunnel & header | `send_kasbon_tunnel.php` | Endpoint `receiver_tunnel.php`, header `X-Tunnel-Key` |

Gunakan **tunnel** jika hosting shared memblok koneksi WebSocket keluar; gunakan **WebSocket langsung** jika server PHP bisa reach `ws://host:port`.

---

## Integrasi web proposal ↔ web kasbon

Catatan implementasi (dari dokumentasi internal):

1. **Link proposal di dashboard** — ganti link lokal  
   `../proposal_keuangan/proposal_keuangan/read_all.php?kode=...`  
   dengan URL **web proposal** yang dipakai production, pada file:
   - `jenjang/index.php` (sekitar baris 111)
   - `keuangan/index.php` (sekitar baris 104)
   - `manajer/index.php` (sekitar baris 106)

2. **Persetujuan proposal** — di web proposal, file `acc.php` diselaraskan dengan logika `acc.php` di folder `proposal_keuangan` agar data persetujuan bisa mengalir ke alur kasbon.

---

## Troubleshooting

| Gejala | Kemungkinan penyebab |
|--------|----------------------|
| JSON `Data tidak tersedia` / HTTP 404 | Parameter `id` kosong atau `id_kasbon` tidak ada di database |
| Gagal konek WebSocket | Server WS mati, firewall, atau hosting memblok `ws://` → coba tunnel |
| `vendor/autoload.php` tidak ditemukan | Jalankan `composer install` di root proyek |
| Login gagal | Cek user di tabel `users`, password di-hash MD5, `status_hapus = '0'` |

---

## Dokumentasi lama

Catatan singkat integrasi proposal masih ada di `README.txt`. Untuk dokumentasi lengkap, gunakan file ini (`README.md`).
