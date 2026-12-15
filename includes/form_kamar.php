<?php if (!empty($errors)): ?>
  <div class="alert gagal">
    <ul>
      <?php foreach ($errors as $err): ?>
        <li><?= e($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form-kamar">
  <?= csrf_field() ?>

  <label for="nama_kamar">Nama kamar</label>
  <input id="nama_kamar" name="nama_kamar" type="text" maxlength="50" required value="<?= e($data['nama_kamar']) ?>">

  <label for="tipe">Tipe</label>
  <select id="tipe" name="tipe">
    <?php foreach (TIPE_KAMAR as $t): ?>
      <option value="<?= e($t) ?>"<?= $data['tipe'] === $t ? ' selected' : '' ?>><?= e($t) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="harga">Harga per bulan (angka saja, tanpa titik)</label>
  <input id="harga" name="harga" type="number" min="1" required value="<?= e($data['harga']) ?>">

  <label for="fasilitas">Fasilitas (satu fasilitas per baris)</label>
  <textarea id="fasilitas" name="fasilitas" rows="5" maxlength="500"><?= e($data['fasilitas']) ?></textarea>

  <label for="status">Status</label>
  <select id="status" name="status">
    <?php foreach (STATUS_KAMAR as $s): ?>
      <option value="<?= e($s) ?>"<?= $data['status'] === $s ? ' selected' : '' ?>><?= e(ucfirst($s)) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="foto">Foto kamar (JPG, PNG, atau WEBP, maksimal 2 MB)</label>
  <?php if (!empty($foto_lama)): ?>
    <img class="foto-lama" src="../uploads/<?= e($foto_lama) ?>" alt="Foto saat ini">
    <small>Biarkan kosong kalau tidak ingin mengganti foto.</small>
  <?php endif; ?>
  <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">

  <div class="aksi-form">
    <button class="btn" type="submit"><?= e($tombol) ?></button>
    <a class="btn-batal" href="kamar.php">Batal</a>
  </div>
</form>
