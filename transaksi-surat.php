<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

$menuAktif = 'transaksi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transaksi Surat — Universitas Majalengka</title>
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
            Transaksi Surat
          </h1>
          <p class="page-desc">
            Pengelolaan pencatatan surat masuk dan surat keluar Biro Administrasi Umum.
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

      <!-- Ringkasan Transaksi Surat -->
      <section aria-label="Ringkasan Transaksi Surat" class="summary-grid">
        <article class="card stat">
          <div class="stat__top">
            <span class="user-chip__role">Total Surat Masuk</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg"
                    aria-hidden="true">move_to_inbox</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">158</span>
            <span class="stat__note text-primary">Desember 2026</span>
          </div>
        </article>

        <article class="card stat">
          <div class="stat__top">
            <span class="user-chip__role">Total Surat Keluar</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg" aria-hidden="true">outbox</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">120</span>
            <span class="user-chip__role">Desember 2026</span>
          </div>
        </article>

        <article class="card stat">
          <div class="stat__top">
            <span class="user-chip__role">Perlu Disposisi</span>
            <span class="stat__icon stat__icon--gold">
              <span class="material-symbols-outlined icon-lg"
                    aria-hidden="true">pending_actions</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">7</span>
            <span class="stat__note text-gold">Menunggu tindak lanjut</span>
          </div>
        </article>
      </section>

      <!-- Panel Daftar Transaksi Surat Masuk & Surat Keluar -->
      <section aria-label="Daftar Transaksi Surat" class="panel">
        <!-- Baris Tab, Pencarian & Tombol Aksi -->
        <div class="toolbar">
          <!-- Tab Surat Masuk & Surat Keluar -->
          <div role="tablist" aria-label="Jenis Transaksi Surat" class="tabs">
            <button id="tab-masuk"
                    type="button"
                    role="tab"
                    aria-selected="true"
                    aria-controls="panel-masuk"
                    class="tab-active">
              <span class="material-symbols-outlined icon-md"
                    aria-hidden="true">move_to_inbox</span>
              <span>Surat Masuk</span>
              <span id="badge-masuk" class="tab__badge-active">5</span>
            </button>
            <button id="tab-keluar"
                    type="button"
                    role="tab"
                    aria-selected="false"
                    aria-controls="panel-keluar"
                    class="tab">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">outbox</span>
              <span>Surat Keluar</span>
              <span id="badge-keluar" class="tab__badge">5</span>
            </button>
          </div>

          <!-- Pencarian & Tombol Catat Surat -->
          <div class="toolbar__actions">
            <label class="input-wrap">
              <span aria-hidden="true"
                    class="material-symbols-outlined input-wrap__icon input-wrap__icon--sm">search</span>
              <input id="transaksi-search"
                     type="search"
                     aria-label="Cari nomor agenda, nomor surat, atau perihal"
                     placeholder="Cari no. agenda / perihal..."
                     class="search-input">
            </label>

            <button id="btn-catat-transaksi" type="button" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
              <span id="btn-catat-label">Catat Surat Masuk</span>
            </button>
          </div>
        </div>

        <!-- Panel 1: Tabel Surat Masuk -->
        <div id="panel-masuk" role="tabpanel" aria-labelledby="tab-masuk" class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>No. Agenda</span></th>
                <th class="data-table__th"><span>No. &amp; Tgl. Surat</span></th>
                <th class="data-table__th"><span>Pengirim</span></th>
                <th class="data-table__th"><span>Perihal Surat</span></th>
                <th class="data-table__th"><span>Status</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr data-row-masuk>
                <td class="data-table__no"><span>SM/2026/0418</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">1142/LL4/KL/2026</span>
                    <span class="user-chip__role">08 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>LLDIKTI Wilayah IV</span></td>
                <td class="data-table__td-text"><span>Undangan Rapat Koordinasi Evaluasi Mutu Perguruan Tinggi</span></td>
                <td class="data-table__td">
                  <span class="badge badge--disposisi">Disposisi</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SM/2026/0418" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SM/2026/0418"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SM/2026/0418"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SM/2026/0418"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-masuk>
                <td class="data-table__no"><span>SM/2026/0417</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">800/312/Bappeda</span>
                    <span class="user-chip__role">07 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Bappedalitbang Majalengka</span></td>
                <td class="data-table__td-text"><span>Permohonan Magang Mahasiswa Program Studi Informatika</span></td>
                <td class="data-table__td">
                  <span class="badge badge--selesai">Selesai</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SM/2026/0417" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SM/2026/0417"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SM/2026/0417"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SM/2026/0417"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-masuk>
                <td class="data-table__no"><span>SM/2026/0416</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">045/BPH-UNMA/XII</span>
                    <span class="user-chip__role">06 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Yayasan Pembina UNMA</span></td>
                <td class="data-table__td-text"><span>Penyampaian Anggaran Tahunan dan Rencana Kerja 2027</span></td>
                <td class="data-table__td">
                  <span class="badge badge--terkirim">Diterima</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SM/2026/0416" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SM/2026/0416"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SM/2026/0416"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SM/2026/0416"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-masuk>
                <td class="data-table__no"><span>SM/2026/0415</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">421.3/890/Disdik</span>
                    <span class="user-chip__role">05 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Dinas Pendidikan Kab. Majalengka</span></td>
                <td class="data-table__td-text"><span>Kerja Sama Sosialisasi Penerimaan Mahasiswa Baru 2027</span></td>
                <td class="data-table__td">
                  <span class="badge badge--disposisi">Disposisi</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SM/2026/0415" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SM/2026/0415"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SM/2026/0415"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SM/2026/0415"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-masuk>
                <td class="data-table__no"><span>SM/2026/0414</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">198/BAN-PT/AK/2026</span>
                    <span class="user-chip__role">04 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>BAN-PT Jakarta</span></td>
                <td class="data-table__td-text"><span>Pemberitahuan Jadwal Asesmen Lapangan Prodi Manajemen</span></td>
                <td class="data-table__td">
                  <span class="badge badge--selesai">Selesai</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SM/2026/0414" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SM/2026/0414"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SM/2026/0414"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SM/2026/0414"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr id="empty-masuk" class="hidden">
                <td colspan="6" class="data-table__empty">
                  <span>Tidak ada surat masuk yang sesuai dengan pencarian.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Panel 2: Tabel Surat Keluar -->
        <div id="panel-keluar"
             role="tabpanel"
             aria-labelledby="tab-keluar"
             class="table-wrap hidden">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>No. Agenda</span></th>
                <th class="data-table__th"><span>No. &amp; Tgl. Surat</span></th>
                <th class="data-table__th"><span>Tujuan Surat</span></th>
                <th class="data-table__th"><span>Perihal Surat</span></th>
                <th class="data-table__th"><span>Status</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr data-row-keluar>
                <td class="data-table__no"><span>SK/2026/0142</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">318/UNMA-BAU/XII/2026</span>
                    <span class="user-chip__role">08 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Dekanat Fakultas Teknik</span></td>
                <td class="data-table__td-text"><span>Surat Tugas Pengabdian Masyarakat Dosen Semester Ganjil</span></td>
                <td class="data-table__td">
                  <span class="badge badge--terkirim">Terkirim</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SK/2026/0142" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SK/2026/0142"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SK/2026/0142"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SK/2026/0142"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-keluar>
                <td class="data-table__no"><span>SK/2026/0141</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">317/UNMA-BAAK/XII/2026</span>
                    <span class="user-chip__role">07 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Seluruh Program Studi</span></td>
                <td class="data-table__td-text"><span>Edaran Jadwal Ujian Akhir Semester Ganjil 2026/2027</span></td>
                <td class="data-table__td">
                  <span class="badge badge--terkirim">Terkirim</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SK/2026/0141" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SK/2026/0141"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SK/2026/0141"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SK/2026/0141"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-keluar>
                <td class="data-table__no"><span>SK/2026/0140</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">316/UNMA-REK/XII/2026</span>
                    <span class="user-chip__role">06 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Kepala LLDIKTI Wilayah IV</span></td>
                <td class="data-table__td-text"><span>Laporan Pelaksanaan Tri Dharma Perguruan Tinggi Semester Genap</span></td>
                <td class="data-table__td">
                  <span class="badge badge--disposisi">Menunggu TTD</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SK/2026/0140" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SK/2026/0140"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SK/2026/0140"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SK/2026/0140"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-keluar>
                <td class="data-table__no"><span>SK/2026/0139</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">315/UNMA-LPPM/XII/2026</span>
                    <span class="user-chip__role">05 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Pemkab Majalengka</span></td>
                <td class="data-table__td-text"><span>Permohonan Izin Lokasi Kuliah Kerja Nyata Mahasiswa 2027</span></td>
                <td class="data-table__td">
                  <span class="badge badge--terkirim">Terkirim</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SK/2026/0139" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SK/2026/0139"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SK/2026/0139"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SK/2026/0139"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-row-keluar>
                <td class="data-table__no"><span>SK/2026/0138</span></td>
                <td class="data-table__td">
                  <div class="stack-xs">
                    <span class="text-mono">314/UNMA-BAU/XII/2026</span>
                    <span class="user-chip__role">04 Des 2026</span>
                  </div>
                </td>
                <td class="data-table__td-muted"><span>Biro Keuangan UNMA</span></td>
                <td class="data-table__td-text"><span>Pengajuan Pemeliharaan Sarana Prasarana Gedung Rektorat</span></td>
                <td class="data-table__td">
                  <span class="badge badge--selesai">Diarsipkan</span>
                </td>
                <td class="data-table__td-end">
                  <div class="row-actions">
                    <button type="button" aria-label="Edit surat SK/2026/0138" class="action-edit">
                      <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button"
                            aria-label="Hapus surat SK/2026/0138"
                            class="action-delete">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                    <button type="button"
                            aria-label="Print surat SK/2026/0138"
                            class="action-print">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">print</span>
                      <span>Print</span>
                    </button>
                    <button type="button"
                            aria-label="Disposisi surat SK/2026/0138"
                            class="action-disposisi">
                      <span class="material-symbols-outlined icon-md"
                            aria-hidden="true">assignment_turned_in</span>
                      <span>Disposisi</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr id="empty-keluar" class="hidden">
                <td colspan="6" class="data-table__empty">
                  <span>Tidak ada surat keluar yang sesuai dengan pencarian.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pengaturan Tampilan Halaman & Navigasi Halaman -->
        <div class="table-footer">
          <div class="inline-row">
            <label for="per-page-select" class="table-footer__label">Tampilkan</label>
            <select id="per-page-select" aria-label="Jumlah data per halaman" class="select-mini">
              <option value="5" selected>5</option>
              <option value="10">10</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <span class="user-chip__role">data per halaman</span>
          </div>

          <div class="table-footer__group">
            <span id="pagination-info" class="table-footer__info"><br></span>
            <div class="pager">

              <span id="page-indicator" class="pager__current">1</span>
              <button id="btn-next-page"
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

  <script src="assets/js/transaksi-surat.js"></script>
</body>
</html>
