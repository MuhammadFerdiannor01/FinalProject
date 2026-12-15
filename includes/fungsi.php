<?php
// Fungsi bantu yang dipakai di banyak halaman.

const TIPE_KAMAR = ['A', 'B', 'VIP'];
const STATUS_KAMAR = ['tersedia', 'terisi'];

function mulai_session()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Mengamankan teks sebelum ditampilkan di HTML (mencegah XSS)
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}

// ----- Login admin -----
function sudah_login()
{
    mulai_session();
    return isset($_SESSION['id_user']);
}

// Dipasang di paling atas setiap halaman admin: visitor dilempar ke halaman login
function wajib_login()
{
    if (!sudah_login()) {
        header('Location: login.php');
        exit;
    }
}

// ----- Token CSRF: memastikan form benar-benar dikirim dari situs ini -----
function csrf_token()
{
    mulai_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid()
{
    mulai_session();
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// ----- Pesan yang tampil sekali (contoh: "Data berhasil disimpan") -----
function set_pesan($teks)
{
    mulai_session();
    $_SESSION['pesan'] = $teks;
}

function ambil_pesan()
{
    mulai_session();
    $pesan = $_SESSION['pesan'] ?? '';
    unset($_SESSION['pesan']);
    return $pesan;
}

// ----- Validasi form kamar (dipakai halaman tambah dan edit) -----
function bersihkan_kamar($post, &$errors)
{
    $data = [
        'nama_kamar' => trim($post['nama_kamar'] ?? ''),
        'tipe'       => $post['tipe'] ?? '',
        'harga'      => trim($post['harga'] ?? ''),
        'fasilitas'  => trim($post['fasilitas'] ?? ''),
        'status'     => $post['status'] ?? '',
    ];
    if ($data['nama_kamar'] === '' || mb_strlen($data['nama_kamar']) > 50) {
        $errors[] = 'Nama kamar wajib diisi (maksimal 50 karakter).';
    }
    if (!in_array($data['tipe'], TIPE_KAMAR, true)) {
        $errors[] = 'Tipe kamar tidak valid.';
    }
    if (!ctype_digit($data['harga']) || (int) $data['harga'] < 1) {
        $errors[] = 'Harga harus berupa angka lebih dari 0.';
    }
    if (mb_strlen($data['fasilitas']) > 500) {
        $errors[] = 'Fasilitas maksimal 500 karakter.';
    }
    if (!in_array($data['status'], STATUS_KAMAR, true)) {
        $errors[] = 'Status kamar tidak valid.';
    }
    return $data;
}

// ----- Upload foto: cek ukuran dan jenis file yang sebenarnya, nama diacak -----
function simpan_foto($file, &$errors)
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Upload foto gagal. Coba lagi.';
        return null;
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Ukuran foto maksimal 2 MB.';
        return null;
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($ekstensi[$mime])) {
        $errors[] = 'Foto harus berformat JPG, PNG, atau WEBP.';
        return null;
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $ekstensi[$mime];
    if (!move_uploaded_file($file['tmp_name'], dirname(__DIR__) . '/uploads/' . $nama)) {
        $errors[] = 'Foto tidak bisa disimpan di folder uploads.';
        return null;
    }
    return $nama;
}

function hapus_foto($nama)
{
    if ($nama && preg_match('/^[A-Za-z0-9._-]+$/', $nama)) {
        $path = dirname(__DIR__) . '/uploads/' . $nama;
        if (is_file($path)) {
            unlink($path);
        }
    }
}

// ----- Tampilan kartu kamar (dipakai di Beranda dan halaman Kamar) -----
function daftar_fasilitas($teks)
{
    return array_filter(array_map('trim', preg_split('/\R/', (string) $teks)));
}

function kartu_kamar($r)
{
    $foto = $r['foto']
        ? '<img src="uploads/' . e($r['foto']) . '" alt="Foto ' . e($r['nama_kamar']) . '" loading="lazy">'
        : '<span class="tanpa-foto">Belum ada foto</span>';
    $item = '';
    foreach (daftar_fasilitas($r['fasilitas']) as $f) {
        $item .= '<li>' . e($f) . '</li>';
    }
    $status = e($r['status']);
    return '<article class="room">'
        . '<a class="foto-kamar" href="detail.php?id=' . (int) $r['id_kamar'] . '">' . $foto . '</a>'
        . '<h3>' . e($r['nama_kamar']) . '</h3>'
        . '<p class="type">Tipe ' . e($r['tipe']) . '</p>'
        . '<p class="price">' . rupiah($r['harga']) . '<small> / bulan</small></p>'
        . '<ul>' . $item . '</ul>'
        . '<span class="badge ' . $status . '">' . ucfirst($status) . '</span>'
        . '<a class="link-detail" href="detail.php?id=' . (int) $r['id_kamar'] . '">Lihat detail</a>'
        . '</article>';
}
