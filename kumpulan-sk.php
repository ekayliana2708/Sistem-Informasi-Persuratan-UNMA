<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/surat_helper.php';

$menuAktif   = 'sk';
$pdo         = getDbConnection();
$csrfToken   = suratCsrfToken();
$allowedSumber = ['Rektorat', 'Fakultas', 'Yayasan'];
$userId      = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

// Proses POST: tambah, edit, hapus SK
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');

    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_sk_error'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } elseif ($aksi === 'hapus') {
        $idRaw = (string) ($_POST['id_sk'] ?? '');
        $idSk  = ctype_digit($idRaw) ? (int) $idRaw : 0;

        if ($idSk > 0) {
            $stmtGet = $pdo->prepare('SELECT no_sk, file_sk FROM tbl_sk WHERE id_sk = ? LIMIT 1');
            $stmtGet->execute([$idSk]);
            $row = $stmtGet->fetch();

            if ($row) {
                $pdo->prepare('DELETE FROM tbl_sk WHERE id_sk = ?')->execute([$idSk]);
                if (!empty($row['file_sk'])) {
                    $path = __DIR__ . '/uploads/sk/' . basename((string) $row['file_sk']);
                    if (is_file($path)) {
                        unlink($path);
                    }
                }
                suratCatatLog($pdo, 'sk', $idSk, 'delete', null, 'Menghapus SK ' . $row['no_sk'], $userId);
                $_SESSION['flash_sk'] = 'Surat Keputusan berhasil dihapus.';
            }
        }
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $idRaw    = (string) ($_POST['id_sk'] ?? '');
        $idSk     = ctype_digit($idRaw) ? (int) $idRaw : 0;
        $noSk     = trim((string) ($_POST['no_sk'] ?? ''));
        $tglSk    = trim((string) ($_POST['tgl_sk'] ?? ''));
        $sumberSk = (string) ($_POST['sumber_sk'] ?? '');
        $perihal  = trim((string) ($_POST['perihal'] ?? ''));

        if ($noSk === '' || $tglSk === '' || $perihal === '' || !in_array($sumberSk, $allowedSumber, true)) {
            $_SESSION['flash_sk_error'] = 'Nomor SK, Tanggal, Sumber SK, dan Perihal wajib diisi dengan benar.';
        } else {
            $upload = suratUploadLampiran('file_sk', 'sk');
            if ($upload['error'] !== null) {
                $_SESSION['flash_sk_error'] = $upload['error'];
            } else {
                if ($aksi === 'tambah') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO tbl_sk (no_sk, tgl_sk, perihal, sumber_sk, file_sk, id_user)
                         VALUES (?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([$noSk, $tglSk, $perihal, $sumberSk, $upload['file'], $userId]);
                    $idBaru = (int) $pdo->lastInsertId();
                    suratCatatLog($pdo, 'sk', $idBaru, 'create', $sumberSk, 'Menambahkan SK ' . $noSk, $userId);
                    $_SESSION['flash_sk'] = 'Surat Keputusan baru berhasil disimpan.';
                } else {
                    $stmtOld = $pdo->prepare('SELECT file_sk FROM tbl_sk WHERE id_sk = ? LIMIT 1');
                    $stmtOld->execute([$idSk]);
                    $old = $stmtOld->fetch();

                    if ($old) {
                        $fileDb = $upload['file'] ?? ($old['file_sk'] ?: null);
                        $stmt = $pdo->prepare(
                            'UPDATE tbl_sk
                             SET no_sk = ?, tgl_sk = ?, perihal = ?, sumber_sk = ?, file_sk = ?
                             WHERE id_sk = ?'
                        );
                        $stmt->execute([$noSk, $tglSk, $perihal, $sumberSk, $fileDb, $idSk]);

                        if ($upload['file'] !== null && !empty($old['file_sk'])) {
                            $oldPath = __DIR__ . '/uploads/sk/' . basename((string) $old['file_sk']);
                            if (is_file($oldPath)) {
                                unlink($oldPath);
                            }
                        }

                        suratCatatLog($pdo, 'sk', $idSk, 'update', $sumberSk, 'Memperbarui SK ' . $noSk, $userId);
                        $_SESSION['flash_sk'] = 'Perubahan Surat Keputusan berhasil disimpan.';
                    }
                }
            }
        }
    }

    header('Location: kumpulan-sk.php');
    exit;
}

// Flash messages
$flashSukses = $_SESSION['flash_sk'] ?? null;
$flashError  = $_SESSION['flash_sk_error'] ?? null;
unset($_SESSION['flash_sk'], $_SESSION['flash_sk_error']);

// Mode edit jika ada parameter ?edit=ID
$editSk = null;
if (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {
    $stmtEdit = $pdo->prepare('SELECT * FROM tbl_sk WHERE id_sk = ? LIMIT 1');
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editSk = $stmtEdit->fetch() ?: null;
}

// Ambil semua data SK dari database
$daftarSk = $pdo->query(
    'SELECT id_sk, no_sk, tgl_sk, perihal, sumber_sk, file_sk
     FROM tbl_sk
     ORDER BY tgl_sk DESC, id_sk DESC'
)->fetchAll();
$totalSk = count($daftarSk);

function skFormatTanggal(string $tgl): string
{
    $ts = strtotime($tgl);
    return $ts === false ? $tgl : date('d M Y', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kumpulan SK — Universitas Majalengka</title>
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
            Kumpulan Surat Keputusan
          </h1>
          <p class="page-desc">
            Arsip dan pengelolaan Surat Keputusan (SK) Rektorat serta unit kerja Universitas Majalengka.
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

      <!-- Form Tambah / Edit SK -->
      <section id="sk-form-panel" aria-label="Formulir Surat Keputusan" class="form-panel<?= $editSk ? '' : ' hidden' ?>" style="margin-bottom:20px;">
        <form action="kumpulan-sk.php" method="POST" enctype="multipart/form-data" class="form-lg">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="aksi" value="<?= $editSk ? 'edit' : 'tambah' ?>">
          <?php if ($editSk): ?>
            <input type="hidden" name="id_sk" value="<?= (int) $editSk['id_sk'] ?>">
          <?php endif; ?>

          <h2 class="section-title"><?= $editSk ? 'Edit Surat Keputusan' : 'Tambah SK Baru' ?></h2>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="sk-no" class="field-label">Nomor SK</label>
              <input id="sk-no"
                     name="no_sk"
                     type="text"
                     value="<?= e((string) ($editSk['no_sk'] ?? '')) ?>"
                     placeholder="Contoh: 082/SK-REK/UNMA/XII/2026"
                     required
                     class="field-input-mono">
            </div>

            <div class="stack-xs">
              <label for="sk-tgl" class="field-label">Tanggal SK</label>
              <input id="sk-tgl"
                     name="tgl_sk"
                     type="date"
                     value="<?= e((string) ($editSk['tgl_sk'] ?? '')) ?>"
                     required
                     class="field-date">
            </div>

            <div class="stack-xs">
              <label for="sk-sumber" class="field-label">Sumber / Kategori SK</label>
              <select id="sk-sumber" name="sumber_sk" required class="field-select">
                <?php foreach ($allowedSumber as $s): ?>
                  <option value="<?= e($s) ?>"<?= (($editSk['sumber_sk'] ?? '') === $s) ? ' selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="sk-file" class="field-label">Berkas SK (PDF / JPG / PNG)</label>
              <input id="sk-file"
                     name="file_sk"
                     type="file"
                     accept=".pdf,.jpg,.jpeg,.png"
                     class="field-file">
              <?php if ($editSk && !empty($editSk['file_sk'])): ?>
                <span class="file-note">
                  Berkas saat ini: <?= e((string) $editSk['file_sk']) ?> —
                  <a href="lihat-berkas.php?jenis=sk&amp;file=<?= urlencode((string) $editSk['file_sk']) ?>" target="_blank" rel="noopener">Lihat</a>
                  |
                  <a href="lihat-berkas.php?jenis=sk&amp;file=<?= urlencode((string) $editSk['file_sk']) ?>&amp;download=1">Unduh</a>
                </span>
              <?php endif; ?>
            </div>
          </div>

          <div class="stack-xs">
            <label for="sk-perihal" class="field-label">Tentang / Perihal SK</label>
            <textarea id="sk-perihal"
                      name="perihal"
                      rows="2"
                      placeholder="Tuliskan perihal Surat Keputusan..."
                      required
                      class="field-textarea"><?= e((string) ($editSk['perihal'] ?? '')) ?></textarea>
          </div>

          <div class="form-footer">
            <?php if ($editSk): ?>
              <a href="kumpulan-sk.php" class="btn-cancel"><span>Batal</span></a>
            <?php else: ?>
              <button type="button" id="btn-batal-sk" class="btn-cancel"><span>Batal</span></button>
            <?php endif; ?>
            <button type="submit" class="btn-submit">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
              <span><?= $editSk ? 'Simpan Perubahan' : 'Simpan SK' ?></span>
            </button>
          </div>
        </form>
      </section>

      <!-- Panel Daftar Surat Keputusan -->
      <section aria-label="Daftar Surat Keputusan" class="panel">
        <!-- Baris Filter Kategori, Pencarian & Tombol Aksi -->
        <div class="toolbar">
          <!-- Filter Kategori SK -->
          <div role="tablist" aria-label="Kategori Surat Keputusan" class="tabs-wrap">
            <button type="button" role="tab" aria-selected="true" data-sk-filter="semua" class="tab-compact-active">Semua</button>
            <button type="button" role="tab" aria-selected="false" data-sk-filter="rektorat" class="tab-compact">Rektorat</button>
            <button type="button" role="tab" aria-selected="false" data-sk-filter="fakultas" class="tab-compact">Fakultas</button>
            <button type="button" role="tab" aria-selected="false" data-sk-filter="yayasan" class="tab-compact">Yayasan</button>
          </div>

          <!-- Pencarian & Tombol Tambah SK -->
          <div class="toolbar__actions">
            <label class="input-wrap">
              <span aria-hidden="true"
                    class="material-symbols-outlined input-wrap__icon input-wrap__icon--sm">search</span>
              <input id="sk-search"
                     type="search"
                     aria-label="Cari nomor SK atau tentang surat keputusan"
                     placeholder="Cari no. SK / tentang..."
                     class="search-input-sk">
            </label>

            <button id="btn-tambah-sk" type="button" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
              <span>Tambah SK Baru</span>
            </button>
          </div>
        </div>

        <!-- Tabel Kumpulan SK -->
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>Nomor SK</span></th>
                <th class="data-table__th"><span>Tanggal</span></th>
                <th class="data-table__th"><span>Kategori</span></th>
                <th class="data-table__th"><span>Tentang / Perihal SK</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php foreach ($daftarSk as $row): ?>
                <tr data-sk-row data-sk-category="<?= e(strtolower((string) $row['sumber_sk'])) ?>">
                  <td class="data-table__no"><span><?= e((string) $row['no_sk']) ?></span></td>
                  <td class="data-table__td-mono-muted"><span><?= e(skFormatTanggal((string) $row['tgl_sk'])) ?></span></td>
                  <td class="data-table__td-kategori"><span><?= e((string) $row['sumber_sk']) ?></span></td>
                  <td class="data-table__td-text"><span><?= e((string) $row['perihal']) ?></span></td>
                  <td class="data-table__td-end">
                    <div class="row-actions">
                      <?php if (!empty($row['file_sk'])): ?>
                        <a href="lihat-berkas.php?jenis=sk&amp;file=<?= urlencode((string) $row['file_sk']) ?>"
                           target="_blank"
                           rel="noopener"
                           aria-label="Lihat berkas SK <?= e((string) $row['no_sk']) ?>"
                           class="action-edit-sk">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">visibility</span>
                          <span>Lihat</span>
                        </a>
                        <a href="lihat-berkas.php?jenis=sk&amp;file=<?= urlencode((string) $row['file_sk']) ?>&amp;download=1"
                           aria-label="Unduh berkas SK <?= e((string) $row['no_sk']) ?>"
                           class="action-edit-sk">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">download</span>
                          <span>Unduh</span>
                        </a>
                      <?php endif; ?>
                      <a href="kumpulan-sk.php?edit=<?= (int) $row['id_sk'] ?>"
                         aria-label="Edit SK <?= e((string) $row['no_sk']) ?>"
                         class="action-edit-sk">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                        <span>Edit</span>
                      </a>
                      <form method="POST" action="kumpulan-sk.php" onsubmit="return confirm('Yakin ingin menghapus SK ini?');" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id_sk" value="<?= (int) $row['id_sk'] ?>">
                        <button type="submit"
                                aria-label="Hapus SK <?= e((string) $row['no_sk']) ?>"
                                class="action-delete-sk">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="sk-empty-row" class="<?= $totalSk === 0 ? '' : 'hidden' ?>">
                <td colspan="5" class="data-table__empty">
                  <span>Belum ada Surat Keputusan yang sesuai.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pengaturan Tampilan Halaman & Navigasi Halaman -->
        <div class="table-footer">
          <div class="inline-row">
            <label for="sk-per-page" class="table-footer__label">Tampilkan</label>
            <select id="sk-per-page" aria-label="Jumlah data per halaman" class="select-mini">
              <option value="5" selected>5</option>
              <option value="10">10</option>
              <option value="25">25</option>
              <option value="50">50</option>
            </select>
            <span class="user-chip__role">data per halaman</span>
          </div>

          <div class="table-footer__group">
            <span id="sk-pagination-info" class="table-footer__info"></span>
            <div class="pager">
              <button id="sk-prev-page"
                      type="button"
                      aria-label="Halaman sebelumnya"
                      class="pager__btn"
                      disabled>
                <span class="material-symbols-outlined icon-md" aria-hidden="true">chevron_left</span>
                <span>Sebelumnya</span>
              </button>
              <span id="sk-page-indicator" class="pager__current">1</span>
              <button id="sk-next-page"
                      type="button"
                      aria-label="Halaman berikutnya"
                      class="pager__btn"
                      disabled>
                <span>Berikutnya</span>
                <span class="material-symbols-outlined icon-md" aria-hidden="true">chevron_right</span>
              </button>
            </div>
          </div>
        </div>
      </section>
    </main>

  </div>

  <script src="assets/js/kumpulan-sk.js"></script>
  <script>
    (function () {
      var panel = document.getElementById('sk-form-panel');
      var btnTambah = document.getElementById('btn-tambah-sk');
      var btnBatal = document.getElementById('btn-batal-sk');
      if (btnTambah && panel) {
        btnTambah.addEventListener('click', function () {
          panel.classList.remove('hidden');
          var input = document.getElementById('sk-no');
          if (input) input.focus();
        });
      }
      if (btnBatal && panel) {
        btnBatal.addEventListener('click', function () {
          panel.classList.add('hidden');
        });
      }
    })();
  </script>
</body>
</html>
