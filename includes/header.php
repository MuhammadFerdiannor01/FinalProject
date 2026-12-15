<?php require_once __DIR__ . '/fungsi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'Beranda') ?> | KOST/PENGINAPAN HARSYA BJ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=Nunito+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container nav">
      <a class="brand" href="index.php">KOST/PENGINAPAN HARSYA BJ</a>
      <button class="menu-btn" aria-expanded="false" aria-controls="menu" aria-label="Buka menu">
        <span class="garis"></span><span class="garis"></span><span class="garis"></span>
      </button>
      <nav aria-label="Navigasi utama">
        <ul id="menu">
          <li><a href="index.php"<?= ($halaman ?? '') === 'beranda' ? ' aria-current="page"' : '' ?>>Beranda</a></li>
          <li><a href="kamar.php"<?= ($halaman ?? '') === 'kamar' ? ' aria-current="page"' : '' ?>>Kamar</a></li>
          <li><a href="admin/login.php">Login Admin</a></li>
        </ul>
      </nav>
    </div>
  </header>
  <main>
