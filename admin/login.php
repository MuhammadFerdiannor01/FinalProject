<?php
require_once '../config/koneksi.php';
require_once '../includes/fungsi.php';

mulai_session();
if (sudah_login()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $error = 'Sesi form tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Prepared statement: isian pengguna tidak pernah disambung langsung ke query
        $stmt = mysqli_prepare($conn, "SELECT id_user, password, nama_lengkap FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            header('Location: dashboard.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin | KOST/PENGINAPAN HARSYA BJ</title>
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="halaman-login">
  <main class="login-box">
    <h1>Login Admin</h1>
    <?php if ($error): ?>
      <div class="alert gagal"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <label for="username">Username</label>
      <input id="username" name="username" type="text" required autofocus>
      <label for="password">Password</label>
      <input id="password" name="password" type="password" required>
      <button class="btn" type="submit">Masuk</button>
    </form>
    <p class="kembali"><a href="../index.php">Kembali ke situs</a></p>
  </main>
</body>
</html>
