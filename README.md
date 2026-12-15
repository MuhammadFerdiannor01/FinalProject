# KOST/PENGINAPAN HARSYA BJ - UAS Pemrograman Web Dasar

Aplikasi web kos-kosan dengan HTML5, CSS3, JavaScript, PHP Native, dan MySQL (tanpa framework).

## Cara menjalankan (XAMPP)
1. Salin folder project ini ke `C:\xampp\htdocs\` (misalnya jadi `htdocs\uas-kos`).
2. Nyalakan **Apache** dan **MySQL** di XAMPP.
3. Buka `http://localhost/phpmyadmin`, pilih tab **Import**, lalu import file `database.sql`.
4. Buka `http://localhost/uas-kos/` di browser.
5. Login admin: `http://localhost/uas-kos/admin/login.php`
   - Username: `admin`
   - Password: `admin123` (ganti setelah dipakai)

Kalau pengaturan MySQL kamu berbeda, ubah `config/koneksi.php`.

## Fitur
**Visitor (tanpa login):** Beranda, daftar kamar dengan filter tipe, detail kamar.
**Admin (wajib login):** login dan logout, dashboard, lihat, tambah, ubah, dan hapus data kamar (dengan upload foto).

## Keamanan
- Password admin disimpan sebagai hash (`password_hash` dan `password_verify`).
- Semua halaman admin dilindungi `wajib_login()`.
- Query memakai prepared statement, dan keluaran dibersihkan dengan `htmlspecialchars`.
- Form memakai token CSRF, dan hapus data hanya lewat POST.
- Upload foto dicek ukuran dan jenis filenya, lalu namanya diacak.

## Struktur folder
```
config/     koneksi database
includes/   fungsi bantu, header, footer, layout admin
admin/      halaman admin (login, dashboard, kamar, tambah, edit, hapus, logout)
assets/     css, js, img
uploads/    foto kamar
database.sql
```
