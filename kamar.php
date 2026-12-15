<?php
require_once 'config/koneksi.php';
require_once 'includes/fungsi.php';

$judul = 'Daftar Kamar';
$halaman = 'kamar';

// Filter tipe dari alamat (?tipe=A). Hanya nilai yang ada di daftar yang diterima.
$tipe = $_GET['tipe'] ?? '';
if (in_array($tipe, TIPE_KAMAR, true)) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM kamar WHERE tipe = ? ORDER BY nama_kamar");
    mysqli_stmt_bind_param($stmt, 's', $tipe);
} else {
    $tipe = '';
    $stmt = mysqli_prepare($conn, "SELECT * FROM kamar ORDER BY nama_kamar");
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah = mysqli_num_rows($hasil);

include 'includes/header.php';
?>
    <section class="page-title">
      <div class="container">
        <nav class="breadcrumb" aria-label="Posisi halaman">
          <a href="index.php">Beranda</a> / <span aria-current="page">Kamar</span>
        </nav>
        <h1>Daftar kamar</h1>
        <p>Pilih tipe kamar sesuai kebutuhan dan anggaranmu.</p>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <p class="filter-label">Pilih tipe kamar:</p>
        <div class="filters">
          <a class="filter<?= $tipe === '' ? ' active' : '' ?>" href="kamar.php">Semua</a>
          <?php foreach (TIPE_KAMAR as $t): ?>
            <a class="filter<?= $tipe === $t ? ' active' : '' ?>" href="kamar.php?tipe=<?= e($t) ?>">Tipe <?= e($t) ?></a>
          <?php endforeach; ?>
        </div>
        <p class="filter-count">Menampilkan <?= $jumlah ?> kamar</p>

        <?php if ($jumlah === 0): ?>
          <p class="kosong">Belum ada kamar untuk tipe ini.</p>
        <?php else: ?>
        <div class="grid">
          <?php while ($row = mysqli_fetch_assoc($hasil)) { echo kartu_kamar($row); } ?>
        </div>
        <?php endif; ?>
      </div>
    </section>
<?php include 'includes/footer.php'; ?>
