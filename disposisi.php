<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

$menuAktif = 'disposisi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Disposisi Surat — Universitas Majalengka</title>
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
            Disposisi Surat
          </h1>
          <p class="page-desc">
            Pengelolaan lembar disposisi, tujuan tindak lanjut, dan status penyelesaian surat Universitas Majalengka.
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

      <!-- Pencarian, Filter Status & Buat Disposisi -->
      <section aria-label="Pencarian dan Filter Disposisi" class="filter-panel">
        <div class="filter-row">
          <div class="filter-row__left">
            <div class="filter-search">
              <label for="cari-disposisi" class="sr-only">Cari disposisi</label>
              <span class="material-symbols-outlined filter-search__icon"
                    aria-hidden="true">search</span>
              <input id="cari-disposisi"
                     type="search"
                     placeholder="Cari no. agenda, tujuan disposisi, atau perihal..."
                     class="filter-search__input">
            </div>

            <div>
              <label for="filter-status-disposisi" class="sr-only">Filter Status</label>

            </div>
          </div>

          </div>
      </section>

      <!-- Tabel Daftar Disposisi -->
      <section aria-label="Daftar Disposisi Surat" class="card">
        <div class="section-bar">
          <h2 class="section-title">
            Daftar Lembar Disposisi
          </h2>
          <span id="disposisi-count" class="table-footer__info">3 lembar disposisi</span>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>No</span></th>
                <th class="data-table__th"><span>Tujuan Disposisi</span></th>
                <th class="data-table__th"><span>Isi Disposisi</span></th>
                <th class="data-table__th"><span>Sifat dan Batas Waktu</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr data-disposisi-row
                  data-status="diproses"
                  data-search="1 wakil rektor i mohon hadiri laporkan hasil rapat koordinasi lldikti segera 12 des 2026">
                <td class="data-table__no"><span>1</span></td>
                <td class="data-table__td-strong"><span>Wakil Rektor I</span></td>
                <td class="data-table__td-muted"><span>Mohon hadiri &amp; laporkan hasil rapat koordinasi LLDIKTI</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-urgent">Segera</span>
                    <span class="text-mono-muted">12 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button" class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button" class="action-lembar">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">check_circle</span>
                      <span>Selesai</span>
                    </button>
                  </div>
                </td>
              </tr>

              <tr data-disposisi-row
                  data-status="menunggu"
                  data-search="2 kepala biro akademik jadwalkan koordinasi tim sosialisasi pmb 2027 penting 10 des 2026">
                <td class="data-table__no"><span>2</span></td>
                <td class="data-table__td-strong"><span>Kepala Biro Akademik</span></td>
                <td class="data-table__td-muted"><span>Jadwalkan koordinasi tim sosialisasi PMB 2027</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="stat__note text-gold">Penting</span>
                    <span class="text-mono-muted">10 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button" class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button" class="action-lembar">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">check_circle</span>
                      <span>Selesai</span>
                    </button>
                  </div>
                </td>
              </tr>

              <tr data-disposisi-row
                  data-status="selesai"
                  data-search="3 dekan fakultas teknik tindak lanjuti permohonan magang prodi informatika biasa 09 des 2026">
                <td class="data-table__no"><span>3</span></td>
                <td class="data-table__td-strong"><span>Dekan Fakultas Teknik</span></td>
                <td class="data-table__td-muted"><span>Tindak lanjuti permohonan magang Prodi Informatika</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="user-chip__role">Biasa</span>
                    <span class="text-mono-muted">09 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button" class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button" class="action-lembar">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">check_circle</span>
                      <span>Selesai</span>
                    </button>
                  </div>
                </td>
              </tr>

              <tr id="disposisi-empty-row" class="hidden">
                <td colspan="5" class="data-table__empty">
                  <span>Tidak ada data disposisi yang sesuai dengan filter.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>

<iframe data-snapdom-internal
        aria-hidden="true"
        style="position: absolute; left: -9999px; top: 0px; width: 0px; height: 0px; border: 0px; visibility: hidden; pointer-events: none;"></iframe>

  <script src="assets/js/disposisi.js"></script>
</body>
</html>
