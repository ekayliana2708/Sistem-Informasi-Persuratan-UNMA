<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/format.php';

$menuAktif = 'beranda';
$pdo       = getDbConnection();
$namaDepan = trim(explode(',', $nama)[0]); // tanpa gelar

// Pop-up "Login Berhasil" hanya muncul sekali setelah login
$tampilToast = !empty($_SESSION['flash_login']);
unset($_SESSION['flash_login']);

// --- 1. Ringkasan Statistik Kartu ---
$totalSuratMasuk = (int) $pdo->query('SELECT COUNT(*) FROM tbl_surat_masuk')->fetchColumn();
$masukHariIni    = (int) $pdo->query(
    'SELECT COUNT(*) FROM tbl_surat_masuk WHERE tgl_diterima = CURDATE()'
)->fetchColumn();

$totalSuratKeluar = (int) $pdo->query('SELECT COUNT(*) FROM tbl_surat_keluar')->fetchColumn();
$keluarBulanIni   = (int) $pdo->query(
    'SELECT COUNT(*) FROM tbl_surat_keluar
     WHERE MONTH(tgl_catat) = MONTH(CURDATE()) AND YEAR(tgl_catat) = YEAR(CURDATE())'
)->fetchColumn();

$disposisiMenunggu = (int) $pdo->query(
    "SELECT COUNT(*) FROM tbl_disposisi WHERE status_tindak_lanjut <> 'selesai'"
)->fetchColumn();

$totalSk        = (int) $pdo->query('SELECT COUNT(*) FROM tbl_sk')->fetchColumn();
$arsipTerindeks = $totalSuratMasuk + $totalSuratKeluar + $totalSk;

// --- 2. Statistik Mingguan Bulan Berjalan (Minggu 1-4) ---
$namaBulanId = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$bulanSekarang = (int) date('n');
$tahunSekarang = (int) date('Y');
$labelPeriode  = ($namaBulanId[$bulanSekarang] ?? date('F')) . ' ' . $tahunSekarang;

$weeklyIn  = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
$weeklyOut = [1 => 0, 2 => 0, 3 => 0, 4 => 0];

$stmtWeekIn = $pdo->prepare(
    'SELECT LEAST(4, FLOOR((DAY(tgl_diterima) - 1) / 7) + 1) AS minggu, COUNT(*) AS jml
     FROM tbl_surat_masuk
     WHERE MONTH(tgl_diterima) = ? AND YEAR(tgl_diterima) = ?
     GROUP BY minggu'
);
$stmtWeekIn->execute([$bulanSekarang, $tahunSekarang]);
foreach ($stmtWeekIn->fetchAll() as $w) {
    $weeklyIn[(int) $w['minggu']] = (int) $w['jml'];
}

$stmtWeekOut = $pdo->prepare(
    'SELECT LEAST(4, FLOOR((DAY(tgl_catat) - 1) / 7) + 1) AS minggu, COUNT(*) AS jml
     FROM tbl_surat_keluar
     WHERE MONTH(tgl_catat) = ? AND YEAR(tgl_catat) = ?
     GROUP BY minggu'
);
$stmtWeekOut->execute([$bulanSekarang, $tahunSekarang]);
foreach ($stmtWeekOut->fetchAll() as $w) {
    $weeklyOut[(int) $w['minggu']] = (int) $w['jml'];
}

$rawMax   = max(max($weeklyIn), max($weeklyOut), 1);
$chartMax = (int) (ceil($rawMax / 10) * 10);
$chartMid = (int) ($chartMax / 2);
$xPoints  = [1 => 110, 2 => 285, 3 => 460, 4 => 635];

$toChartY = static function (int $val) use ($chartMax): int {
    return (int) round(150 - (($val / $chartMax) * 130));
};

$pointsIn  = [];
$pointsOut = [];
foreach ([1, 2, 3, 4] as $m) {
    $pointsIn[]  = $xPoints[$m] . ',' . $toChartY($weeklyIn[$m]);
    $pointsOut[] = $xPoints[$m] . ',' . $toChartY($weeklyOut[$m]);
}

// --- 3. Agenda Persuratan Terbaru (Gabungan Surat Masuk & Keluar) ---
$agendaTerbaru = $pdo->query(
    "(SELECT 'masuk' AS jenis, no_agenda, perihal, asal_surat AS pihak,
             tgl_diterima AS tanggal, status_surat AS status, created_at
      FROM tbl_surat_masuk)
     UNION ALL
     (SELECT 'keluar' AS jenis, no_agenda, perihal, tujuan AS pihak,
             tgl_catat AS tanggal, status_keluar AS status, created_at
      FROM tbl_surat_keluar)
     ORDER BY tanggal DESC, created_at DESC
     LIMIT 8"
)->fetchAll();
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
  <link rel="stylesheet" href="assets/css/modul-surat.css">
</head>
<body>
  <div class="app">

    <!-- Sidebar Navigasi Utama -->
    <?php require __DIR__ . '/includes/sidebar.php'; ?>
    <!-- Area Konten Utama -->
    <main class="main">
      <header class="page-header">
        <div class="page-header__text">
          <h1 class="page-title">Beranda Tata Persuratan</h1>
          <p class="page-desc">
            Ringkasan agenda surat masuk, surat keluar, dan lembar disposisi Biro Administrasi Umum.
          </p>
        </div>

        <a href="profil_staff.php" class="user-chip">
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
            <span class="stat__value"><?= number_format($totalSuratMasuk, 0, ',', '.') ?></span>
            <span class="stat__note text-primary">+<?= $masukHariIni ?> hari ini</span>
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
            <span class="stat__value"><?= number_format($totalSuratKeluar, 0, ',', '.') ?></span>
            <span class="stat__note text-muted"><?= $keluarBulanIni ?> bulan ini</span>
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
            <span class="stat__value"><?= number_format($disposisiMenunggu, 0, ',', '.') ?></span>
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
            <span class="stat__value"><?= number_format($arsipTerindeks, 0, ',', '.') ?></span>
            <span class="stat__note text-muted">Tahun <?= $tahunSekarang ?></span>
          </div>
        </article>
      </section>

      <!-- Diagram Statistik Garis per Minggu -->
      <section aria-label="Statistik Surat per Minggu" class="card">
        <div class="section-head">
          <div class="section-head__text">
            <h2 class="section-title">Statistik Surat per Minggu</h2>
            <p class="section-desc">
              Rekapitulasi mingguan surat masuk dan surat keluar bulan <?= e($labelPeriode) ?>.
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

            <text x="28" y="24" text-anchor="end" class="chart-axis"><?= $chartMax ?></text>
            <text x="28" y="89" text-anchor="end" class="chart-axis"><?= $chartMid ?></text>
            <text x="28" y="154" text-anchor="end" class="chart-axis">0</text>

            <!-- Surat Masuk -->
            <polyline class="chart-line chart-line--in" points="<?= e(implode(' ', $pointsIn)) ?>"/>
            <?php foreach ([1, 2, 3, 4] as $m): $y = $toChartY($weeklyIn[$m]); ?>
              <circle cx="<?= $xPoints[$m] ?>" cy="<?= $y ?>" r="4.5" class="chart-dot--in"/>
              <text x="<?= $xPoints[$m] ?>" y="<?= max(14, $y - 12) ?>" text-anchor="middle" class="chart-val chart-val--in"><?= $weeklyIn[$m] ?></text>
            <?php endforeach; ?>

            <!-- Surat Keluar -->
            <polyline class="chart-line chart-line--out" points="<?= e(implode(' ', $pointsOut)) ?>"/>
            <?php foreach ([1, 2, 3, 4] as $m): $y = $toChartY($weeklyOut[$m]); ?>
              <circle cx="<?= $xPoints[$m] ?>" cy="<?= $y ?>" r="4.5" class="chart-dot--out"/>
              <text x="<?= $xPoints[$m] ?>" y="<?= min(166, $y + 20) ?>" text-anchor="middle" class="chart-val chart-val--out"><?= $weeklyOut[$m] ?></text>
            <?php endforeach; ?>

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
            <a href="tambah-surat.php" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
              <span>Catat Surat Baru</span>
            </a>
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
              <?php foreach ($agendaTerbaru as $row): ?>
                <?php
                  $isMasuk = $row['jenis'] === 'masuk';
                  $prefix  = $isMasuk ? 'SM/' : 'SK/';
                  [$badgeLabel, $badgeClass] = statusBadgeMeta((string) $row['status']);
                ?>
                <tr data-agenda-row>
                  <td class="td-no"><?= e($prefix . $row['no_agenda']) ?></td>
                  <td class="td-jenis <?= $isMasuk ? 'td-jenis--masuk' : 'td-jenis--keluar' ?>"><?= $isMasuk ? 'Masuk' : 'Keluar' ?></td>
                  <td class="td-perihal"><?= e((string) ($row['perihal'] ?? '-')) ?></td>
                  <td class="td-pihak"><?= e((string) $row['pihak']) ?></td>
                  <td class="td-tgl"><?= e(formatTanggal((string) $row['tanggal'])) ?></td>
                  <td><span class="<?= e($badgeClass) ?>"><?= e($badgeLabel) ?></span></td>
                </tr>
              <?php endforeach; ?>
              <tr id="agenda-empty-row" class="<?= count($agendaTerbaru) === 0 ? '' : 'hidden' ?>">
                <td colspan="6" class="td-empty">
                  <?= count($agendaTerbaru) === 0
                      ? 'Belum ada data surat yang tercatat.'
                      : 'Tidak ada surat yang cocok dengan nomor agenda atau perihal tersebut.' ?>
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
