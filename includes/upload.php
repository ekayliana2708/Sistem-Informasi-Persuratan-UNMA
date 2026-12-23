<?php
/**
 * includes/upload.php
 * Helper validasi, unggah, dan hapus berkas lampiran.
 */

require_once dirname(__DIR__) . '/config/app.php';

/**
 * Mengunggah berkas lampiran dengan validasi ekstensi dan ukuran.
 * Mengembalikan array ['file' => ?string, 'error' => ?string].
 */
function uploadLampiran(
    string $fieldName,
    string $subFolder,
    int $maxBytes = MAX_UPLOAD_BYTES
): array {
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['file' => null, 'error' => null];
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['file' => null, 'error' => 'Gagal mengunggah berkas lampiran.'];
    }

    if ($file['size'] > $maxBytes) {
        $mb = (int) round($maxBytes / (1024 * 1024));
        return ['file' => null, 'error' => "Ukuran berkas melebihi batas maksimal {$mb} MB."];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_UPLOAD_EXT, true)) {
        return ['file' => null, 'error' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.'];
    }

    $uploadDir = UPLOAD_BASE_DIR . '/' . trim($subFolder, '/\\');
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        return ['file' => null, 'error' => 'Folder penyimpanan berkas tidak dapat dibuat.'];
    }

    $fileName = sprintf('%s_%s.%s', date('Ymd_His'), bin2hex(random_bytes(6)), $ext);
    $destPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['file' => null, 'error' => 'Tidak dapat menyimpan berkas ke server.'];
    }

    return ['file' => $fileName, 'error' => null];
}

/**
 * Menghapus berkas lampiran yang tersimpan di folder uploads/.
 */
function deleteLampiran(string $subFolder, ?string $fileName): void
{
    if (empty($fileName)) {
        return;
    }

    $path = UPLOAD_BASE_DIR . '/' . trim($subFolder, '/\\') . '/' . basename($fileName);
    if (is_file($path)) {
        unlink($path);
    }
}
