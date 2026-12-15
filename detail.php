<?php
require_once 'config/koneksi.php';
require_once 'includes/fungsi.php';

$halaman = 'kamar';

// id dari alamat harus berupa angka bulat, lalu dicari dengan prepared statement
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$kamar = null;
if ($id) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM kamar WHERE id_kamar = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $kamar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

if (!$kamar) {
    http_response_code(404);
    $judul = 'Kamar tidak ditemukan';
    include 'includes/header.php';
    echo '<section class="section"><div class="container"><p class="kosong">Kamar tidak ditemukan. <a href="kamar.php">Kembali ke daftar kamar</a></p></div></section>';
    include 'includes/footer.php';
    exit;
}

$judul = $kamar['nama_kamar'];
$pesan_wa = rawurlencode('Halo, saya tertarik dengan ' . $kamar['nama_kamar'] . ' (' . rupiah($kamar['harga']) . ' per bulan).');
include 'includes/header.php';
?>
    <section class="page-title">
      <div class="container">
        <nav class="breadcrumb" aria-label="Posisi halaman">
          <a href="index.php">Beranda</a> / <a href="kamar.php">Kamar</a> / <span aria-current="page"><?= e($kamar['nama_kamar']) ?></span>
        </nav>
        <h1><?= e($kamar['nama_kamar']) ?></h1>
        <p>Tipe <?= e($kamar['tipe']) ?></p>
      </div>
    </section>

    <section class="section">
      <div class="container two-col">
        <div class="foto-besar">
          <?php if ($kamar['foto']): ?>
            <img src="uploads/<?= e($kamar['foto']) ?>" alt="Foto <?= e($kamar['nama_kamar']) ?>">
          <?php else: ?>
            <span class="tanpa-foto">Belum ada foto</span>
          <?php endif; ?>
        </div>
        <article>
          <p class="price"><?= rupiah($kamar['harga']) ?><small> / bulan</small></p>
          <span class="badge <?= e($kamar['status']) ?>"><?= e(ucfirst($kamar['status'])) ?></span>
          <h2 class="judul-fasilitas">Fasilitas</h2>
          <ul class="checks">
            <?php foreach (daftar_fasilitas($kamar['fasilitas']) as $f): ?>
              <li><?= e($f) ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn" href="https://wa.me/6282253989605?text=<?= $pesan_wa ?>" target="_blank" rel="noopener">Tanya lewat WhatsApp</a>
        </article>
      </div>
    </section>
<?php include 'includes/footer.php'; ?>
