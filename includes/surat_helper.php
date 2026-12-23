<?php
/**
 * includes/surat_helper.php
 * Helper khusus domain surat masuk & surat keluar.
 * Mengimpor helper modular csrf.php, upload.php, log.php, dan format.php
 * sekaligus menyediakan alias fungsi agar tetap kompatibel dengan halaman yang sudah ada.
 */

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/upload.php';
require_once __DIR__ . '/log.php';
require_once __DIR__ . '/format.php';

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

// Alias kompatibilitas untuk halaman yang memanggil nama lama
function suratCsrfToken(): string
{
    return csrfToken();
}

function suratVerifyCsrf(?string $token): bool
{
    return verifyCsrf($token);
}

function suratUploadLampiran(string $fieldName, string $subFolder, int $maxBytes = MAX_UPLOAD_BYTES): array
{
    return uploadLampiran($fieldName, $subFolder, $maxBytes);
}

function suratCatatLog(
    PDO $pdo,
    string $entitas,
    ?int $idEntitas,
    string $aksi,
    ?string $statusBaru,
    string $deskripsi,
    ?int $idUser
): void {
    catatLogPersuratan($pdo, $entitas, $idEntitas, $aksi, $statusBaru, $deskripsi, $idUser);
}
