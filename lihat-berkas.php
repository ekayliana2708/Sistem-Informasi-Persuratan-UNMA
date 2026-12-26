<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/app.php';

$folderMap = [
    'masuk'  => 'surat_masuk',
    'keluar' => 'surat_keluar',
    'sk'     => 'sk',
];

$jenis = (string) ($_GET['jenis'] ?? '');
$file  = (string) ($_GET['file'] ?? '');

if (!isset($folderMap[$jenis]) || $file === '') {
    http_response_code(400);
    exit('Permintaan berkas tidak valid.');
}

// Cegah path traversal
$safeName = basename($file);
$ext      = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
if (!in_array($ext, ALLOWED_UPLOAD_EXT, true)) {
    http_response_code(403);
    exit('Format berkas tidak diizinkan.');
}

$filePath = UPLOAD_BASE_DIR . '/' . $folderMap[$jenis] . '/' . $safeName;
if (!is_file($filePath)) {
    http_response_code(404);
    exit('Berkas tidak ditemukan.');
}

$mimeMap = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
];
$mime        = $mimeMap[$ext] ?? 'application/octet-stream';
$isDownload  = isset($_GET['download']) && $_GET['download'] === '1';
$disposition = $isDownload ? 'attachment' : 'inline';

header('Content-Type: ' . $mime);
header('Content-Disposition: ' . $disposition . '; filename="' . $safeName . '"');
header('Content-Length: ' . filesize($filePath));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=300');

readfile($filePath);
exit;
