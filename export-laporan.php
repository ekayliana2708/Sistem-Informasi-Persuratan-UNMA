<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';

$pdo    = getDbConnection();
$tipe   = (string) ($_GET['tipe'] ?? '');
$dari   = trim((string) ($_GET['dari'] ?? date('Y-m-01')));
$sampai = trim((string) ($_GET['sampai'] ?? date('Y-m-t')));
$jenis  = (string) ($_GET['jenis'] ?? 'masuk');

if ($tipe === 'agenda') {
    $isKeluar = $jenis === 'keluar';
    $filename = sprintf(
        'buku-agenda-%s-%s-sd-%s.csv',
        $isKeluar ? 'surat-keluar' : 'surat-masuk',
        $dari,
        $sampai
    );

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 agar rapi saat dibuka di Excel

    if ($isKeluar) {
        fputcsv($out, ['No Agenda', 'Isi Ringkas / Perihal', 'Tujuan Surat', 'No. Surat', 'Tgl Surat', 'Tgl Dicatat', 'Pencatat', 'Status', 'Keterangan']);
        $stmt = $pdo->prepare(
            'SELECT sk.no_agenda, sk.perihal, sk.isi, sk.tujuan, sk.no_surat,
                    sk.tgl_surat, sk.tgl_catat, sk.status_keluar, sk.keterangan,
                    u.nama AS nama_petugas
             FROM tbl_surat_keluar sk
             LEFT JOIN tbl_user u ON u.id_user = sk.id_user
             WHERE sk.tgl_catat BETWEEN ? AND ?
             ORDER BY sk.no_agenda ASC, sk.tgl_catat ASC'
        );
        $stmt->execute([$dari, $sampai]);
        foreach ($stmt->fetchAll() as $r) {
            fputcsv($out, [
                'SK/' . str_pad((string) $r['no_agenda'], 4, '0', STR_PAD_LEFT),
                $r['perihal'] ?: $r['isi'],
                $r['tujuan'],
                $r['no_surat'],
                $r['tgl_surat'],
                $r['tgl_catat'],
                $r['nama_petugas'] ?? '-',
                $r['status_keluar'],
                $r['keterangan'] ?? '-',
            ]);
        }
    } else {
        fputcsv($out, ['No Agenda', 'Isi Ringkas / Perihal', 'Asal Surat', 'No. Surat', 'Tgl Surat', 'Tgl Diterima', 'Penerima', 'Status', 'Keterangan']);
        $stmt = $pdo->prepare(
            'SELECT sm.no_agenda, sm.perihal, sm.isi, sm.asal_surat, sm.no_surat,
                    sm.tgl_surat, sm.tgl_diterima, sm.status_surat, sm.keterangan,
                    u.nama AS nama_petugas
             FROM tbl_surat_masuk sm
             LEFT JOIN tbl_user u ON u.id_user = sm.id_user
             WHERE sm.tgl_diterima BETWEEN ? AND ?
             ORDER BY sm.no_agenda ASC, sm.tgl_diterima ASC'
        );
        $stmt->execute([$dari, $sampai]);
        foreach ($stmt->fetchAll() as $r) {
            fputcsv($out, [
                'SM/' . str_pad((string) $r['no_agenda'], 4, '0', STR_PAD_LEFT),
                $r['perihal'] ?: $r['isi'],
                $r['asal_surat'],
                $r['no_surat'],
                $r['tgl_surat'],
                $r['tgl_diterima'],
                $r['nama_petugas'] ?? '-',
                $r['status_surat'],
                $r['keterangan'] ?? '-',
            ]);
        }
    }

    fclose($out);
    exit;
}

if ($tipe === 'rekap') {
    if (!in_array($jenis, ['semua', 'masuk', 'keluar', 'sk'], true)) {
        $jenis = 'semua';
    }
    $filename = sprintf('rekap-surat-%s-%s-sd-%s.csv', $jenis, $dari, $sampai);

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");

    if ($jenis === 'sk') {
        $stmtSk = $pdo->prepare('SELECT COUNT(*) FROM tbl_sk WHERE tgl_sk BETWEEN ? AND ?');
        $stmtSk->execute([$dari, $sampai]);
        $totalSk = (int) $stmtSk->fetchColumn();
        fputcsv($out, ['Kode', 'Keterangan', 'Jumlah']);
        fputcsv($out, ['SK', 'Total Surat Keputusan (Rektorat, Fakultas, Yayasan)', $totalSk]);
    } else {
        $headers = ['Kode', 'Klasifikasi Surat'];
        if ($jenis === 'semua' || $jenis === 'masuk') {
            $headers[] = 'Surat Masuk';
        }
        if ($jenis === 'semua' || $jenis === 'keluar') {
            $headers[] = 'Surat Keluar';
        }
        if ($jenis === 'semua') {
            $headers[] = 'Total';
        }
        fputcsv($out, $headers);

        $stmtRekap = $pdo->prepare(
            'SELECT k.kode, k.nama,
                    COALESCE(sm.jml_masuk, 0) AS jml_masuk,
                    COALESCE(skl.jml_keluar, 0) AS jml_keluar
             FROM tbl_klasifikasi k
             LEFT JOIN (
                 SELECT id_klasifikasi, COUNT(*) AS jml_masuk
                 FROM tbl_surat_masuk
                 WHERE tgl_diterima BETWEEN ? AND ?
                 GROUP BY id_klasifikasi
             ) sm ON sm.id_klasifikasi = k.id_klasifikasi
             LEFT JOIN (
                 SELECT id_klasifikasi, COUNT(*) AS jml_keluar
                 FROM tbl_surat_keluar
                 WHERE tgl_catat BETWEEN ? AND ?
                 GROUP BY id_klasifikasi
             ) skl ON skl.id_klasifikasi = k.id_klasifikasi
             ORDER BY k.kode ASC'
        );
        $stmtRekap->execute([$dari, $sampai, $dari, $sampai]);
        foreach ($stmtRekap->fetchAll() as $r) {
            $m = (int) $r['jml_masuk'];
            $k = (int) $r['jml_keluar'];
            $line = [$r['kode'], $r['nama']];
            if ($jenis === 'semua' || $jenis === 'masuk') {
                $line[] = $m;
            }
            if ($jenis === 'semua' || $jenis === 'keluar') {
                $line[] = $k;
            }
            if ($jenis === 'semua') {
                $line[] = $m + $k;
            }
            fputcsv($out, $line);
        }
    }

    fclose($out);
    exit;
}

http_response_code(400);
exit('Parameter tipe ekspor tidak valid.');
