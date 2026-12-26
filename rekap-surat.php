<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';

$menuAktif = 'rekap';
$pdo       = getDbConnection();

$dari  = trim((string) ($_GET['dari'] ?? date('Y-m-01')));
$sampai = trim((string) ($_GET['sampai'] ?? date('Y-m-t')));
$jenis = (string) ($_GET['jenis'] ?? 'semua');
if (!in_array($jenis, ['semua', 'masuk', 'keluar', 'sk'], true)) {
    $jenis = 'semua';
}

// Rekap jumlah surat masuk & keluar per klasifikasi dalam periode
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
$rekapRows = $stmtRekap->fetchAll();

// Hitung jumlah SK dalam periode
$stmtSk = $pdo->prepare('SELECT COUNT(*) FROM tbl_sk WHERE tgl_sk BETWEEN ? AND ?');
$stmtSk->execute([$dari, $sampai]);
$totalSk = (int) $stmtSk->fetchColumn();

$totalMasuk  = 0;
$totalKeluar = 0;
foreach ($rekapRows as $r) {
    $totalMasuk  += (int) $r['jml_masuk'];
    $totalKeluar += (int) $r['jml_keluar'];
}

function rekapFormatTanggal(string $tgl): string
{
    $ts = strtotime($tgl);
    return $ts === false ? $tgl : date('d M Y', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Surat — Universitas Majalengka</title>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Geist+Mono:wght@500&family=Outfit:wght@600;700&display=swap"
        rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/modul-surat.css">
  <link rel="stylesheet" href="assets/css/print.css">
</head>
<body>
  <div class="app">

    <!-- Sidebar Navigasi Utama -->
    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <!-- Area Konten Utama -->
    <main class="main">
      <!-- Header Halaman -->
      <header class="page-header">
        <div class="stack-xs">
          <h1 class="page-title">
            Rekap Surat
          </h1>
          <p class="page-desc">
            Rekapitulasi volume surat masuk, surat keluar, dan surat keputusan berdasarkan periode serta klasifikasi.
          </p>
        </div>

        <div class="page-header__actions">
          <a href="profil_staff.php" class="user-chip">
            <span class="material-symbols-outlined user-chip__icon"
                  aria-hidden="true">account_circle</span>
            <div class="brand-text">
              <span class="user-chip__name"><?= e($nama) ?></span>
              <span class="user-chip__role"><?= e($jabatan) ?></span>
            </div>
          </a>
        </div>
      </header>

      <!-- Filter Periode & Jenis Surat -->
      <section aria-label="Filter Rekapitulasi Surat" class="filter-panel">
        <form id="rekap-filter-form" method="GET" action="rekap-surat.php" class="filter-form">
          <div class="filter-form__col">
            <label for="rekap-dari-tanggal" class="field-label">Dari Tanggal</label>
            <input id="rekap-dari-tanggal"
                   name="dari"
                   type="date"
                   value="<?= e($dari) ?>"
                   required
                   class="field-date">
          </div>

          <div class="filter-form__col">
            <label for="rekap-sampai-tanggal" class="field-label">Sampai Tanggal</label>
            <input id="rekap-sampai-tanggal"
                   name="sampai"
                   type="date"
                   value="<?= e($sampai) ?>"
                   required
                   class="field-date">
          </div>

          <div class="filter-form__col">
            <label for="rekap-jenis-surat" class="field-label">Jenis Surat</label>
            <select id="rekap-jenis-surat" name="jenis" class="field-select">
              <option value="semua"<?= $jenis === 'semua' ? ' selected' : '' ?>>Semua Jenis Surat</option>
              <option value="masuk"<?= $jenis === 'masuk' ? ' selected' : '' ?>>Surat Masuk</option>
              <option value="keluar"<?= $jenis === 'keluar' ? ' selected' : '' ?>>Surat Keluar</option>
              <option value="sk"<?= $jenis === 'sk' ? ' selected' : '' ?>>Surat Keputusan</option>
            </select>
          </div>

          <div class="filter-form__col-plain">
            <button id="btn-tampilkan-rekap" type="submit" class="btn-filter">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">analytics</span>
              <span>Tampilkan Rekap</span>
            </button>
          </div>
        </form>
      </section>

      <!-- Ringkasan Jumlah Surat -->
      <section aria-label="Ringkasan Rekapitulasi" class="summary-grid">
        <article class="card stat">
          <div class="stat__top">
            <span class="user-chip__role">Surat Masuk</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg" aria-hidden="true">move_to_inbox</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value"><?= $totalMasuk ?></span>
            <span class="stat__note text-primary">Pada periode terpilih</span>
          </div>
        </article>

        <article class="card stat">
          <div class="stat__top">
            <span class="user-chip__role">Surat Keluar</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg" aria-hidden="true">outbox</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value"><?= $totalKeluar ?></span>
            <span class="user-chip__role">Pada periode terpilih</span>
          </div>
        </article>

        <article class="card stat">
          <div class="stat__top">
            <span class="user-chip__role">Surat Keputusan (SK)</span>
            <span class="stat__icon stat__icon--gold">
              <span class="material-symbols-outlined icon-lg" aria-hidden="true">gavel</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value"><?= $totalSk ?></span>
            <span class="stat__note text-gold">Pada periode terpilih</span>
          </div>
        </article>
      </section>

      <!-- Tabel Rekapitulasi per Klasifikasi -->
      <section aria-label="Tabel Rekapitulasi Surat per Klasifikasi" class="card">
        <div class="section-bar">
          <div class="stack-xs">
            <h2 class="section-title">
              Rekapitulasi Surat per Klasifikasi
            </h2>
            <p id="rekap-periode-label" class="page-desc">
              Periode <?= e(rekapFormatTanggal($dari)) ?> sampai dengan <?= e(rekapFormatTanggal($sampai)) ?>
            </p>
          </div>

          <div class="toolbar__actions">
            <a href="export-laporan.php?tipe=rekap&amp;jenis=<?= e($jenis) ?>&amp;dari=<?= urlencode($dari) ?>&amp;sampai=<?= urlencode($sampai) ?>"
               class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">table_view</span>
              <span>Ekspor Excel (CSV)</span>
            </a>
            <button id="btn-cetak-rekap" type="button" class="btn-danger" onclick="window.print();">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">print</span>
              <span>Cetak Rekap</span>
            </button>
          </div>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="wide-table__th-first"><span>Kode</span></th>
                <th class="wide-table__th"><span>Klasifikasi Surat</span></th>
                <?php if ($jenis === 'semua' || $jenis === 'masuk'): ?>
                  <th class="wide-table__th-right"><span>Surat Masuk</span></th>
                <?php endif; ?>
                <?php if ($jenis === 'semua' || $jenis === 'keluar'): ?>
                  <th class="wide-table__th-right"><span>Surat Keluar</span></th>
                <?php endif; ?>
                <?php if ($jenis === 'semua'): ?>
                  <th class="wide-table__th-right"><span>Total</span></th>
                <?php endif; ?>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php if ($jenis === 'sk'): ?>
                <tr>
                  <td class="data-table__no"><span>SK</span></td>
                  <td class="data-table__td-text"><span>Total Surat Keputusan (Rektorat, Fakultas, Yayasan)</span></td>
                  <td class="data-table__td-end"><span><?= $totalSk ?></span></td>
                </tr>
              <?php elseif (count($rekapRows) > 0): ?>
                <?php foreach ($rekapRows as $r): ?>
                  <?php
                    $m = (int) $r['jml_masuk'];
                    $k = (int) $r['jml_keluar'];
                  ?>
                  <tr>
                    <td class="data-table__no"><span><?= e((string) $r['kode']) ?></span></td>
                    <td class="data-table__td-text"><span><?= e((string) $r['nama']) ?></span></td>
                    <?php if ($jenis === 'semua' || $jenis === 'masuk'): ?>
                      <td class="data-table__td-end"><span><?= $m ?></span></td>
                    <?php endif; ?>
                    <?php if ($jenis === 'semua' || $jenis === 'keluar'): ?>
                      <td class="data-table__td-end"><span><?= $k ?></span></td>
                    <?php endif; ?>
                    <?php if ($jenis === 'semua'): ?>
                      <td class="data-table__td-end"><strong><?= $m + $k ?></strong></td>
                    <?php endif; ?>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="data-table__empty">
                    <span>Belum ada data klasifikasi surat.</span>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>
</body>
</html>
