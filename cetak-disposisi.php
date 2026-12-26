<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/format.php';

$idRaw = (string) ($_GET['id'] ?? '');
$id    = ctype_digit($idRaw) ? (int) $idRaw : 0;

if ($id <= 0) {
    http_response_code(400);
    exit('ID disposisi tidak valid.');
}

$pdo  = getDbConnection();
$stmt = $pdo->prepare(
    'SELECT d.*, sm.no_agenda, sm.no_surat, sm.asal_surat, sm.perihal,
            sm.tgl_surat, sm.tgl_diterima, k.kode AS kode_klas, k.nama AS nama_klas
     FROM tbl_disposisi d
     LEFT JOIN tbl_surat_masuk sm ON sm.id_surat_masuk = d.id_surat_masuk
     LEFT JOIN tbl_klasifikasi k ON k.id_klasifikasi = sm.id_klasifikasi
     WHERE d.id_disposisi = ?
     LIMIT 1'
);
$stmt->execute([$id]);
$disp = $stmt->fetch();

if (!$disp) {
    http_response_code(404);
    exit('Data disposisi tidak ditemukan.');
}

$statusLabel = [
    'belum_dibaca'    => 'Belum Dibaca',
    'dibaca'          => 'Dibaca',
    'sedang_diproses' => 'Sedang Diproses',
    'selesai'         => 'Selesai',
][$disp['status_tindak_lanjut']] ?? ucfirst((string) $disp['status_tindak_lanjut']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Lembar Disposisi — SM/<?= (int) ($disp['no_agenda'] ?? 0) ?></title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: Arial, Helvetica, sans-serif;
      color: #111827;
      margin: 0;
      padding: 20px;
      background: #f3f4f6;
      font-size: 13px;
      line-height: 1.5;
    }
    .toolbar-print {
      max-width: 794px;
      margin: 0 auto 14px;
      display: flex;
      gap: 8px;
      justify-content: flex-end;
    }
    .btn-print {
      padding: 8px 14px;
      border-radius: 6px;
      border: 1px solid #1e3a8a;
      background: #1e3a8a;
      color: #fff;
      font-size: 13px;
      cursor: pointer;
      text-decoration: none;
    }
    .btn-secondary {
      background: #fff;
      color: #111827;
      border-color: #d1d5db;
    }
    .sheet {
      max-width: 794px;
      margin: 0 auto;
      background: #fff;
      border: 1px solid #111827;
      padding: 28px 32px;
    }
    .kop {
      display: flex;
      align-items: center;
      gap: 16px;
      border-bottom: 3px double #111827;
      padding-bottom: 12px;
      margin-bottom: 16px;
    }
    .kop img { width: 64px; height: 64px; object-fit: contain; }
    .kop-text { flex: 1; text-align: center; }
    .kop-text h1 { margin: 0; font-size: 18px; letter-spacing: 0.5px; text-transform: uppercase; }
    .kop-text p { margin: 2px 0 0; font-size: 12px; color: #374151; }
    .doc-title {
      text-align: center;
      font-size: 16px;
      font-weight: 700;
      text-transform: uppercase;
      margin: 0 0 14px;
      letter-spacing: 1px;
    }
    table.meta {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 14px;
    }
    table.meta td, table.meta th {
      border: 1px solid #111827;
      padding: 8px 10px;
      vertical-align: top;
      text-align: left;
    }
    table.meta th { width: 22%; background: #f9fafb; font-weight: 600; }
    .box-isi {
      border: 1px solid #111827;
      padding: 12px 14px;
      min-height: 140px;
      margin-bottom: 14px;
    }
    .box-isi h2 { margin: 0 0 6px; font-size: 13px; text-transform: uppercase; }
    .ttd {
      display: flex;
      justify-content: flex-end;
      margin-top: 28px;
    }
    .ttd-box { width: 240px; text-align: center; }
    .ttd-space { height: 64px; }
    @media print {
      @page { size: A4 portrait; margin: 10mm; }
      body { background: #fff; padding: 0; }
      .toolbar-print { display: none !important; }
      .sheet { border: 1px solid #000; max-width: 100%; padding: 18px 22px; }
    }
  </style>
</head>
<body>
  <div class="toolbar-print">
    <a href="disposisi.php" class="btn-print btn-secondary">Kembali</a>
    <button type="button" class="btn-print" onclick="window.print();">Cetak Lembar Disposisi</button>
  </div>

  <article class="sheet">
    <header class="kop">
      <img src="assets/img/logo-unma.png" alt="Logo Universitas Majalengka">
      <div class="kop-text">
        <h1>Universitas Majalengka</h1>
        <p>Biro Administrasi Umum &mdash; Tata Persuratan</p>
      </div>
    </header>

    <h2 class="doc-title">Lembar Disposisi</h2>

    <table class="meta">
      <tr>
        <th>Surat Dari</th>
        <td><?= e((string) ($disp['asal_surat'] ?? '-')) ?></td>
        <th>Tgl. Diterima</th>
        <td><?= e(formatTanggal($disp['tgl_diterima'] ?? null)) ?></td>
      </tr>
      <tr>
        <th>No. Surat</th>
        <td><?= e((string) ($disp['no_surat'] ?? '-')) ?></td>
        <th>No. Agenda</th>
        <td>SM/<?= (int) ($disp['no_agenda'] ?? 0) ?></td>
      </tr>
      <tr>
        <th>Tgl. Surat</th>
        <td><?= e(formatTanggal($disp['tgl_surat'] ?? null)) ?></td>
        <th>Sifat</th>
        <td><strong><?= e((string) $disp['sifat']) ?></strong></td>
      </tr>
      <tr>
        <th>Klasifikasi</th>
        <td colspan="3"><?= e(trim(($disp['kode_klas'] ?? '') . ' ' . ($disp['nama_klas'] ?? '')) ?: '-') ?></td>
      </tr>
      <tr>
        <th>Perihal</th>
        <td colspan="3"><?= e((string) ($disp['perihal'] ?? '-')) ?></td>
      </tr>
      <tr>
        <th>Diteruskan Kepada</th>
        <td><?= e((string) $disp['tujuan']) ?></td>
        <th>Batas Waktu</th>
        <td><?= e(formatTanggal($disp['batas_waktu'] ?? null)) ?></td>
      </tr>
      <tr>
        <th>Status Tindak Lanjut</th>
        <td><?= e($statusLabel) ?></td>
        <th>Catatan</th>
        <td><?= e((string) ($disp['catatan'] ?: '-')) ?></td>
      </tr>
    </table>

    <div class="box-isi">
      <h2>Isi / Instruksi Disposisi</h2>
      <p style="margin:0; white-space:pre-line;"><?= e((string) $disp['isi_disposisi']) ?></p>
    </div>

    <div class="ttd">
      <div class="ttd-box">
        <div>Majalengka, <?= e(date('d M Y')) ?></div>
        <div><strong>Pejabat / Penginput</strong></div>
        <div class="ttd-space"></div>
        <div>( _______________________ )</div>
      </div>
    </div>
  </article>
</body>
</html>
