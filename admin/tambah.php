<?php
require_once '../config/koneksi.php';
require_once '../includes/fungsi.php';
wajib_login();

$judul = 'Tambah Kamar';
$halaman = 'tambah';
$errors = [];
$data = ['nama_kamar' => '', 'tipe' => 'A', 'harga' => '', 'fasilitas' => '', 'status' => 'tersedia'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi form tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    $data = bersihkan_kamar($_POST, $errors);

    $foto = null;
    if (!$errors) {
        $foto = simpan_foto($_FILES['foto'] ?? ['error' => UPLOAD_ERR_NO_FILE], $errors);
    }

    if (!$errors) {
        $harga = (int) $data['harga'];
        $stmt = mysqli_prepare($conn, "INSERT INTO kamar (nama_kamar, tipe, harga, fasilitas, status, foto) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssisss', $data['nama_kamar'], $data['tipe'], $harga, $data['fasilitas'], $data['status'], $foto);
        mysqli_stmt_execute($stmt);
        set_pesan('Kamar berhasil ditambahkan.');
        header('Location: kamar.php');
        exit;
    }
}

$tombol = 'Simpan';
include '../includes/admin_atas.php';
?>
    <h1>Tambah kamar</h1>
    <section class="panel">
      <?php include '../includes/form_kamar.php'; ?>
    </section>
<?php include '../includes/admin_bawah.php'; ?>
