<?php
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$login = mysqli_query($conn, "SELECT * from users where username = '$username' and password  = '$password' and status_hapus = '0' ");
$cek = mysqli_num_rows($login);

if ($cek > 0) {
    $data = mysqli_fetch_array($login);

    // Cek jabatan/user role setelah login
    if ($data['jabatan'] == "superadmin") {
        // Buat session login dan username untuk superadmin
        session_start();
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['jabatan'] = "superadmin";
        // Alihkan ke halaman dashboard superadmin
        header("location:superadmin/index.php");
        exit;
    } elseif ($data['jabatan'] == "jenjang") {
        // Buat session login dan username untuk jenjang
        session_start();
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['jabatan'] = "jenjang";
        // Alihkan ke halaman dashboard jenjang
        header("location:jenjang/index.php");
        exit;
    } elseif ($data['jabatan'] == "manajer") {
        // Buat session login dan username untuk jenjang
        session_start();
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['jabatan'] = "manajer";
        // Alihkan ke halaman dashboard jenjang
        header("location:manajer/index.php");
        exit;
    } elseif ($data['jabatan'] == "kepsek") {
        // Buat session login dan username untuk jenjang
        session_start();
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['jabatan'] = "kepsek";
        // Alihkan ke halaman dashboard jenjang
        header("location:kepsek/index.php");
        exit;
    } elseif ($data['jabatan'] == "keuangan") {
        // Buat session login dan username untuk jenjang
        session_start();
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $username;
        $_SESSION['jabatan'] = "keuangan";
        // Alihkan ke halaman dashboard jenjang
        header("location:keuangan/index.php");
        exit;
    } else{
        header("location:index.php");
    }
} else {
    // Tambahkan pesan alert JavaScript untuk login gagal
    echo "<script>
        alert('Maaf, username atau password salah!');
        window.location.href = 'index.php';
    </script>";
    exit;
}