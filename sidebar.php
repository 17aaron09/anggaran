<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Contoh: $_SESSION['user_type'] diatur saat login
if (!isset($_SESSION['jabatan'])) {
    // Redirect jika user_type tidak diatur
    header("Location: /nusa_putra/index.php");
    exit();
}

// Ambil tipe user dari session
$user_type = $_SESSION['jabatan'];

// Tentukan base path sesuai tipe user
$base_path = '';
if ($user_type === 'jenjang') {
    $base_path = '/nusa_putra/jenjang';
} elseif ($user_type === 'keuangan') {
    $base_path = '/nusa_putra/keuangan';
} elseif ($user_type === 'manajer') {
    $base_path = '/nusa_putra/manajer';
} elseif ($user_type === 'kepsek') {
    $base_path = '/nusa_putra/kepsek';
} elseif ($user_type === 'superadmin') {
    $base_path = '/nusa_putra/superadmin';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
</head>

<body>
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/nusa_putra/index.php">
            <div class="sidebar-brand-icon">
                <img src="/nusa_putra/IMG.png" alt="Logo" style="width: 50px; height: auto;">
            </div>
            <div class="sidebar-brand-text mx-3">Nusaputera</div>
        </a>
        <hr class="sidebar-divider my-0">

        <!-- Kasbon Section -->
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_path; ?>/index.php">
                <i class="fas fa-money-bill-wave"></i>
                <span>Kasbon</span>
            </a>
        </li>

        <!-- Inkaso Section -->
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_path; ?>/inkaso/index.php">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Inkaso</span>
            </a>
        </li>

        <!-- Anggaran Section -->
        <li class="nav-item">
            <a class="nav-link" href="/nusa_putra/404.php">
                <i class="fas fa-chart-pie"></i>
                <span>Anggaran</span>
            </a>
        </li>

        <?php if ($user_type === 'superadmin') : ?>
        <!-- Akun Pengguna Section (Hanya untuk Superadmin) -->
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_path; ?>/akun_pengguna/index.php">
                <i class="fas fa-users-cog"></i>
                <span>Akun Pengguna</span>
            </a>
        </li>
        <?php endif; ?>

        <!-- Toggle -->
        <li class="nav-item text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </li>
    </ul>
</body>

</html>