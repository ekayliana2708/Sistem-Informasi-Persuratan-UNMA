<?php
/**
 * includes/format.php
 * Helper format tanggal dan tampilan badge status.
 */

/**
 * Format tanggal YYYY-MM-DD menjadi DD MMM YYYY.
 */
function formatTanggal(?string $tgl): string
{
    if ($tgl === null || $tgl === '') {
        return '-';
    }

    $ts = strtotime($tgl);
    if ($ts === false) {
        return $tgl;
    }

    return date('d M Y', $ts);
}

/**
 * Mengembalikan label dan class CSS badge untuk status surat.
 */
function statusBadgeMeta(string $status): array
{
    return match ($status) {
        'diterima'             => ['Diterima', 'badge badge--diterima'],
        'didisposisikan'       => ['Disposisi', 'badge badge--disposisi'],
        'diproses'             => ['Diproses', 'badge badge--disposisi'],
        'selesai'              => ['Selesai', 'badge badge--selesai'],
        'konsep'               => ['Konsep', 'badge badge--diterima'],
        'menunggu_persetujuan' => ['Menunggu', 'badge badge--disposisi'],
        'disetujui'            => ['Disetujui', 'badge badge--selesai'],
        'terkirim'             => ['Terkirim', 'badge badge--selesai'],
        'diarsipkan'           => ['Diarsipkan', 'badge badge--selesai'],
        default                => [ucfirst($status), 'badge badge--diterima'],
    };
}
