<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/format.php';

$idRaw = (string) ($_GET['id'] ?? '');
$id    = ctype_digit($idRaw) ? (int) $idRaw : 0;

if ($id <= 0) {
    http_response_code(400);
    exit('ID surat keluar tidak valid.');
}

$pdo  = getDbConnection();
$stmt = $pdo->prepare(
    'SELECT sk.*, k.kode AS kode_klas, k.nama AS nama_klas, u.nama AS nama_pencatat
     FROM tbl_surat_keluar sk
     LEFT JOIN tbl_klasifikasi k ON k.id_klasifikasi = sk.id_klasifikasi
     LEFT JOIN tbl_user u ON u.id_user = sk.id_user
     WHERE sk.id_surat_keluar = ?
     LIMIT 1'
);
$stmt->execute([$id]);
$surat = $stmt->fetch();

if (!$surat) {
    http_response_code(404);
    exit('Data surat keluar tidak ditemukan.');
}

[$statusLabel] = statusBadgeMeta((string) $surat['status_keluar']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Surat Keluar — SK/<?= (int) $surat['no_agenda'] ?></title>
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
    table.meta th { width: 25%; background: #f9fafb; font-weight: 600; }
    .box-isi {
      border: 1px solid #111827;
      padding: 12px 14px;
      min-height: 110px;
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
    <a href="transaksi-surat.php" class="btn-print btn-secondary">Kembali</a>
    <button type="button" class="btn-print" onclick="window.print();">Cetak Surat Keluar</button>
  </div>

  <article class="sheet">
    <header class="kop">
      <img src="assets/img/logo-unma.png" alt="Logo Universitas Majalengka">
      <div class="kop-text">
        <h1>Universitas Majalengka</h1>
        <p>Biro Administrasi Umum &mdash; Tata Persuratan</p>
      </div>
    </header>

    <h2 class="doc-title">Lembar Kendali Surat Keluar</h2>

    <table class="meta">
      <tr>
        <th>No. Agenda</th>
        <td>SK/<?= (int) $surat['no_agenda'] ?></td>
        <th>Tgl. Dicatat</th>
        <td><?= e(formatTanggal($surat['tgl_catat'] ?? null)) ?></td>
      </tr>
      <tr>
        <th>No. Surat</th>
        <td><?= e((string) $surat['no_surat']) ?></td>
        <th>Tgl. Surat</th>
        <td><?= e(formatTanggal($surat['tgl_surat'] ?? null)) ?></td>
      </tr>
      <tr>
        <th>Tujuan Surat</th>
        <td colspan="3"><?= e((string) $surat['tujuan']) ?></td>
      </tr>
      <tr>
        <th>Klasifikasi</th>
        <td><?= e(trim(($surat['kode_klas'] ?? '') . ' ' . ($surat['nama_klas'] ?? '')) ?: '-') ?></td>
        <th>Status</th>
        <td><strong><?= e($statusLabel) ?></strong></td>
      </tr>
      <tr>
        <th>Pencatat</th>
        <td colspan="3"><?= e((string) ($surat['nama_pencatat'] ?? '-')) ?></td>
      </tr>
      <tr>
        <th>Keterangan</th>
        <td colspan="3"><?= e((string) ($surat['keterangan'] ?: '-')) ?></td>
      </tr>
    </table>

    <div class="box-isi">
      <h2>Perihal / Isi Ringkas</h2>
      <p style="margin:0; white-space:pre-line;"><?= e((string) ($surat['perihal'] ?: $surat['isi'])) ?></p>
    </div>

    <div class="box-isi">
      <h2>Catatan Persetujuan / Arahan Distribusi</h2>
      <p style="margin:0; white-space:pre-line;"><?= e((string) ($surat['catatan_arahan'] ?: '-')) ?></p>
    </div>

    <div class="ttd">
      <div class="ttd-box">
        <div>Majalengka, <?= e(date('d M Y')) ?></div>
        <div><strong>Pejabat / Tata Usaha</strong></div>
        <div class="ttd-space"></div>
        <div>( _______________________ )</div>
      </div>
    </div>
  </article>
</body>
</html>
