<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

$menuAktif = 'rekap';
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
        <form id="rekap-filter-form" class="filter-form">
          <div class="filter-form__col">
            <label for="rekap-dari-tanggal" class="field-label">Dari Tanggal</label>
            <input id="rekap-dari-tanggal"
                   type="date"
                   value="2026-12-01"
                   required
                   class="field-date">
          </div>

          <div class="filter-form__col">
            <label for="rekap-sampai-tanggal" class="field-label">Sampai Tanggal</label>
            <input id="rekap-sampai-tanggal"
                   type="date"
                   value="2026-12-18"
                   required
                   class="field-date">
          </div>

          <div class="filter-form__col">
            <label for="rekap-jenis-surat" class="field-label">Jenis Surat</label>
            <select id="rekap-jenis-surat" class="field-select">
              <option value="semua">Semua Jenis Surat</option>
              <option value="masuk">Surat Masuk</option>
              <option value="keluar">Surat Keluar</option>
              <option value="sk">Surat Keputusan</option>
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

      <!-- Tabel Rekapitulasi per Klasifikasi -->
      <section aria-label="Tabel Rekapitulasi Surat per Klasifikasi" class="card">
        <div class="section-bar">
          <div class="stack-xs">
            <h2 class="section-title">
              Rekapitulasi Surat per Klasifikasi
            </h2>
            <p id="rekap-periode-label" class="page-desc">
              Periode 1 Desember 2026 sampai dengan 18 Desember 2026
            </p>
          </div>

          <button id="btn-cetak-rekap" type="button" class="btn-danger">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">print</span>
            <span>Cetak Rekap</span>
          </button>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="wide-table__th-first"><span>Kode</span></th>
                <th class="wide-table__th"><span>Klasifikasi Surat</span></th>
                <th class="wide-table__th-right"
                    data-col-jenis="masuk"><span>Surat Masuk</span></th>
                <th class="wide-table__th-right"
                    data-col-jenis="keluar"><span>Surat Keluar</span></th>
                <th class="wide-table__th-right"
                    data-col-jenis="sk"><span>Surat Keputusan</span></th>
                <th class="wide-table__th-last"><span>Total</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr data-rekap-row data-masuk="42" data-keluar="28" data-sk="4">
                <td class="wide-table__no"><span>005</span></td>
                <td class="wide-table__td-text"><span>Undangan &amp; Rapat Dinas</span></td>
                <td class="wide-table__td-num" data-col-jenis="masuk"><span>42</span></td>
                <td class="wide-table__td-num" data-col-jenis="keluar"><span>28</span></td>
                <td class="wide-table__td-num" data-col-jenis="sk"><span>4</span></td>
                <td class="wide-table__td-total" data-row-total><span>74</span></td>
              </tr>
              <tr data-rekap-row data-masuk="36" data-keluar="24" data-sk="6">
                <td class="wide-table__no"><span>421.3</span></td>
                <td class="wide-table__td-text"><span>Pendidikan &amp; Kemahasiswaan</span></td>
                <td class="wide-table__td-num" data-col-jenis="masuk"><span>36</span></td>
                <td class="wide-table__td-num" data-col-jenis="keluar"><span>24</span></td>
                <td class="wide-table__td-num" data-col-jenis="sk"><span>6</span></td>
                <td class="wide-table__td-total" data-row-total><span>66</span></td>
              </tr>
              <tr data-rekap-row data-masuk="31" data-keluar="19" data-sk="5">
                <td class="wide-table__no"><span>800</span></td>
                <td class="wide-table__td-text"><span>Kepegawaian &amp; Magang</span></td>
                <td class="wide-table__td-num" data-col-jenis="masuk"><span>31</span></td>
                <td class="wide-table__td-num" data-col-jenis="keluar"><span>19</span></td>
                <td class="wide-table__td-num" data-col-jenis="sk"><span>5</span></td>
                <td class="wide-table__td-total" data-row-total><span>55</span></td>
              </tr>
              <tr data-rekap-row data-masuk="25" data-keluar="17" data-sk="2">
                <td class="wide-table__no"><span>045</span></td>
                <td class="wide-table__td-text"><span>Kearsipan &amp; Tata Usaha</span></td>
                <td class="wide-table__td-num" data-col-jenis="masuk"><span>25</span></td>
                <td class="wide-table__td-num" data-col-jenis="keluar"><span>17</span></td>
                <td class="wide-table__td-num" data-col-jenis="sk"><span>2</span></td>
                <td class="wide-table__td-total" data-row-total><span>44</span></td>
              </tr>
              <tr data-rekap-row data-masuk="14" data-keluar="8" data-sk="7">
                <td class="wide-table__no"><span>188.4</span></td>
                <td class="wide-table__td-text"><span>Keputusan &amp; Kebijakan Rektorat</span></td>
                <td class="wide-table__td-num" data-col-jenis="masuk"><span>14</span></td>
                <td class="wide-table__td-num" data-col-jenis="keluar"><span>8</span></td>
                <td class="wide-table__td-num" data-col-jenis="sk"><span>7</span></td>
                <td class="wide-table__td-total" data-row-total><span>29</span></td>
              </tr>
            </tbody>
            <tfoot>
              <tr class="wide-table__foot">
                <td colspan="2" class="wide-table__td-label"><span>Jumlah Keseluruhan</span></td>
                <td id="foot-total-masuk"
                    class="wide-table__td-sum"
                    data-col-jenis="masuk"><span>148</span></td>
                <td id="foot-total-keluar"
                    class="wide-table__td-sum"
                    data-col-jenis="keluar"><span>96</span></td>
                <td id="foot-total-sk"
                    class="wide-table__td-sum"
                    data-col-jenis="sk"><span>24</span></td>
                <td id="foot-grand-total" class="wide-table__td-grand"><span>268</span></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </section>
    </main>

  </div>

  <script src="assets/js/rekap-surat.js"></script>
</body>
</html>
