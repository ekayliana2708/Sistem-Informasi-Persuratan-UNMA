<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';

$menuAktif = 'agenda';
$pdo       = getDbConnection();

$dari   = trim((string) ($_GET['dari'] ?? ''));
$sampai = trim((string) ($_GET['sampai'] ?? ''));
$hasFilter = ($dari !== '' && $sampai !== '');

$agendaRows = [];
if ($hasFilter) {
    $stmt = $pdo->prepare(
        'SELECT sm.no_agenda, sm.perihal, sm.isi, sm.asal_surat, sm.no_surat,
                sm.tgl_surat, sm.tgl_diterima, sm.keterangan,
                u.nama AS nama_penerima
         FROM tbl_surat_masuk sm
         LEFT JOIN tbl_user u ON u.id_user = sm.id_user
         WHERE sm.tgl_diterima BETWEEN ? AND ?
         ORDER BY sm.no_agenda ASC, sm.tgl_diterima ASC'
    );
    $stmt->execute([$dari, $sampai]);
    $agendaRows = $stmt->fetchAll();
}

function agendaFormatTanggal(?string $tgl): string
{
    if (!$tgl) {
        return '-';
    }
    $ts = strtotime($tgl);
    return $ts === false ? $tgl : date('d M Y', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buku Agenda — Universitas Majalengka</title>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Geist+Mono:wght@500&family=Outfit:wght@600;700&display=swap"
        rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/modul-surat.css">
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
            Buku Agenda
          </h1>
          <p class="page-desc">
            Pencatatan kronologis nomor agenda surat masuk berdasarkan rentang tanggal diterima.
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

      <!-- Filter Rentang Tanggal Buku Agenda -->
      <section aria-label="Filter Tanggal Buku Agenda" class="filter-panel">
        <form id="agenda-filter-form" method="GET" action="buku-agenda.php" class="filter-form">
          <div class="filter-form__main">
            <label for="dari-tanggal" class="field-label">Dari Tanggal</label>
            <input id="dari-tanggal" name="dari" type="date" value="<?= e($dari) ?>" required class="field-date">
          </div>

          <div class="filter-form__main">
            <label for="sampai-tanggal" class="field-label">Sampai Tanggal</label>
            <input id="sampai-tanggal" name="sampai" type="date" value="<?= e($sampai) ?>" required class="field-date">
          </div>

          <div class="filter-form__cell">
            <button id="btn-tampilkan-agenda" type="submit" class="btn-filter">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">search</span>
              <span>Tampilkan</span>
            </button>
          </div>
        </form>
      </section>

      <?php if ($hasFilter): ?>
        <!-- Banner Rentang Tanggal Agenda -->
        <div id="agenda-range-banner" role="status" aria-live="polite" class="banner">
          <div class="inline-row">
            <span class="material-symbols-outlined banner__icon" aria-hidden="true">info</span>
            <p id="agenda-range-text" class="banner__text">
              Agenda Surat Masuk dari tanggal <?= e(agendaFormatTanggal($dari)) ?> sampai dengan tanggal <?= e(agendaFormatTanggal($sampai)) ?> (<?= count($agendaRows) ?> data).
            </p>
          </div>
          <button id="close-agenda-banner"
                  type="button"
                  aria-label="Tutup pemberitahuan rentang tanggal"
                  class="banner__close"
                  onclick="this.parentElement.classList.add('hidden');">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">close</span>
          </button>
        </div>

        <!-- Data Agenda Surat Masuk -->
        <section id="agenda-result-section" aria-label="Data Agenda Surat Masuk" class="card">
          <div class="section-bar">
            <h2 class="section-title">
              Data Agenda Surat Masuk
            </h2>

            <button id="btn-cetak-agenda" type="button" class="btn-danger" onclick="window.print();">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">print</span>
              <span>Cetak</span>
            </button>
          </div>

          <div class="table-wrap">
            <table class="data-table">
              <thead>
                <tr class="data-table__head">
                  <th class="data-table__th-first"><span>No Agenda</span></th>
                  <th class="data-table__th"><span>Isi Ringkas</span></th>
                  <th class="data-table__th"><span>Asal Surat</span></th>
                  <th class="data-table__th"><span>No. Surat</span></th>
                  <th class="data-table__th"><span>Tgl Surat</span></th>
                  <th class="data-table__th"><span>Tgl Diterima</span></th>
                  <th class="data-table__th"><span>Penerima</span></th>
                  <th class="data-table__th"><span>Paraf</span></th>
                  <th class="data-table__th-end"><span>Keterangan</span></th>
                </tr>
              </thead>
              <tbody class="data-table__body">
                <?php if (count($agendaRows) > 0): ?>
                  <?php foreach ($agendaRows as $row): ?>
                    <tr>
                      <td class="data-table__no"><span><?= str_pad((string) $row['no_agenda'], 4, '0', STR_PAD_LEFT) ?></span></td>
                      <td class="data-table__td-text"><span><?= e((string) ($row['perihal'] ?: $row['isi'])) ?></span></td>
                      <td class="data-table__td-muted"><span><?= e((string) $row['asal_surat']) ?></span></td>
                      <td class="data-table__td-mono-muted"><span><?= e((string) $row['no_surat']) ?></span></td>
                      <td class="data-table__td-mono-muted"><span><?= e(agendaFormatTanggal($row['tgl_surat'])) ?></span></td>
                      <td class="data-table__td-mono-muted"><span><?= e(agendaFormatTanggal($row['tgl_diterima'])) ?></span></td>
                      <td class="data-table__td-muted"><span><?= e((string) ($row['nama_penerima'] ?? '-')) ?></span></td>
                      <td class="data-table__td-muted"><span></span></td>
                      <td class="data-table__td-end"><span><?= e((string) ($row['keterangan'] ?? '-')) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="9" class="data-table__empty">
                      <span>Tidak ada surat masuk pada rentang tanggal tersebut.</span>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </section>
      <?php endif; ?>
    </main>

  </div>
</body>
</html>
