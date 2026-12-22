<?php
/**
 * includes/surat_helper.php
 * Helper modular untuk operasi CRUD surat masuk & surat keluar.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mengambil atau membuat token CSRF di session.
 */
function suratCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi token CSRF dari request POST.
 */
function suratVerifyCsrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Mengambil daftar klasifikasi surat dari database.
 */
function suratGetKlasifikasi(PDO $pdo): array
{
    $stmt = $pdo->query(
        'SELECT id_klasifikasi, kode, nama
         FROM tbl_klasifikasi
         ORDER BY kode ASC'
    );

    return $stmt->fetchAll();
}

/**
 * Memetakan status dari form ke ENUM yang valid sesuai jenis surat.
 */
function suratNormalizeStatus(string $jenis, string $status): string
{
    if ($jenis === 'masuk') {
        $map = [
            'diterima'       => 'diterima',
            'disposisi'      => 'didisposisikan',
            'didisposisikan' => 'didisposisikan',
            'diproses'       => 'diproses',
            'selesai'        => 'selesai',
            'diarsipkan'     => 'diarsipkan',
        ];
        return $map[$status] ?? 'diterima';
    }

    $map = [
        'konsep'               => 'konsep',
        'menunggu_persetujuan' => 'menunggu_persetujuan',
        'disetujui'            => 'disetujui',
        'terkirim'             => 'terkirim',
        'diarsipkan'           => 'diarsipkan',
    ];
    return $map[$status] ?? 'konsep';
}

/**
 * Mengunggah berkas lampiran surat dengan validasi ekstensi & ukuran.
 * Mengembalikan array ['file' => ?string, 'error' => ?string].
 */
function suratUploadLampiran(string $fieldName, string $subFolder, int $maxBytes = 5242880): array
{
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['file' => null, 'error' => null];
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['file' => null, 'error' => 'Gagal mengunggah berkas lampiran.'];
    }

    if ($file['size'] > $maxBytes) {
        return ['file' => null, 'error' => 'Ukuran berkas melebihi batas maksimal 5 MB.'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
    if (!in_array($ext, $allowed, true)) {
        return ['file' => null, 'error' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.'];
    }

    $uploadDir = dirname(__DIR__) . '/uploads/' . $subFolder;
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
 * Mencatat aktivitas persuratan ke tbl_log_persuratan.
 */
function suratCatatLog(
    PDO $pdo,
    string $entitas,
    ?int $idEntitas,
    string $aksi,
    ?string $statusBaru,
    string $deskripsi,
    ?int $idUser
): void {
    $stmt = $pdo->prepare(
        'INSERT INTO tbl_log_persuratan (entitas, id_entitas, aksi, status_baru, deskripsi, id_user)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$entitas, $idEntitas, $aksi, $statusBaru, $deskripsi, $idUser]);
}
