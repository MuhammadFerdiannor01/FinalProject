<?php
require_once '../config/koneksi.php';
require_once '../includes/fungsi.php';
wajib_login();

$judul = 'Dashboard';
$halaman = 'dashboard';

$r = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'tersedia'), 0) AS tersedia,
            COALESCE(SUM(status = 'terisi'), 0) AS terisi
     FROM kamar"));
$terbaru = mysqli_query($conn, "SELECT * FROM kamar ORDER BY id_kamar DESC LIMIT 5");

include '../includes/admin_atas.php';
?>
    <h1>Dashboard</h1>
    <section class="stat-grid">
      <div class="stat"><span>Total kamar</span><strong><?= (int) $r['total'] ?></strong></div>
      <div class="stat"><span>Tersedia</span><strong><?= (int) $r['tersedia'] ?></strong></div>
      <div class="stat"><span>Terisi</span><strong><?= (int) $r['terisi'] ?></strong></div>
    </section>

    <section class="panel">
      <h2>Kamar terbaru ditambahkan</h2>
      <div class="tabel-wrap">
        <table>
          <tr><th>Nama</th><th>Tipe</th><th>Harga</th><th>Status</th></tr>
          <?php while ($row = mysqli_fetch_assoc($terbaru)): ?>
            <tr>
              <td><?= e($row['nama_kamar']) ?></td>
              <td><?= e($row['tipe']) ?></td>
              <td><?= rupiah($row['harga']) ?></td>
              <td><span class="badge <?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
            </tr>
          <?php endwhile; ?>
        </table>
      </div>
      <p><a class="btn" href="kamar.php">Kelola data kamar</a></p>
    </section>
<?php include '../includes/admin_bawah.php'; ?>
