<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/surat_helper.php';

$menuAktif = 'transaksi';
$pdo       = getDbConnection();
$csrfToken = suratCsrfToken();

// Proses hapus surat (POST dengan validasi CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_surat_error'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } else {
        $jenis = (($_POST['jenis'] ?? '') === 'keluar') ? 'keluar' : 'masuk';
        $idRaw = (string) ($_POST['id'] ?? '');
        $id    = ctype_digit($idRaw) ? (int) $idRaw : 0;
        $userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        if ($id > 0) {
            if ($jenis === 'masuk') {
                $stmtGet = $pdo->prepare('SELECT no_surat, file_lampiran AS file_berkas FROM tbl_surat_masuk WHERE id_surat_masuk = ? LIMIT 1');
                $stmtGet->execute([$id]);
                $row = $stmtGet->fetch();

                if ($row) {
                    $pdo->prepare('DELETE FROM tbl_surat_masuk WHERE id_surat_masuk = ?')->execute([$id]);
                    if (!empty($row['file_berkas'])) {
                        $path = __DIR__ . '/uploads/surat_masuk/' . basename((string) $row['file_berkas']);
                        if (is_file($path)) {
                            unlink($path);
                        }
                    }
                    suratCatatLog($pdo, 'surat_masuk', $id, 'delete', null, 'Menghapus surat masuk ' . $row['no_surat'], $userId);
                    $_SESSION['flash_surat'] = 'Surat masuk berhasil dihapus.';
                }
            } else {
                $stmtGet = $pdo->prepare('SELECT no_surat, file_arsip AS file_berkas FROM tbl_surat_keluar WHERE id_surat_keluar = ? LIMIT 1');
                $stmtGet->execute([$id]);
                $row = $stmtGet->fetch();

                if ($row) {
                    $pdo->prepare('DELETE FROM tbl_surat_keluar WHERE id_surat_keluar = ?')->execute([$id]);
                    if (!empty($row['file_berkas'])) {
                        $path = __DIR__ . '/uploads/surat_keluar/' . basename((string) $row['file_berkas']);
                        if (is_file($path)) {
                            unlink($path);
                        }
                    }
                    suratCatatLog($pdo, 'surat_keluar', $id, 'delete', null, 'Menghapus surat keluar ' . $row['no_surat'], $userId);
                    $_SESSION['flash_surat'] = 'Surat keluar berhasil dihapus.';
                }
            }
        }
    }

    header('Location: transaksi-surat.php');
    exit;
}

// Ambil pesan flash
$flashSukses = $_SESSION['flash_surat'] ?? null;
$flashError  = $_SESSION['flash_surat_error'] ?? null;
unset($_SESSION['flash_surat'], $_SESSION['flash_surat_error']);

// Ambil data surat masuk & surat keluar dari database
$suratMasuk = $pdo->query(
    'SELECT id_surat_masuk AS id, no_agenda, no_surat, asal_surat, perihal, tgl_surat,
            file_lampiran AS file_berkas, status_surat AS status
     FROM tbl_surat_masuk
     ORDER BY no_agenda DESC, id_surat_masuk DESC'
)->fetchAll();

$suratKeluar = $pdo->query(
    'SELECT id_surat_keluar AS id, no_agenda, no_surat, tujuan, perihal, tgl_surat,
            file_arsip AS file_berkas, status_keluar AS status
     FROM tbl_surat_keluar
     ORDER BY no_agenda DESC, id_surat_keluar DESC'
)->fetchAll();

$totalMasuk     = count($suratMasuk);
$totalKeluar    = count($suratKeluar);
$perluDisposisi = (int) $pdo->query(
    "SELECT COUNT(*) FROM tbl_surat_masuk WHERE status_surat IN ('diterima', 'didisposisikan')"
)->fetchColumn();

/**
 * Helper label & class badge status surat.
 */
function suratBadgeMeta(string $status): array
{
    return match ($status) {
        'diterima'             => ['Diterima', 'badge badge--diterima'],
        'didisposisikan'       => ['Disposisi', 'badge badge--disposisi'],
        'diproses'             => ['Diproses', 'badge badge--disposisi'],
        'selesai'              => ['Selesai', 'badge badge--selesai'],
        'konsep'               => ['Konsep', 'badge badge--diterima'],
        'menunggu_persetujuan' => ['Menunggu', 'badge badge--disposisi'],
        'disetujui'            => ['Disetujui', 'badge badge--selesai'],
        'terkirim'             => ['Terkirim', 'badge badge--selesai'],
        'diarsipkan'           => ['Diarsipkan', 'badge badge--selesai'],
        default                => [ucfirst($status), 'badge badge--diterima'],
    };
}

/**
 * Format tanggal YYYY-MM-DD menjadi DD MMM YYYY singkat.
 */
function suratFormatTanggal(string $tgl): string
{
    $ts = strtotime($tgl);
    if ($ts === false) {
        return $tgl;
    }

    return date('d M Y', $ts);
}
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

      <?php if ($flashSukses !== null): ?>
        <div role="status" style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#dcfce7;color:#166534;font-size:14px;">
          <?= e($flashSukses) ?>
        </div>
      <?php endif; ?>
      <?php if ($flashError !== null): ?>
        <div role="alert" style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#fee2e2;color:#991b1b;font-size:14px;">
          <?= e($flashError) ?>
        </div>
      <?php endif; ?>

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
            <span class="stat__value"><?= $totalMasuk ?></span>
            <span class="stat__note text-primary">Tercatat di sistem</span>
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
            <span class="stat__value"><?= $totalKeluar ?></span>
            <span class="user-chip__role">Tercatat di sistem</span>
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
            <span class="stat__value"><?= $perluDisposisi ?></span>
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
              <span id="badge-masuk" class="tab__badge-active"><?= $totalMasuk ?></span>
            </button>
            <button id="tab-keluar"
                    type="button"
                    role="tab"
                    aria-selected="false"
                    aria-controls="panel-keluar"
                    class="tab">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">outbox</span>
              <span>Surat Keluar</span>
              <span id="badge-keluar" class="tab__badge"><?= $totalKeluar ?></span>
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

            <a id="btn-catat-transaksi" href="tambah-surat.php?jenis=masuk" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
              <span id="btn-catat-label">Catat Surat Masuk</span>
            </a>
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
              <?php foreach ($suratMasuk as $row): [$badgeLabel, $badgeClass] = suratBadgeMeta((string) $row['status']); ?>
                <tr data-row-masuk>
                  <td class="data-table__no"><span>SM/<?= (int) $row['no_agenda'] ?></span></td>
                  <td class="data-table__td">
                    <div class="stack-xs">
                      <span class="text-mono"><?= e((string) $row['no_surat']) ?></span>
                      <span class="user-chip__role"><?= e(suratFormatTanggal((string) $row['tgl_surat'])) ?></span>
                    </div>
                  </td>
                  <td class="data-table__td-muted"><span><?= e((string) $row['asal_surat']) ?></span></td>
                  <td class="data-table__td-text"><span><?= e((string) ($row['perihal'] ?? '-')) ?></span></td>
                  <td class="data-table__td">
                    <span class="<?= e($badgeClass) ?>"><?= e($badgeLabel) ?></span>
                  </td>
                  <td class="data-table__td-end">
                    <div class="row-actions">
                      <?php if (!empty($row['file_berkas'])): ?>
                        <a href="lihat-berkas.php?jenis=masuk&amp;file=<?= urlencode((string) $row['file_berkas']) ?>"
                           target="_blank"
                           rel="noopener"
                           aria-label="Lihat berkas surat <?= e((string) $row['no_surat']) ?>"
                           class="action-edit">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">visibility</span>
                          <span>Lihat</span>
                        </a>
                        <a href="lihat-berkas.php?jenis=masuk&amp;file=<?= urlencode((string) $row['file_berkas']) ?>&amp;download=1"
                           aria-label="Unduh berkas surat <?= e((string) $row['no_surat']) ?>"
                           class="action-edit">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">download</span>
                          <span>Unduh</span>
                        </a>
                      <?php endif; ?>
                      <a href="edit-surat.php?jenis=masuk&amp;id=<?= (int) $row['id'] ?>"
                         aria-label="Edit surat <?= e((string) $row['no_surat']) ?>"
                         class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                        <span>Edit</span>
                      </a>
                      <form method="POST" action="transaksi-surat.php" onsubmit="return confirm('Yakin ingin menghapus surat masuk ini?');" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="jenis" value="masuk">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <button type="submit"
                                aria-label="Hapus surat <?= e((string) $row['no_surat']) ?>"
                                class="action-delete">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="empty-masuk" class="<?= $totalMasuk === 0 ? '' : 'hidden' ?>">
                <td colspan="6" class="data-table__empty">
                  <span>Belum ada data surat masuk yang sesuai.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Panel 2: Tabel Surat Keluar -->
        <div id="panel-keluar" role="tabpanel" aria-labelledby="tab-keluar" class="table-wrap hidden">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>No. Agenda</span></th>
                <th class="data-table__th"><span>No. &amp; Tgl. Surat</span></th>
                <th class="data-table__th"><span>Tujuan</span></th>
                <th class="data-table__th"><span>Perihal Surat</span></th>
                <th class="data-table__th"><span>Status</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php foreach ($suratKeluar as $row): [$badgeLabel, $badgeClass] = suratBadgeMeta((string) $row['status']); ?>
                <tr data-row-keluar>
                  <td class="data-table__no"><span>SK/<?= (int) $row['no_agenda'] ?></span></td>
                  <td class="data-table__td">
                    <div class="stack-xs">
                      <span class="text-mono"><?= e((string) $row['no_surat']) ?></span>
                      <span class="user-chip__role"><?= e(suratFormatTanggal((string) $row['tgl_surat'])) ?></span>
                    </div>
                  </td>
                  <td class="data-table__td-muted"><span><?= e((string) $row['tujuan']) ?></span></td>
                  <td class="data-table__td-text"><span><?= e((string) ($row['perihal'] ?? '-')) ?></span></td>
                  <td class="data-table__td">
                    <span class="<?= e($badgeClass) ?>"><?= e($badgeLabel) ?></span>
                  </td>
                  <td class="data-table__td-end">
                    <div class="row-actions">
                      <?php if (!empty($row['file_berkas'])): ?>
                        <a href="lihat-berkas.php?jenis=keluar&amp;file=<?= urlencode((string) $row['file_berkas']) ?>"
                           target="_blank"
                           rel="noopener"
                           aria-label="Lihat berkas surat <?= e((string) $row['no_surat']) ?>"
                           class="action-edit">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">visibility</span>
                          <span>Lihat</span>
                        </a>
                        <a href="lihat-berkas.php?jenis=keluar&amp;file=<?= urlencode((string) $row['file_berkas']) ?>&amp;download=1"
                           aria-label="Unduh berkas surat <?= e((string) $row['no_surat']) ?>"
                           class="action-edit">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">download</span>
                          <span>Unduh</span>
                        </a>
                      <?php endif; ?>
                      <a href="cetak-surat-keluar.php?id=<?= (int) $row['id'] ?>"
                         target="_blank"
                         rel="noopener"
                         aria-label="Cetak surat keluar <?= e((string) $row['no_surat']) ?>"
                         class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">print</span>
                        <span>Print</span>
                      </a>
                      <a href="edit-surat.php?jenis=keluar&amp;id=<?= (int) $row['id'] ?>"
                         aria-label="Edit surat <?= e((string) $row['no_surat']) ?>"
                         class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                        <span>Edit</span>
                      </a>
                      <form method="POST" action="transaksi-surat.php" onsubmit="return confirm('Yakin ingin menghapus surat keluar ini?');" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="jenis" value="keluar">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <button type="submit"
                                aria-label="Hapus surat <?= e((string) $row['no_surat']) ?>"
                                class="action-delete">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="empty-keluar" class="<?= $totalKeluar === 0 ? '' : 'hidden' ?>">
                <td colspan="6" class="data-table__empty">
                  <span>Belum ada data surat keluar yang sesuai.</span>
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
