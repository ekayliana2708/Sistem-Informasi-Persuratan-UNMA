<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

$menuAktif = 'agenda';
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
            Pencatatan kronologis nomor agenda surat masuk, surat keluar, dan surat keputusan Universitas Majalengka.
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

      <!-- Filter Rentang Tanggal Buku Agenda (Tampilan Awal) -->
      <section aria-label="Filter Tanggal Buku Agenda" class="filter-panel">
        <form id="agenda-filter-form" class="filter-form">
          <div class="filter-form__main">
            <label for="dari-tanggal" class="field-label">Dari Tanggal</label>
            <input id="dari-tanggal" type="date" required class="field-date">
          </div>

          <div class="filter-form__main">
            <label for="sampai-tanggal" class="field-label">Sampai Tanggal</label>
            <input id="sampai-tanggal" type="date" required class="field-date">
          </div>

          <div class="filter-form__cell">
            <button id="btn-tampilkan-agenda" type="submit" class="btn-filter">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">search</span>
              <span>Tampilkan</span>
            </button>
          </div>
        </form>
      </section>

      <!-- Banner / Pop-up Rentang Tanggal Agenda (Muncul setelah tanggal dimasukkan) -->
      <div id="agenda-range-banner" role="status" aria-live="polite" class="banner hidden">
        <div class="inline-row">
          <span class="material-symbols-outlined banner__icon" aria-hidden="true">info</span>
          <p id="agenda-range-text" class="banner__text">
            Agenda Surat Masuk dari tanggal 1 Desember 2026 sampai dengan tanggal 18 Desember 2026.
          </p>
        </div>
        <button id="close-agenda-banner"
                type="button"
                aria-label="Tutup pemberitahuan rentang tanggal"
                class="banner__close">
          <span class="material-symbols-outlined icon-md" aria-hidden="true">close</span>
        </button>
      </div>

      <!-- Data Agenda Surat Masuk (Muncul setelah tanggal dimasukkan) -->
      <section id="agenda-result-section" aria-label="Data Agenda Surat Masuk" class="card hidden">
        <div class="section-bar">
          <h2 class="section-title">
            Data Agenda Surat Masuk
          </h2>

          <button id="btn-cetak-agenda" type="button" class="btn-danger">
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
              <tr data-agenda-row data-date="2026-12-01">
                <td class="data-table__no"><span>0416</span></td>
                <td class="data-table__td-text"><span>Undangan Rapat Koordinasi LLDIKTI Wilayah IV</span></td>
                <td class="data-table__td-muted"><span>LLDIKTI Wilayah IV</span></td>
                <td class="data-table__td-mono-muted"><span>1142/LL4/KL/2026</span></td>
                <td class="data-table__td-mono-muted"><span>1 Desember 2026</span></td>
                <td class="data-table__td-mono-muted"><span>2 Desember 2026</span></td>
                <td class="data-table__td-label"><span>Siti Rahmawati</span></td>
                <td class="data-table__td-label-muted"><span>-</span></td>
                <td class="data-table__td-end-muted"><span>Diteruskan ke Rektorat</span></td>
              </tr>
              <tr data-agenda-row data-date="2026-12-07">
                <td class="data-table__no"><span>0417</span></td>
                <td class="data-table__td-text"><span>Permohonan Magang Mahasiswa Prodi Informatika</span></td>
                <td class="data-table__td-muted"><span>Bappedalitbang Majalengka</span></td>
                <td class="data-table__td-mono-muted"><span>800/312/Bappeda</span></td>
                <td class="data-table__td-mono-muted"><span>7 Desember 2026</span></td>
                <td class="data-table__td-mono-muted"><span>8 Desember 2026</span></td>
                <td class="data-table__td-label"><span>Siti Rahmawati</span></td>
                <td class="data-table__td-label-muted"><span>-</span></td>
                <td class="data-table__td-end-muted"><span>Arsip Fakultas Teknik</span></td>
              </tr>
              <tr data-agenda-row data-date="2026-12-12">
                <td class="data-table__no"><span>0418</span></td>
                <td class="data-table__td-text"><span>Sosialisasi Penerimaan Mahasiswa Baru 2027</span></td>
                <td class="data-table__td-muted"><span>Dinas Pendidikan Majalengka</span></td>
                <td class="data-table__td-mono-muted"><span>421.3/890/Disdik</span></td>
                <td class="data-table__td-mono-muted"><span>12 Desember 2026</span></td>
                <td class="data-table__td-mono-muted"><span>13 Desember 2026</span></td>
                <td class="data-table__td-label"><span>Siti Rahmawati</span></td>
                <td class="data-table__td-label-muted"><span>-</span></td>
                <td class="data-table__td-end-muted"><span>Disposisi Wakil Rektor I</span></td>
              </tr>
              <tr id="agenda-empty-row" class="hidden">
                <td colspan="9" class="data-table__empty">
                  <span>Tidak ada data agenda surat masuk pada rentang tanggal tersebut.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>

  <script src="assets/js/buku-agenda.js"></script>
</body>
</html>
