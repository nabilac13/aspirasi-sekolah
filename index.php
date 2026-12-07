<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
$user = require_role('siswa');
$name = htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8');
$username = htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8');
$profileImage = htmlspecialchars((string) ($user['photo'] ?? ''), ENT_QUOTES, 'UTF-8');
$profileError = htmlspecialchars((string) ($_SESSION['profile_error'] ?? ''), ENT_QUOTES, 'UTF-8');
$profileSuccess = htmlspecialchars((string) ($_SESSION['profile_success'] ?? ''), ENT_QUOTES, 'UTF-8');
unset($_SESSION['profile_error']);
unset($_SESSION['profile_success']);
$token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0C5051">
  <meta name="description" content="Sampaikan aspirasi dan pantau perbaikan sarana sekolah.">
  <link rel="icon" type="image/png" sizes="64x64" href="assets/favicon.png">
  <link rel="apple-touch-icon" href="assets/aspirasi-logo.png">
  <title>Aspirasi Sekolah — Ruang Siswa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <script src="app.js" defer></script>
</head>
<body>
  <div id="app" data-user-name="<?= $name ?>" data-username="<?= $username ?>" data-user-role="siswa" data-profile-image="<?= $profileImage ?>" data-profile-error="<?= $profileError ?>" data-profile-success="<?= $profileSuccess ?>" data-csrf-token="<?= $token ?>"></div>
  <div class="toast-region" id="toast-region" aria-live="polite"></div>
</body>
</html>
