<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';

$user = current_user();
if ($user !== null) {
    header('Location: ' . ($user['role'] === 'admin' ? 'admin.php' : 'index.php'));
    exit;
}

$error = '';
$username = '';
$fullName = '';
$nis = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $fullName = trim((string) ($_POST['nama_lengkap'] ?? ''));
    $nis = trim((string) ($_POST['nis'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $error = 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba lagi.';
    } elseif (!preg_match('/\A[a-zA-Z0-9._-]{3,50}\z/', $username)) {
        $error = 'Nama pengguna harus 3–50 karakter dan hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.';
    } elseif ($fullName === '' || strlen($fullName) > 120) {
        $error = 'Nama lengkap wajib diisi dan maksimal 120 karakter.';
    } elseif (strlen($nis) > 30) {
        $error = 'NIS maksimal 30 karakter.';
    } elseif (strlen($password) < 8 || strlen($password) > 4096) {
        $error = 'Kata sandi harus terdiri dari 8–4096 karakter.';
    } elseif ($password !== $passwordConfirmation) {
        $error = 'Konfirmasi kata sandi tidak cocok.';
    } else {
        try {
            $statement = database()->prepare(
                'INSERT INTO users (username, password_hash, nama_lengkap, nis, role)
                 VALUES (:username, :password_hash, :nama_lengkap, :nis, :role)'
            );
            $statement->execute([
                'username' => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'nama_lengkap' => $fullName,
                'nis' => $nis === '' ? null : $nis,
                'role' => 'siswa',
            ]);

            $_SESSION['flash_success'] = 'Akun berhasil dibuat. Silakan masuk dengan akun barumu.';
            header('Location: login.php');
            exit;
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $error = 'Nama pengguna atau NIS sudah terdaftar.';
            } else {
                error_log('Registration database error: ' . $exception->getMessage());
                http_response_code(503);
                $error = 'Pendaftaran belum dapat diproses. Pastikan MySQL aktif dan konfigurasi database sudah benar.';
            }
        }
    }
}

$token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
$escapedError = htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0C5051">
  <meta name="description" content="Buat akun siswa Aspirasi Sekolah.">
  <link rel="icon" type="image/png" sizes="64x64" href="assets/favicon.png">
  <link rel="apple-touch-icon" href="assets/aspirasi-logo.png">
  <title>Daftar Akun — Aspirasi Sekolah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body class="login-page">
  <main class="login-layout">
    <section class="login-brand-panel">
      <a class="login-brand" href="login.php">
        <img src="assets/aspirasi-logo.png" alt="Logo Aspirasi Sekolah">
        <span><strong>Aspirasi Sekolah</strong><small>Suara kamu, perubahan untuk sekolah.</small></span>
      </a>
      <div class="login-message">
        <span class="login-eyebrow">MULAI DARI SINI</span>
        <h1>Suaramu punya<br>arti untuk sekolah.</h1>
        <p>Buat akun siswa untuk menyampaikan aspirasi dan mengikuti kabar penanganannya.</p>
      </div>
      <span class="login-decoration" aria-hidden="true"></span>
    </section>
    <section class="login-form-panel register-form-panel">
      <form class="login-form register-form" method="post" action="register.php">
        <div class="login-form-heading">
          <span class="login-mobile-logo"><img src="assets/aspirasi-logo.png" alt=""></span>
          <span class="eyebrow">AKUN SISWA</span>
          <h2>Buat akun baru</h2>
          <p>Lengkapi data berikut untuk mulai menggunakan Aspirasi Sekolah.</p>
        </div>
        <?php if ($error !== ''): ?>
          <div class="login-error" role="alert"><?= $escapedError ?></div>
        <?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= $token ?>">
        <label class="field">
          <span class="field-label">Nama lengkap</span>
          <input class="control" name="nama_lengkap" type="text" autocomplete="name" maxlength="120" required autofocus value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nama sesuai data sekolah">
        </label>
        <label class="field">
          <span class="field-label">Nama pengguna</span>
          <input class="control" name="username" type="text" autocomplete="username" minlength="3" maxlength="50" pattern="[A-Za-z0-9._-]{3,50}" required value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" placeholder="Contoh: nadia.putri">
          <span class="hint">3–50 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</span>
        </label>
        <label class="field">
          <span class="field-label">NIS <span class="optional">(opsional)</span></span>
          <input class="control" name="nis" type="text" maxlength="30" value="<?= htmlspecialchars($nis, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nomor induk siswa">
        </label>
        <label class="field">
          <span class="field-label">Kata sandi</span>
          <input class="control" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="4096" required placeholder="Minimal 8 karakter">
        </label>
        <label class="field">
          <span class="field-label">Konfirmasi kata sandi</span>
          <input class="control" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="4096" required placeholder="Ulangi kata sandi">
        </label>
        <button class="button login-submit" type="submit">Daftar akun <span aria-hidden="true">→</span></button>
        <p class="login-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
      </form>
      <footer class="login-copyright">© <?= date('Y') ?> Aspirasi Sekolah. Semua hak dilindungi.</footer>
    </section>
  </main>
</body>
</html>
