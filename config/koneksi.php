<?php
// Koneksi ke database MySQL (sesuaikan dengan pengaturan XAMPP kamu)
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'kos_harsya';

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi database gagal. Pastikan MySQL menyala dan database.sql sudah di-import.');
}
mysqli_set_charset($conn, 'utf8mb4');
