<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/database.php';

$sessionUser = current_user();
if ($sessionUser === null || !in_array($sessionUser['role'] ?? null, ['siswa', 'admin'], true)) {
    header('Location: login.php');
    exit;
}

$user = require_role($sessionUser['role']);
$redirect = $user['role'] === 'admin' ? 'admin.php' : 'index.php';
$fail = static function (string $message) use ($redirect): never {
    $_SESSION['profile_error'] = $message;
    header('Location: ' . $redirect);
    exit;
};

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

if (!csrf_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    $fail('Sesi tidak valid. Muat ulang halaman, lalu coba lagi.');
}

$operation = (string) ($_POST['operation'] ?? '');
$userId = (int) $user['id'];
$oldPhoto = isset($user['photo']) && is_string($user['photo']) ? $user['photo'] : '';
$oldFile = null;
if (preg_match('/\Auploads\/profiles\/user-' . $userId . '-[a-f0-9]{32}\.(?:jpg|png|webp)\z/', $oldPhoto)) {
    $oldFile = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $oldPhoto);
}

if ($operation === 'remove') {
    try {
        $statement = database()->prepare('UPDATE users SET foto_profil = NULL WHERE id = :id');
        $statement->execute(['id' => $userId]);
    } catch (PDOException $exception) {
        error_log('Profile image removal database error: ' . $exception->getMessage());
        $fail('Foto profil belum dapat dihapus. Coba lagi nanti.');
    }

    $_SESSION['user']['photo'] = null;
    if ($oldFile !== null && is_file($oldFile) && !unlink($oldFile)) {
        error_log('Unable to remove profile image file for user ' . $userId . '.');
    }
    $_SESSION['profile_success'] = 'Foto profil berhasil dihapus.';
    header('Location: ' . $redirect);
    exit;
}

if ($operation !== 'upload') {
    http_response_code(400);
    $fail('Aksi profil tidak dikenali.');
}

$upload = $_FILES['profile_image'] ?? null;
if (!is_array($upload) || !isset($upload['error'], $upload['tmp_name'], $upload['size'])) {
    $fail('Pilih foto profil terlebih dahulu.');
}

if ($upload['error'] !== UPLOAD_ERR_OK) {
    $message = match ($upload['error']) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran foto maksimal 2 MB.',
        UPLOAD_ERR_NO_FILE => 'Pilih foto profil terlebih dahulu.',
        default => 'Foto gagal diunggah. Silakan coba lagi.',
    };
    $fail($message);
}

if ($upload['size'] < 1 || $upload['size'] > 2 * 1024 * 1024 || !is_uploaded_file($upload['tmp_name'])) {
    $fail('Foto harus berukuran maksimal 2 MB.');
}

try {
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($upload['tmp_name']);
    $imageInfo = @getimagesize($upload['tmp_name']);
} catch (Throwable $exception) {
    error_log('Profile image validation error: ' . $exception->getMessage());
    $fail('File yang dipilih bukan foto yang valid.');
}

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp',
];
if (
    !is_string($mime)
    || !isset($allowedTypes[$mime])
    || $imageInfo === false
    || ($imageInfo['mime'] ?? null) !== $mime
) {
    $fail('Format foto harus JPG, PNG, atau WebP.');
}

$width = (int) $imageInfo[0];
$height = (int) $imageInfo[1];
if ($width < 1 || $height < 1 || $width > 5000 || $height > 5000 || $width * $height > 12_500_000) {
    $fail('Dimensi foto terlalu besar. Gunakan foto maksimal 5000 × 5000 piksel.');
}

$relativeDirectory = 'uploads/profiles';
$uploadDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'profiles';
if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory)) {
    error_log('Unable to create profile image directory.');
    $fail('Folder penyimpanan foto belum tersedia. Hubungi administrator.');
}

$relativePath = $relativeDirectory . '/user-' . $userId . '-' . bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
$destination = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
if (!move_uploaded_file($upload['tmp_name'], $destination)) {
    error_log('Unable to move uploaded profile image for user ' . $userId . '.');
    $fail('Foto gagal disimpan. Coba lagi nanti.');
}

try {
    $statement = database()->prepare('UPDATE users SET foto_profil = :photo WHERE id = :id');
    $statement->execute(['photo' => $relativePath, 'id' => $userId]);
} catch (PDOException $exception) {
    unlink($destination);
    error_log('Profile image update database error: ' . $exception->getMessage());
    $fail('Foto belum dapat disimpan. Coba lagi nanti.');
}

$_SESSION['user']['photo'] = $relativePath;
if ($oldFile !== null && is_file($oldFile) && !unlink($oldFile)) {
    error_log('Unable to remove replaced profile image for user ' . $userId . '.');
}
$_SESSION['profile_success'] = 'Foto profil berhasil diperbarui.';
header('Location: ' . $redirect);
exit;
