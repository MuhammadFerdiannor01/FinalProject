<?php
require_once __DIR__ . '/fungsi.php';
wajib_login();
$pesan = ambil_pesan();
$halaman = $halaman ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Admin') ?> | Admin Panel</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
  <div class="topbar">
    <span class="topbar-judul">Admin Panel</span>
    <button class="menu-btn-admin" aria-expanded="false" aria-controls="sidebar" aria-label="Buka menu admin">
      <span class="garis"></span><span class="garis"></span><span class="garis"></span>
    </button>
  </div>
  <div class="overlay" id="overlay"></div>
  <aside class="sidebar" id="sidebar">
    <h2>Admin Panel</h2>
    <p class="user">Halo, <?= e($_SESSION['nama_lengkap']) ?></p>
    <nav aria-label="Menu admin">
      <ul>
        <li><a href="dashboard.php"<?= $halaman === 'dashboard' ? ' aria-current="page"' : '' ?>>Dashboard</a></li>
        <li><a href="kamar.php"<?= $halaman === 'kamar' ? ' aria-current="page"' : '' ?>>Data Kamar</a></li>
        <li><a href="tambah.php"<?= $halaman === 'tambah' ? ' aria-current="page"' : '' ?>>Tambah Kamar</a></li>
        <li><a href="../index.php" target="_blank" rel="noopener">Lihat Situs</a></li>
      </ul>
    </nav>
    <form method="post" action="logout.php">
      <?= csrf_field() ?>
      <button class="btn-logout" type="submit">Logout</button>
    </form>
  </aside>
  <main class="konten">
    <?php if ($pesan): ?>
      <div class="alert sukses"><?= e($pesan) ?></div>
    <?php endif; ?>
