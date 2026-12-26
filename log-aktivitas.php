<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/format.php';

$menuAktif = 'log';
$pdo       = getDbConnection();

$allowedEntitas = [
    'semua'          => 'Semua Entitas',
    'surat_masuk'    => 'Surat Masuk',
    'surat_keluar'   => 'Surat Keluar',
    'disposisi'      => 'Disposisi',
    'sk'             => 'Surat Keputusan (SK)',
    'klasifikasi'    => 'Klasifikasi',
    'backup_restore' => 'Backup / Restore / User',
];

$entitas = (string) ($_GET['entitas'] ?? 'semua');
if (!array_key_exists($entitas, $allowedEntitas)) {
    $entitas = 'semua';
}
$q = trim((string) ($_GET['q'] ?? ''));

$where  = [];
$params = [];

if ($entitas !== 'semua') {
    $where[]  = 'l.entitas = ?';
    $params[] = $entitas;
}
if ($q !== '') {
    $where[]  = '(l.deskripsi LIKE ? OR l.aksi LIKE ? OR u.nama LIKE ? OR u.username LIKE ?)';
    $like     = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$sql = 'SELECT l.id_log, l.entitas, l.id_entitas, l.aksi, l.status_baru,
               l.deskripsi, l.created_at, u.nama AS nama_user, u.username
        FROM tbl_log_persuratan l
        LEFT JOIN tbl_user u ON u.id_user = l.id_user';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY l.created_at DESC, l.id_log DESC LIMIT 100';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

function logFormatWaktu(?string $dt): string
{
    if (!$dt) {
        return '-';
    }
    $ts = strtotime($dt);
    return $ts === false ? $dt : date('d M Y H:i', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Aktivitas — Universitas Majalengka</title>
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
      <!-- Header Halaman -->
      <header class="page-header">
        <div class="stack-xs">
          <h1 class="page-title">Log Aktivitas</h1>
          <p class="page-desc">
            Riwayat pencatatan, perubahan status, penghapusan data, serta aktivitas backup/restore sistem.
          </p>
        </div>

        <div class="page-header__actions">
          <a href="profil_staff.php" class="user-chip">
            <span class="material-symbols-outlined user-chip__icon" aria-hidden="true">account_circle</span>
            <div class="brand-text">
              <span class="user-chip__name"><?= e($nama) ?></span>
              <span class="user-chip__role"><?= e($jabatan) ?></span>
            </div>
          </a>
        </div>
      </header>

      <!-- Filter Log Aktivitas -->
      <section aria-label="Filter Log Aktivitas" class="filter-panel">
        <form method="GET" action="log-aktivitas.php" class="filter-form">
          <div class="filter-form__main">
            <label for="log-entitas" class="field-label">Entitas</label>
            <select id="log-entitas" name="entitas" class="field-select">
              <?php foreach ($allowedEntitas as $val => $label): ?>
                <option value="<?= e($val) ?>"<?= $entitas === $val ? ' selected' : '' ?>><?= e($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="filter-form__main">
            <label for="log-q" class="field-label">Kata Kunci</label>
            <input id="log-q"
                   name="q"
                   type="search"
                   value="<?= e($q) ?>"
                   placeholder="Cari deskripsi, aksi, atau pengguna..."
                   class="field-input">
          </div>

          <div class="filter-form__cell">
            <button type="submit" class="btn-filter">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">search</span>
              <span>Filter</span>
            </button>
          </div>
        </form>
      </section>

      <!-- Tabel Log Aktivitas -->
      <section aria-label="Daftar Log Aktivitas" class="card">
        <div class="section-bar">
          <h2 class="section-title">Riwayat Aktivitas Terbaru</h2>
          <span class="table-footer__info"><?= count($logs) ?> aktivitas (maks. 100 terbaru)</span>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>Waktu</span></th>
                <th class="data-table__th"><span>Pengguna</span></th>
                <th class="data-table__th"><span>Entitas</span></th>
                <th class="data-table__th"><span>Aksi</span></th>
                <th class="data-table__th"><span>Status Baru</span></th>
                <th class="data-table__th-end"><span>Deskripsi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php if (count($logs) > 0): ?>
                <?php foreach ($logs as $row): ?>
                  <tr>
                    <td class="data-table__td-mono-muted"><span><?= e(logFormatWaktu($row['created_at'])) ?></span></td>
                    <td class="data-table__td-strong">
                      <span><?= e((string) ($row['nama_user'] ?? 'Sistem')) ?></span>
                    </td>
                    <td class="data-table__td-muted">
                      <span><?= e($allowedEntitas[$row['entitas']] ?? (string) $row['entitas']) ?></span>
                    </td>
                    <td class="data-table__td">
                      <span class="role-badge"><span><?= e((string) $row['aksi']) ?></span></span>
                    </td>
                    <td class="data-table__td-muted">
                      <span><?= e((string) ($row['status_baru'] ?: '-')) ?></span>
                    </td>
                    <td class="data-table__td-end">
                      <span><?= e((string) ($row['deskripsi'] ?: '-')) ?></span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="data-table__empty">
                    <span>Belum ada riwayat aktivitas yang sesuai.</span>
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>
</body>
</html>
