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
$success = (string) ($_SESSION['flash_success'] ?? '');
unset($_SESSION['flash_success']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        $error = 'Sesi formulir tidak valid. Muat ulang halaman, lalu coba lagi.';
    } else {
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $password === '' || strlen($username) > 50) {
            $error = 'Nama pengguna atau kata sandi tidak valid.';
        } else {
            try {
                $statement = database()->prepare(
                    'SELECT id, username, password_hash, nama_lengkap, nis, foto_profil, role
                     FROM users
                     WHERE username = :username
                     LIMIT 1'
                );
                $statement->execute(['username' => $username]);
                $account = $statement->fetch();
            } catch (PDOException $exception) {
                error_log('Login database error: ' . $exception->getMessage());
                http_response_code(503);
                $driverCode = $exception->errorInfo[1] ?? null;
                if (in_array($exception->getCode(), ['42S02', '42S22'], true)) {
                    $error = 'Struktur database belum lengkap. Untuk database lama, jalankan database-profile-migration.sql jika kolom foto_profil belum ada; untuk instalasi baru, impor database.sql.';
                } elseif ($driverCode === 1049) {
                    $error = 'Nama database tidak ditemukan. Periksa konfigurasi database sesuai informasi dari hosting.';
                } else {
                    $error = 'Koneksi database gagal. Periksa host, nama database, username, dan password MySQL dari hosting.';
                }
                $account = false;
            }

            if ($account && password_verify($password, $account['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $account['id'],
                    'username' => $account['username'],
                    'name' => $account['nama_lengkap'],
                    'nis' => $account['nis'],
                    'photo' => $account['foto_profil'],
                    'role' => $account['role'],
                ];
                unset($_SESSION['csrf_token']);
                header('Location: ' . ($account['role'] === 'admin' ? 'admin.php' : 'index.php'));
                exit;
            }

            if ($error === '') {
                $error = 'Nama pengguna atau kata sandi salah.';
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
  <meta name="description" content="Masuk ke Aspirasi Sekolah untuk mengirim dan mengelola aspirasi.">
  <link rel="icon" type="image/png" sizes="64x64" href="assets/favicon.png">
  <link rel="apple-touch-icon" href="assets/aspirasi-logo.png">
  <title>Masuk — Aspirasi Sekolah</title>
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
        <span class="login-eyebrow">RUANG ASPIRASI SEKOLAH</span>
        <h1>Perubahan baik<br>dimulai dari suaramu.</h1>
        <p>Sampaikan kebutuhan sarana belajar dan pantau tindak lanjutnya dengan mudah.</p>
      </div>
      <span class="login-decoration" aria-hidden="true"></span>
    </section>
    <section class="login-form-panel">
      <form class="login-form login-only-form" method="post" action="login.php">
        <div class="login-form-heading">
          <span class="login-mobile-logo"><img src="assets/aspirasi-logo.png" alt=""></span>
          <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
          <h2>Masuk ke akunmu</h2>
          <p>Gunakan akun sekolah untuk melanjutkan.</p>
        </div>
        <?php if ($error !== ''): ?>
          <div class="login-error" role="alert"><?= $escapedError ?></div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
          <div class="login-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <input type="hidden" name="csrf_token" value="<?= $token ?>">
        <label class="field">
          <span class="field-label">Nama pengguna</span>
          <input class="control" name="username" type="text" autocomplete="username" maxlength="50" required autofocus value="<?= htmlspecialchars((string) ($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Masukkan nama pengguna">
        </label>
        <label class="field">
          <span class="field-label">Kata sandi</span>
          <span class="password-field">
            <input class="control" id="login-password" name="password" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi">
            <button class="password-toggle" data-password-toggle type="button" aria-label="Tampilkan kata sandi" aria-controls="login-password" aria-pressed="false">
              <svg class="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="eye-off-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.2 4.1M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8"/></svg>
            </button>
          </span>
        </label>
        <button class="button login-submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
        <p class="login-note">Masuk sebagai siswa atau admin menggunakan akun yang terdaftar.</p>
        <p class="login-switch">Belum punya akun siswa? <a href="register.php">Daftar sekarang</a></p>
      </form>
      <footer class="login-copyright">© <?= date('Y') ?> Aspirasi Sekolah. Semua hak dilindungi.</footer>
    </section>
  </main>
</body>
</html>
