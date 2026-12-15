<?php
require_once '../config/koneksi.php';
require_once '../includes/fungsi.php';
wajib_login();

// Penghapusan hanya lewat form POST dengan token CSRF, tidak bisa lewat alamat biasa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = mysqli_prepare($conn, "SELECT foto FROM kamar WHERE id_kamar = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $kamar = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($kamar) {
            $stmt = mysqli_prepare($conn, "DELETE FROM kamar WHERE id_kamar = ?");
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            hapus_foto($kamar['foto']);
            set_pesan('Kamar berhasil dihapus.');
        }
    }
}
header('Location: kamar.php');
exit;
