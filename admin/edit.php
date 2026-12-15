<?php
require_once '../config/koneksi.php';
require_once '../includes/fungsi.php';
wajib_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$kamar = null;
if ($id) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM kamar WHERE id_kamar = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $kamar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}
if (!$kamar) {
    set_pesan('Data kamar tidak ditemukan.');
    header('Location: kamar.php');
    exit;
}

$judul = 'Edit Kamar';
$halaman = 'kamar';
$errors = [];
$data = $kamar;
$foto_lama = $kamar['foto'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Sesi form tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    $data = bersihkan_kamar($_POST, $errors);

    $foto_baru = null;
    if (!$errors) {
        $foto_baru = simpan_foto($_FILES['foto'] ?? ['error' => UPLOAD_ERR_NO_FILE], $errors);
    }

    if (!$errors) {
        $harga = (int) $data['harga'];
        $foto = $foto_baru ?? $kamar['foto'];
        $stmt = mysqli_prepare($conn, "UPDATE kamar SET nama_kamar = ?, tipe = ?, harga = ?, fasilitas = ?, status = ?, foto = ? WHERE id_kamar = ?");
        mysqli_stmt_bind_param($stmt, 'ssisssi', $data['nama_kamar'], $data['tipe'], $harga, $data['fasilitas'], $data['status'], $foto, $id);
        mysqli_stmt_execute($stmt);
        if ($foto_baru) {
            hapus_foto($kamar['foto']);
        }
        set_pesan('Data kamar berhasil diubah.');
        header('Location: kamar.php');
        exit;
    }
}

$tombol = 'Simpan perubahan';
include '../includes/admin_atas.php';
?>
    <h1>Edit kamar</h1>
    <section class="panel">
      <?php include '../includes/form_kamar.php'; ?>
    </section>
<?php include '../includes/admin_bawah.php'; ?>
