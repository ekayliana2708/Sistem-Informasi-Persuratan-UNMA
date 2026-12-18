<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$user      = currentUser();
$nama      = $user['nama'];
$jabatan   = $user['jabatan_unit'];
$namaDepan = trim(explode(',', $nama)[0]); // tanpa gelar

// Pop-up "Login Berhasil" hanya muncul sekali setelah login
$tampilToast = !empty($_SESSION['flash_login']);
unset($_SESSION['flash_login']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Tata Persuratan &mdash; Universitas Majalengka</title>
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Geist+Mono:wght@500&family=Outfit:wght@600;700&display=swap"
        rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app">

    <!-- Sidebar Navigasi Utama -->
    <aside class="sidebar">
      <div class="sidebar__top">
        <div class="brand">
          <img src="assets/img/logo-unma.png" alt="Logo Universitas Majalengka" class="brand-logo">
          <div class="brand-text">
            <span class="brand-name">UNIVERSITAS MAJALENGKA</span>
            <span class="brand-sub">Tata Persuratan</span>
          </div>
        </div>

        <nav aria-label="Navigasi Utama" class="nav">
          <a href="beranda.php" aria-current="page" class="nav__link nav__link--active">
            <span class="material-symbols-outlined icon-lg" aria-hidden="true">dashboard</span>
            <span>Beranda</span>
          </a>
          <a href="#transaksi-surat" class="nav__link">
            <span class="material-symbols-outlined icon-lg" aria-hidden="true">mail</span>
            <span>Transaksi Surat</span>
          </a>
          <a href="#buku-agenda" class="nav__link">
            <span class="material-symbols-outlined icon-lg" aria-hidden="true">menu_book</span>
            <span>Buku Agenda</span>
          </a>
          <a href="#galeri" class="nav__link">
            <span class="material-symbols-outlined icon-lg" aria-hidden="true">photo_library</span>
            <span>Galeri</span>
          </a>
          <a href="#klasifikasi" class="nav__link">
            <span class="material-symbols-outlined icon-lg" aria-hidden="true">category</span>
            <span>Klasifikasi</span>
          </a>
          <a href="#pengaturan" class="nav__link">
            <span class="material-symbols-outlined icon-lg" aria-hidden="true">settings</span>
            <span>Pengaturan</span>
          </a>
        </nav>
      </div>

      <div class="sidebar__foot">
        <a href="logout.php" class="nav__link">
          <span class="material-symbols-outlined icon-lg" aria-hidden="true">logout</span>
          <span>Keluar Sesi</span>
        </a>
        <span class="version">UNMA-SIMSURAT v2.4</span>
      </div>
    </aside>

    <!-- Area Konten Utama -->
    <main class="main">
      <header class="page-header">
        <div class="page-header__text">
          <h1 class="page-title">Beranda Tata Persuratan</h1>
          <p class="page-desc">
            Ringkasan agenda surat masuk, surat keluar, dan lembar disposisi Biro Administrasi Umum.
          </p>
        </div>

        <a href="profil-staf.php" class="user-chip">
          <span class="material-symbols-outlined user-chip__icon"
                aria-hidden="true">account_circle</span>
          <div class="user-chip__text">
            <span class="user-chip__name"><?= e($nama) ?></span>
            <span class="user-chip__role"><?= e($jabatan) ?></span>
          </div>
        </a>
      </header>

      <!-- Kartu Ringkasan Metrik -->
      <section aria-label="Ringkasan Statistik Persuratan" class="stats">
        <article class="card stat">
          <div class="stat__top">
            <span class="stat__label">Surat Masuk</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg"
                    aria-hidden="true">move_to_inbox</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">18</span>
            <span class="stat__note text-primary">+4 hari ini</span>
          </div>
        </article>
        <article class="card stat">
          <div class="stat__top">
            <span class="stat__label">Surat Keluar</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg" aria-hidden="true">outbox</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">142</span>
            <span class="stat__note text-muted">Bulan ini</span>
          </div>
        </article>
        <article class="card stat">
          <div class="stat__top">
            <span class="stat__label">Disposisi</span>
            <span class="stat__icon stat__icon--gold">
              <span class="material-symbols-outlined icon-lg"
                    aria-hidden="true">pending_actions</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">7</span>
            <span class="stat__note text-gold">Menunggu</span>
          </div>
        </article>
        <article class="card stat">
          <div class="stat__top">
            <span class="stat__label">Arsip Terindeks</span>
            <span class="stat__icon">
              <span class="material-symbols-outlined icon-lg" aria-hidden="true">inventory_2</span>
            </span>
          </div>
          <div class="stat__bottom">
            <span class="stat__value">2.840</span>
            <span class="stat__note text-muted">Tahun 2026</span>
          </div>
        </article>
      </section>

      <!-- Diagram Statistik Garis per Minggu -->
      <section aria-label="Statistik Surat per Minggu" class="card">
        <div class="section-head">
          <div class="section-head__text">
            <h2 class="section-title">Statistik Surat per Minggu</h2>
            <p class="section-desc">
              Rekapitulasi mingguan surat masuk dan surat keluar bulan Desember 2026.
            </p>
          </div>
          <div class="legend">
            <div class="legend-item">
              <span class="legend-dot legend-dot--in" aria-hidden="true"></span>
              Surat Masuk
            </div>
            <div class="legend-item">
              <span class="legend-dot legend-dot--out" aria-hidden="true"></span>
              Surat Keluar
            </div>
          </div>
        </div>

        <div class="chart-wrap">
          <svg viewBox="0 0 760 200"
               class="chart"
               role="img"
               aria-label="Grafik garis statistik surat masuk dan keluar per minggu">
            <line x1="40" y1="20" x2="730" y2="20" class="chart-grid"/>
            <line x1="40" y1="85" x2="730" y2="85" class="chart-grid"/>
            <line x1="40" y1="150" x2="730" y2="150" class="chart-base"/>

            <text x="28" y="24" text-anchor="end" class="chart-axis">50</text>
            <text x="28" y="89" text-anchor="end" class="chart-axis">25</text>
            <text x="28" y="154" text-anchor="end" class="chart-axis">0</text>

            <!-- Surat Masuk: 32, 41, 38, 47 -->
            <polyline class="chart-line chart-line--in" points="110,67 285,43 460,51 635,28"/>
            <circle cx="110" cy="67" r="4.5" class="chart-dot--in"/>
            <text x="110" y="55" text-anchor="middle" class="chart-val chart-val--in">32</text>
            <circle cx="285" cy="43" r="4.5" class="chart-dot--in"/>
            <text x="285" y="31" text-anchor="middle" class="chart-val chart-val--in">41</text>
            <circle cx="460" cy="51" r="4.5" class="chart-dot--in"/>
            <text x="460" y="39" text-anchor="middle" class="chart-val chart-val--in">38</text>
            <circle cx="635" cy="28" r="4.5" class="chart-dot--in"/>
            <text x="635" y="16" text-anchor="middle" class="chart-val chart-val--in">47</text>

            <!-- Surat Keluar: 24, 31, 29, 36 -->
            <polyline class="chart-line chart-line--out" points="110,88 285,69 460,75 635,56"/>
            <circle cx="110" cy="88" r="4.5" class="chart-dot--out"/>
            <text x="110" y="108" text-anchor="middle" class="chart-val chart-val--out">24</text>
            <circle cx="285" cy="69" r="4.5" class="chart-dot--out"/>
            <text x="285" y="89" text-anchor="middle" class="chart-val chart-val--out">31</text>
            <circle cx="460" cy="75" r="4.5" class="chart-dot--out"/>
            <text x="460" y="95" text-anchor="middle" class="chart-val chart-val--out">29</text>
            <circle cx="635" cy="56" r="4.5" class="chart-dot--out"/>
            <text x="635" y="76" text-anchor="middle" class="chart-val chart-val--out">36</text>

            <text x="110" y="176" text-anchor="middle" class="chart-xlabel">Minggu 1</text>
            <text x="285" y="176" text-anchor="middle" class="chart-xlabel">Minggu 2</text>
            <text x="460" y="176" text-anchor="middle" class="chart-xlabel">Minggu 3</text>
            <text x="635" y="176" text-anchor="middle" class="chart-xlabel">Minggu 4</text>
          </svg>
        </div>
      </section>

      <!-- Tabel Agenda Surat Terbaru -->
      <section aria-label="Agenda Surat Terbaru" class="card">
        <div class="section-head section-head--split">
          <div class="section-head__text">
            <h2 class="section-title">Agenda Persuratan Terbaru</h2>
            <p class="section-desc">Daftar surat masuk dan surat keluar terbaru.</p>
          </div>
          <div class="table-tools">
            <label class="input-wrap">
              <span class="material-symbols-outlined input-wrap__icon input-wrap__icon--sm"
                    aria-hidden="true">search</span>
              <input id="agenda-search"
                     type="search"
                     aria-label="Cari nomor agenda atau perihal surat"
                     placeholder="Cari no. agenda / perihal..."
                     class="input input--icon input--search">
            </label>
            <button type="button" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
              <span>Catat Surat Baru</span>
            </button>
          </div>
        </div>

        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th>No. Agenda</th>
                <th>Jenis</th>
                <th>Perihal Surat</th>
                <th>Pengirim / Tujuan</th>
                <th>Tanggal</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="agenda-table-body">
              <tr data-agenda-row>
                <td class="td-no">SM/2026/0418</td>
                <td class="td-jenis td-jenis--masuk">Masuk</td>
                <td class="td-perihal">Undangan Rapat Koordinasi LLDIKTI Wilayah IV</td>
                <td class="td-pihak">LLDIKTI Wilayah IV</td>
                <td class="td-tgl">08 Des 2026</td>
                <td><span class="badge badge--disposisi">Disposisi</span></td>
              </tr>
              <tr data-agenda-row>
                <td class="td-no">SK/2026/0142</td>
                <td class="td-jenis td-jenis--keluar">Keluar</td>
                <td class="td-perihal">Surat Tugas Pengabdian Masyarakat Fakultas Teknik</td>
                <td class="td-pihak">Dekanat Fakultas Teknik</td>
                <td class="td-tgl">08 Des 2026</td>
                <td><span class="badge badge--terkirim">Terkirim</span></td>
              </tr>
              <tr data-agenda-row>
                <td class="td-no">SM/2026/0417</td>
                <td class="td-jenis td-jenis--masuk">Masuk</td>
                <td class="td-perihal">Permohonan Magang Mahasiswa Pemkab Majalengka</td>
                <td class="td-pihak">Bappedalitbang Majalengka</td>
                <td class="td-tgl">07 Des 2026</td>
                <td><span class="badge badge--selesai">Selesai</span></td>
              </tr>
              <tr data-agenda-row>
                <td class="td-no">SK/2026/0141</td>
                <td class="td-jenis td-jenis--keluar">Keluar</td>
                <td class="td-perihal">Edaran Jadwal Ujian Akhir Semester Ganjil</td>
                <td class="td-pihak">Seluruh Program Studi</td>
                <td class="td-tgl">07 Des 2026</td>
                <td><span class="badge badge--terkirim">Terkirim</span></td>
              </tr>
              <tr id="agenda-empty-row" class="hidden">
                <td colspan="6" class="td-empty">
                  Tidak ada surat yang cocok dengan nomor agenda atau perihal tersebut.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>

  <?php if ($tampilToast): ?>
  <!-- Pop-up Notifikasi Login Berhasil di Bawah Ujung Kanan -->
  <div id="login-success-toast" role="status" aria-live="polite" class="toast">
    <span class="material-symbols-outlined toast__icon" aria-hidden="true">check_circle</span>
    <div class="toast__body">
      <span class="toast__title">Login Berhasil</span>
      <p class="toast__text">
        Selamat datang, <?= e($namaDepan) ?>. Sesi Portal Tata Persuratan aktif.
      </p>
    </div>
    <button id="close-toast" type="button" aria-label="Tutup notifikasi" class="toast__close">
      <span class="material-symbols-outlined icon-md" aria-hidden="true">close</span>
    </button>
  </div>
  <?php endif; ?>

  <script src="assets/js/beranda.js"></script>
</body>
</html>
