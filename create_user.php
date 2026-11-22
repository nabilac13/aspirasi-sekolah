<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/database.php';

if ($argc < 4 || $argc > 5) {
    fwrite(STDERR, "Pemakaian: php create_user.php <username> \"<nama lengkap>\" <siswa|admin> [nis]\n");
    exit(2);
}

[$script, $username, $fullName, $role] = $argv;
$nis = $argv[4] ?? null;

if (
    $username === ''
    || strlen($username) > 50
    || $fullName === ''
    || strlen($fullName) > 120
    || !in_array($role, ['siswa', 'admin'], true)
    || ($nis !== null && strlen($nis) > 30)
) {
    fwrite(STDERR, "Data akun tidak valid. Periksa panjang nama pengguna/nama lengkap dan peran.\n");
    exit(2);
}

fwrite(STDOUT, "Kata sandi (minimal 8 karakter): ");
$password = trim((string) fgets(STDIN));
if (strlen($password) < 8) {
    fwrite(STDERR, "\nKata sandi harus memiliki minimal 8 karakter.\n");
    exit(2);
}

$statement = database()->prepare(
    'INSERT INTO users (username, password_hash, nama_lengkap, nis, role)
     VALUES (:username, :password_hash, :nama_lengkap, :nis, :role)'
);

try {
    $statement->execute([
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'nama_lengkap' => $fullName,
        'nis' => $nis === '' ? null : $nis,
        'role' => $role,
    ]);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        fwrite(STDERR, "Nama pengguna atau NIS sudah terdaftar.\n");
        exit(1);
    }

    throw $exception;
}

fwrite(STDOUT, "Akun {$username} berhasil dibuat sebagai {$role}.\n");
