<?php
require_once '../config/koneksi.php';
require_once '../includes/fungsi.php';
wajib_login();

$judul = 'Data Kamar';
$halaman = 'kamar';
$daftar = mysqli_query($conn, "SELECT * FROM kamar ORDER BY nama_kamar");

include '../includes/admin_atas.php';
?>
    <div class="baris-judul">
      <h1>Data kamar</h1>
      <a class="btn" href="tambah.php">+ Tambah kamar</a>
    </div>

    <section class="panel">
      <div class="tabel-wrap">
        <table>
          <tr><th>No</th><th>Foto</th><th>Nama</th><th>Tipe</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
          <?php $no = 1; while ($row = mysqli_fetch_assoc($daftar)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php if ($row['foto']): ?>
                  <img class="mini" src="../uploads/<?= e($row['foto']) ?>" alt="">
                <?php else: ?>-<?php endif; ?>
              </td>
              <td><?= e($row['nama_kamar']) ?></td>
              <td><?= e($row['tipe']) ?></td>
              <td><?= rupiah($row['harga']) ?></td>
              <td><span class="badge <?= e($row['status']) ?>"><?= e(ucfirst($row['status'])) ?></span></td>
              <td class="aksi">
                <a class="btn-kecil" href="edit.php?id=<?= (int) $row['id_kamar'] ?>">Edit</a>
                <form method="post" action="hapus.php" data-konfirmasi="Hapus <?= e($row['nama_kamar']) ?>? Data tidak bisa dikembalikan.">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $row['id_kamar'] ?>">
                  <button class="btn-kecil bahaya" type="submit">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </table>
      </div>
    </section>
<?php include '../includes/admin_bawah.php'; ?>
