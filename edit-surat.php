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
  <title>Edit Surat — Universitas Majalengka</title>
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
            Edit Surat
          </h1>
          <p class="page-desc">
            Perbarui rincian agenda, klasifikasi, status, atau berkas lampiran surat yang sudah tercatat.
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

      <!-- Formulir Edit Surat -->
      <section aria-label="Formulir Edit Surat" class="form-panel">
        <form id="edit-surat-form" class="form-lg">
          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="edit-jenis-surat" class="field-label">Jenis Surat</label>
              <select id="edit-jenis-surat" class="field-select">
                <option value="masuk" selected>Surat Masuk</option>
                <option value="keluar">Surat Keluar</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="edit-no-agenda" class="field-label">No. Agenda</label>
              <input id="edit-no-agenda"
                     type="text"
                     value="SM/2026/0418"
                     required
                     class="field-date">
            </div>

            <div class="stack-xs">
              <label for="edit-no-surat" class="field-label">No. Surat</label>
              <input id="edit-no-surat"
                     type="text"
                     value="1142/LL4/KL/2026"
                     required
                     class="field-date">
            </div>

            <div class="stack-xs">
              <label for="edit-klasifikasi" class="field-label">Kode Klasifikasi</label>
              <select id="edit-klasifikasi" class="field-select">
                <option value="005" selected>005 — Undangan &amp; Rapat Dinas</option>
                <option value="421.3">421.3 — Pendidikan &amp; Kemahasiswaan</option>
                <option value="800">800 — Kepegawaian &amp; Magang</option>
                <option value="045">045 — Kearsipan &amp; Tata Usaha</option>
                <option value="188.4">188.4 — Keputusan &amp; Kebijakan Rektorat</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="edit-asal-tujuan" class="field-label">Asal / Tujuan Surat</label>
              <input id="edit-asal-tujuan"
                     type="text"
                     value="LLDIKTI Wilayah IV"
                     required
                     class="field-input-plain">
            </div>

            <div class="stack-xs">
              <label for="edit-status" class="field-label">Status Surat</label>
              <select id="edit-status" class="field-select">
                <option value="diterima">Diterima</option>
                <option value="disposisi" selected>Disposisi</option>
                <option value="selesai">Selesai</option>
                <option value="terkirim">Terkirim</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="edit-tgl-surat" class="field-label">Tanggal Surat</label>
              <input id="edit-tgl-surat" type="date" value="2026-12-08" required class="field-date">
            </div>

            <div class="stack-xs">
              <label for="edit-tgl-diterima" class="field-label">Tanggal Diterima / Dikirim</label>
              <input id="edit-tgl-diterima"
                     type="date"
                     value="2026-12-09"
                     required
                     class="field-date">
            </div>
          </div>

          <div class="stack-xs">
            <label for="edit-perihal" class="field-label">Isi Ringkas / Perihal</label>
            <textarea id="edit-perihal"
                      rows="3"
                      required
                      class="field-textarea-plain">Undangan Rapat Koordinasi Evaluasi Mutu Perguruan Tinggi</textarea>
          </div>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="edit-keterangan" class="field-label">Keterangan</label>
              <input id="edit-keterangan"
                     type="text"
                     value="Diteruskan ke Rektorat"
                     class="field-input-plain">
            </div>

            <div class="stack-xs">
              <label for="edit-lampiran"
                     class="field-label">Ganti Lampiran Berkas (PDF / JPG / PNG)</label>
              <input id="edit-lampiran"
                     type="file"
                     accept=".pdf,.jpg,.jpeg,.png"
                     class="field-file">
              <span class="file-note">Berkas saat ini: lampiran_undangan_lldikti.pdf</span>
            </div>
          </div>

          <div class="form-footer">
            <a href="transaksi-surat.php" class="btn-cancel">
              <span>Batal</span>
            </a>

            <button id="btn-simpan-perubahan" type="submit" class="btn-submit">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
              <span>Simpan Perubahan</span>
            </button>
          </div>
        </form>
      </section>
    </main>

  </div>
</body>
</html>
