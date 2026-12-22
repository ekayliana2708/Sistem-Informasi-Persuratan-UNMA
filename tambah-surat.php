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
  <title>Tambah Surat — Universitas Majalengka</title>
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
          <a href="transaksi-surat.php" class="link-back">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Transaksi Surat</span>
          </a>
          <h1 class="page-title">
            Tambah Surat
          </h1>
          <p class="page-desc">
            Catat berkas surat masuk atau surat keluar baru ke dalam sistem arsip Universitas Majalengka.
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

      <!-- Formulir Tambah Surat -->
      <section aria-label="Formulir Tambah Surat" class="form-panel">
        <form id="tambah-surat-form" class="form-lg">
          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="tambah-jenis-surat" class="field-label">Jenis Surat</label>
              <select id="tambah-jenis-surat" class="field-select">
                <option value="masuk" selected>Surat Masuk</option>
                <option value="keluar">Surat Keluar</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="tambah-no-agenda" class="field-label">No. Agenda</label>
              <input id="tambah-no-agenda"
                     type="text"
                     placeholder="Contoh: SM/2026/0419"
                     required
                     class="field-input-mono">
            </div>

            <div class="stack-xs">
              <label for="tambah-no-surat" class="field-label">No. Surat</label>
              <input id="tambah-no-surat"
                     type="text"
                     placeholder="Masukkan nomor resmi surat..."
                     required
                     class="field-input-mono">
            </div>

            <div class="stack-xs">
              <label for="tambah-klasifikasi" class="field-label">Kode Klasifikasi</label>
              <select id="tambah-klasifikasi" class="field-select">
                <option value>Pilih kode klasifikasi...</option>
                <option value="005">005 — Undangan &amp; Rapat Dinas</option>
                <option value="421.3">421.3 — Pendidikan &amp; Kemahasiswaan</option>
                <option value="800">800 — Kepegawaian &amp; Magang</option>
                <option value="045">045 — Kearsipan &amp; Tata Usaha</option>
                <option value="188.4">188.4 — Keputusan &amp; Kebijakan Rektorat</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="tambah-asal-tujuan" class="field-label">Asal / Tujuan Surat</label>
              <input id="tambah-asal-tujuan"
                     type="text"
                     placeholder="Nama instansi pengirim atau tujuan..."
                     required
                     class="field-input">
            </div>

            <div class="stack-xs">
              <label for="tambah-status" class="field-label">Status Surat</label>
              <select id="tambah-status" class="field-select">
                <option value="diterima">Diterima</option>
                <option value="disposisi">Disposisi</option>
                <option value="selesai">Selesai</option>
                <option value="terkirim">Terkirim</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="tambah-tgl-surat" class="field-label">Tanggal Surat</label>
              <input id="tambah-tgl-surat" type="date" required class="field-date">
            </div>

            <div class="stack-xs">
              <label for="tambah-tgl-diterima"
                     class="field-label">Tanggal Diterima / Dikirim</label>
              <input id="tambah-tgl-diterima" type="date" required class="field-date">
            </div>
          </div>

          <div class="stack-xs">
            <label for="tambah-perihal" class="field-label">Isi Ringkas / Perihal</label>
            <textarea id="tambah-perihal"
                      rows="3"
                      placeholder="Tuliskan ringkasan isi atau perihal surat..."
                      required
                      class="field-textarea"></textarea>
          </div>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="tambah-keterangan" class="field-label">Keterangan</label>
              <input id="tambah-keterangan"
                     type="text"
                     placeholder="Catatan tambahan atau tujuan disposisi..."
                     class="field-input">
            </div>

            <div class="stack-xs">
              <label for="tambah-lampiran"
                     class="field-label">Lampiran Berkas (PDF / JPG / PNG)</label>
              <input id="tambah-lampiran"
                     type="file"
                     accept=".pdf,.jpg,.jpeg,.png"
                     class="field-file">
            </div>
          </div>

          <div class="form-footer">
            <a href="transaksi-surat.php" class="btn-cancel">
              <span>Batal</span>
            </a>

            <button id="btn-simpan-surat" type="submit" class="btn-submit">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
              <span>Simpan Surat</span>
            </button>
          </div>
        </form>
      </section>
    </main>

  </div>
</body>
</html>
