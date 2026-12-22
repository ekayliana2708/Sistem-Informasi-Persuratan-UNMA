<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

$menuAktif = 'klasifikasi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Klasifikasi Surat — Universitas Majalengka</title>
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
            Klasifikasi Surat
          </h1>
          <p class="page-desc">
            Pengelolaan daftar kode dan kategori klasifikasi arsip surat Universitas Majalengka.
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

      <!-- Pencarian & Tambah Klasifikasi -->
      <section aria-label="Pencarian dan Tambah Klasifikasi" class="filter-panel">
        <div class="filter-row">
          <div class="filter-search">
            <label for="cari-klasifikasi" class="sr-only">Cari klasifikasi</label>
            <span class="material-symbols-outlined filter-search__icon"
                  aria-hidden="true">search</span>
            <input id="cari-klasifikasi"
                   type="search"
                   placeholder="Cari kode atau nama klasifikasi..."
                   class="filter-search__input">
          </div>

          <button id="btn-tambah-klasifikasi" type="button" class="btn">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
            <span>Tambah Klasifikasi</span>
          </button>
        </div>
      </section>

      <!-- Tabel Daftar Klasifikasi -->
      <section aria-label="Daftar Klasifikasi Surat" class="card">
        <div class="section-bar">
          <h2 class="section-title">
            Daftar Kode Klasifikasi
          </h2>

        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="wide-table__th-first"><span>No</span></th>
                <th class="wide-table__th"><span>Kode</span></th>
                <th class="wide-table__th"><span>Nama</span></th>
                <th class="wide-table__th"><span>Uraian</span></th>
                <th class="wide-table__th-last"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr id="klasifikasi-empty-row">
                <td colspan="5" class="data-table__empty-xl">
                  <span>Belum ada data klasifikasi surat.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

      </section>
    </main>

  </div>

  <script src="assets/js/klasifikasi.js"></script>
</body>
</html>
