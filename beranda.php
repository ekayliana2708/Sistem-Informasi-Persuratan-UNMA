<?php
require __DIR__ . '/includes/auth.php';

$judulHalaman = 'Beranda Tata Persuratan';
$menuAktif    = 'beranda';

// ---------------------------------------------------------------
// DATA CONTOH — ganti dengan query MySQL (PDO/mysqli) milikmu.
// ---------------------------------------------------------------
$namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$bulanIni  = $namaBulan[(int) date('n')] . ' ' . date('Y');

$statistik = [
    ['label' => 'Surat Masuk',     'nilai' => '18',    'ikon' => 'move_to_inbox',   'catatan' => '+4 hari ini', 'warna' => 'primary',   'kelasCatatan' => 'text-light-primary'],
    ['label' => 'Surat Keluar',    'nilai' => '142',   'ikon' => 'outbox',          'catatan' => 'Bulan ini',   'warna' => 'primary',   'kelasCatatan' => 'text-light-on-surface-variant'],
    ['label' => 'Disposisi',       'nilai' => '7',     'ikon' => 'pending_actions', 'catatan' => 'Menunggu',    'warna' => 'secondary', 'kelasCatatan' => 'text-light-secondary'],
    ['label' => 'Arsip Terindeks', 'nilai' => '2.840', 'ikon' => 'inventory_2',     'catatan' => 'Tahun ' . date('Y'), 'warna' => 'primary', 'kelasCatatan' => 'text-light-on-surface-variant'],
];

$mingguan = [
    'label'  => ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
    'masuk'  => [32, 41, 38, 47],
    'keluar' => [24, 31, 29, 36],<?php
declare(strict_types=1);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

// Halaman ini hanya untuk staf yang sudah login
if (empty($_SESSION['staf'])) {
    header('Location: login.php');
    exit;
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$nama      = $_SESSION['staf']['nama'];
$jabatan   = $_SESSION['staf']['jabatan'];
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
  <title>Beranda Tata Persuratan — Universitas Majalengka</title>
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
];

$agenda = [
    ['no' => 'SM/2026/0418', 'jenis' => 'Masuk',  'perihal' => 'Undangan Rapat Koordinasi LLDIKTI Wilayah IV',      'pihak' => 'LLDIKTI Wilayah IV',        'tanggal' => '08 Des 2026', 'status' => 'Disposisi'],
    ['no' => 'SK/2026/0142', 'jenis' => 'Keluar', 'perihal' => 'Surat Tugas Pengabdian Masyarakat Fakultas Teknik', 'pihak' => 'Dekanat Fakultas Teknik',   'tanggal' => '08 Des 2026', 'status' => 'Terkirim'],
    ['no' => 'SM/2026/0417', 'jenis' => 'Masuk',  'perihal' => 'Permohonan Magang Mahasiswa Pemkab Majalengka',     'pihak' => 'Bappedalitbang Majalengka', 'tanggal' => '07 Des 2026', 'status' => 'Selesai'],
    ['no' => 'SK/2026/0141', 'jenis' => 'Keluar', 'perihal' => 'Edaran Jadwal Ujian Akhir Semester Ganjil',         'pihak' => 'Seluruh Program Studi',     'tanggal' => '07 Des 2026', 'status' => 'Terkirim'],
];

$kelasStatus = [
    'Disposisi' => 'bg-light-secondary-container text-light-on-secondary-container',
    'Terkirim'  => 'bg-light-surface-variant text-light-primary',
    'Selesai'   => 'bg-light-surface-container text-light-on-surface-variant',
];

// ---- Hitung koordinat grafik garis (SVG) ----
$n     = count($mingguan['label']);
$maks  = max(50, (int) (ceil(max(array_merge($mingguan['masuk'], $mingguan['keluar'])) / 10) * 10));
$x0    = 110;
$x1    = 635;
$xPos  = fn(int $i): float => $n > 1 ? $x0 + $i * ($x1 - $x0) / ($n - 1) : $x0;
$yPos  = fn(int $v): float => round(150 - $v / $maks * 130, 1);
$titik = function (array $nilai) use ($n, $xPos, $yPos): string {
    $p = [];
    for ($i = 0; $i < $n; $i++) {
        $p[] = $xPos($i) . ',' . $yPos($nilai[$i]);
    }
    return implode(' ', $p);
};

// Notifikasi sekali tampil setelah login (set $_SESSION['login_berhasil'] = true di proses login).
$tampilToast = !empty($_SESSION['login_berhasil']);
unset($_SESSION['login_berhasil']);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/sidebar.php';
?>

    <main class="lg:col-span-9 bg-light-surface p-page-margin flex flex-col gap-gutter-xl">
      <header class="flex flex-wrap items-center justify-between gap-gutter-md pb-gutter-md border-b border-light-outline-variant/40">
        <div class="flex flex-col gap-gutter-xs">
          <h1 class="font-headline text-headline-lg text-light-on-surface">Beranda Tata Persuratan</h1>
          <p class="font-body text-body-md text-light-on-surface-variant">Ringkasan agenda surat masuk, surat keluar, dan lembar disposisi Biro Administrasi Umum.</p>
        </div>

        <a href="profil-staf.php" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-lowest shadow-sm hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
          <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">account_circle</span>
          <div class="flex flex-col">
            <span class="font-label text-label-lg text-light-on-surface"><?= e($user['nama'] ?? 'Staf') ?></span>
            <span class="font-label text-label-md text-light-on-surface-variant"><?= e($user['jabatan'] ?? 'Staf Administrasi Umum') ?></span>
          </div>
        </a>
      </header>

      <!-- Kartu ringkasan -->
      <section aria-label="Ringkasan Statistik Persuratan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md items-stretch">
        <?php foreach ($statistik as $s):
            $kelasIkon = $s['warna'] === 'secondary'
                ? 'bg-light-secondary-container text-light-on-secondary-container'
                : 'bg-light-surface-variant text-light-primary'; ?>
          <article class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-label text-label-md text-light-on-surface-variant"><?= e($s['label']) ?></span>
              <span class="w-9 h-9 rounded-md <?= $kelasIkon ?> flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true"><?= e($s['ikon']) ?></span>
              </span>
            </div>
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-headline text-headline-lg text-light-on-surface tabular-nums"><?= e($s['nilai']) ?></span>
              <span class="font-label text-label-md <?= e($s['kelasCatatan']) ?>"><?= e($s['catatan']) ?></span>
            </div>
          </article>
        <?php endforeach; ?>
      </section>

      <!-- Grafik mingguan -->
      <section aria-label="Statistik Surat per Minggu" class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-title-lg text-light-on-surface">Statistik Surat per Minggu</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Rekapitulasi mingguan surat masuk dan surat keluar bulan <?= e($bulanIni) ?>.</p>
          </div>
          <div class="flex items-center gap-gutter-md">
            <div class="inline-flex items-center gap-gutter-xs">
              <span class="w-3 h-3 rounded-full bg-light-primary inline-block" aria-hidden="true"></span>
              <span class="font-label text-label-md text-light-on-surface-variant">Surat Masuk</span>
            </div>
            <div class="inline-flex items-center gap-gutter-xs">
              <span class="w-3 h-3 rounded-full bg-light-secondary inline-block" aria-hidden="true"></span>
              <span class="font-label text-label-md text-light-on-surface-variant">Surat Keluar</span>
            </div>
          </div>
        </div>

        <div class="w-full pt-gutter-sm border-t border-light-surface-container">
          <svg viewBox="0 0 760 200" class="w-full h-48 overflow-visible" role="img" aria-label="Grafik garis statistik surat masuk dan keluar per minggu">
            <line x1="40" y1="20"  x2="730" y2="20"  stroke="currentColor" stroke-width="1" stroke-dasharray="4 4" class="text-light-outline-variant/60"/>
            <line x1="40" y1="85"  x2="730" y2="85"  stroke="currentColor" stroke-width="1" stroke-dasharray="4 4" class="text-light-outline-variant/60"/>
            <line x1="40" y1="150" x2="730" y2="150" stroke="currentColor" stroke-width="1" class="text-light-outline-variant"/>

            <text x="28" y="24"  text-anchor="end" class="fill-current text-light-on-surface-variant font-mono text-mono-sm"><?= $maks ?></text>
            <text x="28" y="89"  text-anchor="end" class="fill-current text-light-on-surface-variant font-mono text-mono-sm"><?= $maks / 2 ?></text>
            <text x="28" y="154" text-anchor="end" class="fill-current text-light-on-surface-variant font-mono text-mono-sm">0</text>

            <!-- Surat masuk -->
            <polyline fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-light-primary" points="<?= $titik($mingguan['masuk']) ?>"/>
            <?php for ($i = 0; $i < $n; $i++): $v = $mingguan['masuk'][$i]; ?>
              <circle cx="<?= $xPos($i) ?>" cy="<?= $yPos($v) ?>" r="4.5" class="fill-current text-light-primary"/>
              <text x="<?= $xPos($i) ?>" y="<?= $yPos($v) - 12 ?>" text-anchor="middle" class="fill-current text-light-primary font-mono text-mono-sm"><?= $v ?></text>
            <?php endfor; ?>

            <!-- Surat keluar -->
            <polyline fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="text-light-secondary" points="<?= $titik($mingguan['keluar']) ?>"/>
            <?php for ($i = 0; $i < $n; $i++): $v = $mingguan['keluar'][$i]; ?>
              <circle cx="<?= $xPos($i) ?>" cy="<?= $yPos($v) ?>" r="4.5" class="fill-current text-light-secondary"/>
              <text x="<?= $xPos($i) ?>" y="<?= $yPos($v) + 20 ?>" text-anchor="middle" class="fill-current text-light-secondary font-mono text-mono-sm"><?= $v ?></text>
            <?php endfor; ?>

            <?php for ($i = 0; $i < $n; $i++): ?>
              <text x="<?= $xPos($i) ?>" y="176" text-anchor="middle" class="fill-current text-light-on-surface-variant font-label text-label-md"><?= e($mingguan['label'][$i]) ?></text>
            <?php endfor; ?>
          </svg>
        </div>
      </section>

      <!-- Agenda terbaru -->
      <section aria-label="Agenda Surat Terbaru" class="bg-light-surface-container-lowest rounded-xl p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md">
          <div class="flex flex-col gap-gutter-xs">
            <h2 class="font-headline text-title-lg text-light-on-surface">Agenda Persuratan Terbaru</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Daftar surat masuk dan surat keluar terbaru.</p>
          </div>
          <div class="flex items-center gap-gutter-sm shrink-0">
            <label class="relative flex items-center">
              <span aria-hidden="true" class="material-symbols-outlined absolute left-gutter-md text-light-on-surface-variant text-title-md pointer-events-none">search</span>
              <input id="agenda-search" type="search" aria-label="Cari nomor agenda atau perihal surat" placeholder="Cari no. agenda / perihal..."
                     class="w-56 pl-section pr-gutter-md py-gutter-sm rounded-md bg-light-surface-container-low border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:bg-light-surface-container-lowest focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change ease-state-change">
            </label>
            <a href="transaksi-surat.php" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-md bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change shrink-0">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
              <span>Catat Surat Baru</span>
            </a>
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-light-outline-variant/60 text-light-on-surface-variant">
                <th class="py-gutter-sm pr-gutter-sm font-label text-label-md">No. Agenda</th>
                <th class="py-gutter-sm px-gutter-sm font-label text-label-md">Jenis</th>
                <th class="py-gutter-sm px-gutter-sm font-label text-label-md">Perihal Surat</th>
                <th class="py-gutter-sm px-gutter-sm font-label text-label-md">Pengirim / Tujuan</th>
                <th class="py-gutter-sm px-gutter-sm font-label text-label-md">Tanggal</th>
                <th class="py-gutter-sm pl-gutter-sm font-label text-label-md">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-light-surface-container">
              <?php foreach ($agenda as $a): ?>
                <tr data-agenda-row>
                  <td class="py-gutter-md pr-gutter-sm font-mono text-mono-sm text-light-on-surface tabular-nums"><?= e($a['no']) ?></td>
                  <td class="py-gutter-md px-gutter-sm font-label text-label-md <?= $a['jenis'] === 'Masuk' ? 'text-light-primary' : 'text-light-on-surface-variant' ?>"><?= e($a['jenis']) ?></td>
                  <td class="py-gutter-md px-gutter-sm font-body text-body-md text-light-on-surface"><?= e($a['perihal']) ?></td>
                  <td class="py-gutter-md px-gutter-sm font-body text-body-md text-light-on-surface-variant"><?= e($a['pihak']) ?></td>
                  <td class="py-gutter-md px-gutter-sm font-mono text-mono-sm text-light-on-surface-variant tabular-nums"><?= e($a['tanggal']) ?></td>
                  <td class="py-gutter-md pl-gutter-sm">
                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-md <?= $kelasStatus[$a['status']] ?? $kelasStatus['Selesai'] ?>"><?= e($a['status']) ?></span>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="agenda-empty-row" class="hidden">
                <td colspan="6" class="py-gutter-lg text-center font-body text-body-md text-light-on-surface-variant">Tidak ada surat yang cocok dengan nomor agenda atau perihal tersebut.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

<?php if ($tampilToast): ?>
  <div id="login-success-toast" role="status" aria-live="polite" class="fixed bottom-gutter-lg right-gutter-lg z-50 max-w-sm w-full bg-light-inverse-surface text-light-inverse-on-surface rounded-lg p-gutter-md shadow-xl flex items-start gap-gutter-md">
    <span class="material-symbols-outlined text-title-lg text-dark-primary shrink-0" aria-hidden="true">check_circle</span>
    <div class="flex flex-col gap-gutter-xs flex-1">
      <span class="font-label text-label-lg">Login Berhasil</span>
      <p class="font-body text-body-md text-light-inverse-on-surface/90">Selamat datang, <?= e($user['nama'] ?? 'Staf') ?>. Sesi Portal Tata Persuratan aktif.</p>
    </div>
    <button id="close-toast" type="button" aria-label="Tutup notifikasi" class="inline-flex items-center justify-center p-gutter-xs rounded-sm text-light-inverse-on-surface/80 hover:text-light-inverse-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-dark-primary">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
    </button>
  </div>
<?php endif; ?>

  <script>
    (function () {
      var closeBtn = document.getElementById('close-toast');
      var toast = document.getElementById('login-success-toast');
      if (toast && closeBtn) {
        closeBtn.addEventListener('click', function () { toast.classList.add('hidden'); });
      }

      var input = document.getElementById('agenda-search');
      var rows = document.querySelectorAll('[data-agenda-row]');
      var emptyRow = document.getElementById('agenda-empty-row');
      if (!input || !rows.length) return;

      input.addEventListener('input', function () {
        var q = input.value.trim().toLowerCase();
        var tampil = 0;
        rows.forEach(function (row) {
          var td = row.querySelectorAll('td');
          var cocok = !q ||
            td[0].textContent.toLowerCase().indexOf(q) !== -1 ||
            td[2].textContent.toLowerCase().indexOf(q) !== -1;
          row.classList.toggle('hidden', !cocok);
          if (cocok) tampil++;
        });
        emptyRow.classList.toggle('hidden', tampil !== 0);
      });
    })();
  </script>

<?php include __DIR__ . '/includes/footer.php'; ?>