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
                $driverCode = $exception->errorInfo[1] ?? null;
                if (in_array($exception->getCode(), ['42S02', '42S22'], true)) {
                    $error = 'Struktur database belum lengkap. Untuk database lama, jalankan database-profile-migration.sql jika kolom foto_profil belum ada; untuk instalasi baru, impor database.sql.';
                } elseif ($driverCode === 1049) {
                    $error = 'Nama database tidak ditemukan. Periksa konfigurasi database sesuai informasi dari hosting.';
                } else {
                    $error = 'Koneksi database gagal. Periksa host, nama database, username, dan password MySQL dari hosting.';
                }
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
  <script src="auth.js" defer></script>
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
          <input class="control" name="username" type="text" autocomplete="username" minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]{3,50}" required value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" placeholder="Contoh: nadia.putri">
          <span class="hint">3–50 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</span>
        </label>
        <label class="field">
          <span class="field-label">NIS <span class="optional">(opsional)</span></span>
          <input class="control" name="nis" type="text" maxlength="30" value="<?= htmlspecialchars($nis, ENT_QUOTES, 'UTF-8') ?>" placeholder="Nomor induk siswa">
        </label>
        <label class="field">
          <span class="field-label">Kata sandi</span>
          <span class="password-field">
            <input class="control" id="register-password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="4096" required placeholder="Minimal 8 karakter">
            <button class="password-toggle" data-password-toggle type="button" aria-label="Tampilkan kata sandi" aria-controls="register-password" aria-pressed="false">
              <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8"/></svg>
            </button>
          </span>
        </label>
        <label class="field">
          <span class="field-label">Konfirmasi kata sandi</span>
          <span class="password-field">
            <input class="control" id="register-password-confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="4096" required placeholder="Ulangi kata sandi">
            <button class="password-toggle" data-password-toggle type="button" aria-label="Tampilkan kata sandi" aria-controls="register-password-confirmation" aria-pressed="false">
              <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8"/></svg>
            </button>
          </span>
        </label>
        <button class="button login-submit" type="submit">Daftar akun <span aria-hidden="true">→</span></button>
        <p class="login-switch">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
      </form>
      <footer class="login-copyright">© <?= date('Y') ?> Aspirasi Sekolah. Semua hak dilindungi.</footer>
    </section>
  </main>
</body>
</html>
