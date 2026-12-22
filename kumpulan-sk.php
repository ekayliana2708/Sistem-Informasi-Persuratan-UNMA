<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

$menuAktif = 'sk';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kumpulan SK — Universitas Majalengka</title>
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
            Kumpulan Surat Keputusan
          </h1>
          <p class="page-desc">
            Arsip dan pengelolaan Surat Keputusan (SK) Rektorat serta unit kerja Universitas Majalengka.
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

      <!-- Panel Daftar Surat Keputusan -->
      <section aria-label="Daftar Surat Keputusan" class="panel">
        <!-- Baris Filter Kategori, Pencarian & Tombol Aksi -->
        <div class="toolbar">
          <!-- Filter Kategori SK -->
          <div role="tablist" aria-label="Kategori Surat Keputusan" class="tabs-wrap">
            <button type="button" role="tab" aria-selected="true" data-sk-filter="semua" class="tab-compact-active">Semua</button>
            <button type="button" role="tab" aria-selected="false" data-sk-filter="rektorat" class="tab-compact">Rektorat</button>
            <button type="button" role="tab" aria-selected="false" data-sk-filter="fakultas" class="tab-compact">Fakultas</button>
            <button type="button" role="tab" aria-selected="false" data-sk-filter="yayasan" class="tab-compact">Yayasan</button>
          </div>

          <!-- Pencarian & Tombol Tambah SK -->
          <div class="toolbar__actions">
            <label class="input-wrap">
              <span aria-hidden="true"
                    class="material-symbols-outlined input-wrap__icon input-wrap__icon--sm">search</span>
              <input id="sk-search"
                     type="search"
                     aria-label="Cari nomor SK atau tentang surat keputusan"
                     placeholder="Cari no. SK / tentang..."
                     class="search-input-sk">
            </label>

            <button type="button" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
              <span>Tambah SK Baru</span>
            </button>
          </div>
        </div>

        <!-- Tabel Kumpulan SK -->
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>Nomor SK</span></th>
                <th class="data-table__th"><span>Tanggal</span></th>
                <th class="data-table__th"><span>Kategori</span></th>
                <th class="data-table__th"><span>Tentang / Perihal SK</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr data-sk-row data-sk-category="fakultas">
                <td class="data-table__no"><span>082/SK-REK/UNMA/XII/2026</span></td>
                <td class="data-table__td-mono-muted"><span>08 Des 2026</span></td>
                <td class="data-table__td-kategori"><span>SK Panitia</span></td>
                <td class="data-table__td-text"><span>Pengangkatan Panitia Wisuda Sarjana dan Pascasarjana Gelombang II</span></td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button"
                            aria-label="Edit SK 082/SK-REK/UNMA/XII/2026"
                            class="action-edit-sk">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus SK 082/SK-REK/UNMA/XII/2026"
                            class="action-delete-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print SK 082/SK-REK/UNMA/XII/2026"
                            class="action-print-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi SK 082/SK-REK/UNMA/XII/2026"
                            class="action-disposisi-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-sk-row data-sk-category="fakultas">
                <td class="data-table__no"><span>079/SK-FT/UNMA/XI/2026</span></td>
                <td class="data-table__td-mono-muted"><span>28 Nov 2026</span></td>
                <td class="data-table__td-label-muted"><span>SK Dekan</span></td>
                <td class="data-table__td-text"><span>Penetapan Dosen Pembimbing Akademik Fakultas Teknik Semester Ganjil</span></td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button"
                            aria-label="Edit SK 079/SK-FT/UNMA/XI/2026"
                            class="action-edit-sk">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus SK 079/SK-FT/UNMA/XI/2026"
                            class="action-delete-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print SK 079/SK-FT/UNMA/XI/2026"
                            class="action-print-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi SK 079/SK-FT/UNMA/XI/2026"
                            class="action-disposisi-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-sk-row data-sk-category="rektorat">
                <td class="data-table__no"><span>075/SK-REK/UNMA/XI/2026</span></td>
                <td class="data-table__td-mono-muted"><span>21 Nov 2026</span></td>
                <td class="data-table__td-kategori"><span>SK Rektor</span></td>
                <td class="data-table__td-text"><span>Tim Penyusun Borang Akreditasi Program Studi Manajemen</span></td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button"
                            aria-label="Edit SK 075/SK-REK/UNMA/XI/2026"
                            class="action-edit-sk">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus SK 075/SK-REK/UNMA/XI/2026"
                            class="action-delete-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print SK 075/SK-REK/UNMA/XI/2026"
                            class="action-print-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi SK 075/SK-REK/UNMA/XI/2026"
                            class="action-disposisi-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-sk-row data-sk-category="rektorat">
                <td class="data-table__no"><span>071/SK-REK/UNMA/X/2026</span></td>
                <td class="data-table__td-mono-muted"><span>18 Okt 2026</span></td>
                <td class="data-table__td-kategori"><span>SK Rektor</span></td>
                <td class="data-table__td-text"><span>Penetapan Penerima Hibah Penelitian Internal Dosen Universitas Majalengka</span></td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button"
                            aria-label="Edit SK 071/SK-REK/UNMA/X/2026"
                            class="action-edit-sk">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus SK 071/SK-REK/UNMA/X/2026"
                            class="action-delete-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print SK 071/SK-REK/UNMA/X/2026"
                            class="action-print-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi SK 071/SK-REK/UNMA/X/2026"
                            class="action-disposisi-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-sk-row data-sk-category="rektorat">
                <td class="data-table__no"><span>068/SK-REK/UNMA/X/2026</span></td>
                <td class="data-table__td-mono-muted"><span>05 Okt 2026</span></td>
                <td class="data-table__td-kategori"><span>SK Rektor</span></td>
                <td class="data-table__td-text"><span>Kalender Akademik Universitas Majalengka Tahun Akademik 2026/2027</span></td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button"
                            aria-label="Edit SK 068/SK-REK/UNMA/X/2026"
                            class="action-edit-sk">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus SK 068/SK-REK/UNMA/X/2026"
                            class="action-delete-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print SK 068/SK-REK/UNMA/X/2026"
                            class="action-print-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi SK 068/SK-REK/UNMA/X/2026"
                            class="action-disposisi-sk">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr id="sk-empty-row" class="hidden">
                <td colspan="5" class="data-table__empty">
                  <span>Tidak ada surat keputusan yang cocok dengan filter atau pencarian.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pengaturan Tampilan Halaman & Navigasi Halaman -->
        <div class="table-footer">
          <div class="inline-row">
            <label for="sk-per-page" class="table-footer__label">Tampilkan</label>
            <select id="sk-per-page" aria-label="Jumlah data per halaman" class="select-mini">
              <option value="5" selected>5</option>
              <option value="10">10</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <span class="user-chip__role">data per halaman</span>
          </div>

          <div class="table-footer__group">

            <div class="pager">

              <span id="sk-page-indicator" class="pager__current">1</span>
              <button id="sk-next-page"
                      type="button"
                      aria-label="Halaman berikutnya"
                      class="pager__btn"
                      disabled>
                <span>Berikutnya</span>
                <span class="material-symbols-outlined icon-md"
                      aria-hidden="true">chevron_right</span>
              </button>
            </div>
          </div>
        </div>
      </section>
    </main>

  </div>

<iframe data-snapdom-internal
        aria-hidden="true"
        style="position: absolute; left: -9999px; top: 0px; width: 0px; height: 0px; border: 0px; visibility: hidden; pointer-events: none;"></iframe>

  <script src="assets/js/kumpulan-sk.js"></script>
</body>
</html>
