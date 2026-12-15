<?php
require_once 'config/koneksi.php';
require_once 'includes/fungsi.php';

$judul = 'Beranda';
$halaman = 'beranda';

// Ringkasan untuk hero (query tanpa input pengguna)
$ringkas = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'tersedia'), 0) AS tersedia,
            COALESCE(MIN(harga), 0) AS termurah
     FROM kamar"));
$terbaru = mysqli_query($conn, "SELECT * FROM kamar ORDER BY id_kamar DESC LIMIT 3");

include 'includes/header.php';
?>
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <p class="eyebrow">Tenggarong, Kutai Kartanegara</p>
          <h1>Kos nyaman dekat rumah sakit. Tinggal bawa koper.</h1>
          <p>Saat ini ada <strong><?= (int) $ringkas['tersedia'] ?> kamar tersedia</strong> dari <?= (int) $ringkas['total'] ?> kamar, lima menit dari RSUD Parikesit.</p>
          <div class="actions">
            <a class="btn" href="kamar.php">Lihat kamar</a>
            <a class="btn btn-outline" href="https://wa.me/6282253989605" target="_blank" rel="noopener">Hubungi pemilik</a>
          </div>
        </div>
        <div class="keytag" aria-hidden="true">
          <span class="keytag-label">Mulai dari</span>
          <span class="keytag-price"><?= rupiah($ringkas['termurah']) ?></span>
          <span class="keytag-label">per bulan</span>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <h2>Kamar terbaru</h2>
        <?php if (mysqli_num_rows($terbaru) === 0): ?>
          <p class="kosong">Belum ada data kamar.</p>
        <?php else: ?>
        <div class="grid">
          <?php while ($row = mysqli_fetch_assoc($terbaru)) { echo kartu_kamar($row); } ?>
        </div>
        <p class="more"><a class="btn" href="kamar.php">Lihat semua kamar</a></p>
        <?php endif; ?>
      </div>
    </section>
<?php include 'includes/footer.php'; ?>
