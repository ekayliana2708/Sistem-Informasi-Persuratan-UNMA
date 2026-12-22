<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/surat_helper.php';

$menuAktif = 'klasifikasi';
$pdo       = getDbConnection();
$csrfToken = suratCsrfToken();
$userId    = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

// Proses POST: tambah, edit, hapus klasifikasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');

    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_klas_error'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } elseif ($aksi === 'hapus') {
        $idRaw  = (string) ($_POST['id_klasifikasi'] ?? '');
        $idKlas = ctype_digit($idRaw) ? (int) $idRaw : 0;

        if ($idKlas > 0) {
            $stmtGet = $pdo->prepare('SELECT kode FROM tbl_klasifikasi WHERE id_klasifikasi = ? LIMIT 1');
            $stmtGet->execute([$idKlas]);
            $row = $stmtGet->fetch();

            if ($row) {
                $pdo->prepare('DELETE FROM tbl_klasifikasi WHERE id_klasifikasi = ?')->execute([$idKlas]);
                suratCatatLog($pdo, 'klasifikasi', $idKlas, 'delete', null, 'Menghapus klasifikasi ' . $row['kode'], $userId);
                $_SESSION['flash_klas'] = 'Kode klasifikasi berhasil dihapus.';
            }
        }
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $idRaw  = (string) ($_POST['id_klasifikasi'] ?? '');
        $idKlas = ctype_digit($idRaw) ? (int) $idRaw : 0;
        $kode   = trim((string) ($_POST['kode'] ?? ''));
        $namaK  = trim((string) ($_POST['nama'] ?? ''));
        $uraian = trim((string) ($_POST['uraian'] ?? ''));

        if ($kode === '' || $namaK === '') {
            $_SESSION['flash_klas_error'] = 'Kode dan Nama klasifikasi wajib diisi.';
        } else {
            $uraianDb = $uraian !== '' ? $uraian : null;

            try {
                if ($aksi === 'tambah') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO tbl_klasifikasi (kode, nama, uraian, id_user)
                         VALUES (?, ?, ?, ?)'
                    );
                    $stmt->execute([$kode, $namaK, $uraianDb, $userId]);
                    $idBaru = (int) $pdo->lastInsertId();
                    suratCatatLog($pdo, 'klasifikasi', $idBaru, 'create', $kode, 'Menambahkan klasifikasi ' . $kode, $userId);
                    $_SESSION['flash_klas'] = 'Kode klasifikasi baru berhasil disimpan.';
                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE tbl_klasifikasi
                         SET kode = ?, nama = ?, uraian = ?
                         WHERE id_klasifikasi = ?'
                    );
                    $stmt->execute([$kode, $namaK, $uraianDb, $idKlas]);
                    suratCatatLog($pdo, 'klasifikasi', $idKlas, 'update', $kode, 'Memperbarui klasifikasi ' . $kode, $userId);
                    $_SESSION['flash_klas'] = 'Perubahan kode klasifikasi berhasil disimpan.';
                }
            } catch (PDOException $e) {
                $_SESSION['flash_klas_error'] = 'Kode klasifikasi sudah digunakan atau tidak valid.';
            }
        }
    }

    header('Location: klasifikasi.php');
    exit;
}

// Flash messages
$flashSukses = $_SESSION['flash_klas'] ?? null;
$flashError  = $_SESSION['flash_klas_error'] ?? null;
unset($_SESSION['flash_klas'], $_SESSION['flash_klas_error']);

// Mode edit
$editKlas = null;
if (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {
    $stmtEdit = $pdo->prepare('SELECT * FROM tbl_klasifikasi WHERE id_klasifikasi = ? LIMIT 1');
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editKlas = $stmtEdit->fetch() ?: null;
}

// Daftar klasifikasi dari database
$daftarKlas = $pdo->query(
    'SELECT id_klasifikasi, kode, nama, uraian
     FROM tbl_klasifikasi
     ORDER BY kode ASC'
)->fetchAll();
$totalKlas = count($daftarKlas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Klasifikasi Surat — Universitas Majalengka</title>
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
            Klasifikasi Surat
          </h1>
          <p class="page-desc">
            Pengelolaan daftar kode dan kategori klasifikasi arsip surat Universitas Majalengka.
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

      <!-- Form Tambah / Edit Klasifikasi -->
      <section id="klas-form-panel" aria-label="Formulir Klasifikasi" class="form-panel<?= $editKlas ? '' : ' hidden' ?>" style="margin-bottom:20px;">
        <form action="klasifikasi.php" method="POST" class="form-lg">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="aksi" value="<?= $editKlas ? 'edit' : 'tambah' ?>">
          <?php if ($editKlas): ?>
            <input type="hidden" name="id_klasifikasi" value="<?= (int) $editKlas['id_klasifikasi'] ?>">
          <?php endif; ?>

          <h2 class="section-title"><?= $editKlas ? 'Edit Kode Klasifikasi' : 'Tambah Kode Klasifikasi' ?></h2>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="klas-kode" class="field-label">Kode Klasifikasi</label>
              <input id="klas-kode"
                     name="kode"
                     type="text"
                     value="<?= e((string) ($editKlas['kode'] ?? '')) ?>"
                     placeholder="Contoh: AKD, UMM, KEU"
                     required
                     class="field-input-mono">
            </div>

            <div class="stack-xs">
              <label for="klas-nama" class="field-label">Nama Klasifikasi</label>
              <input id="klas-nama"
                     name="nama"
                     type="text"
                     value="<?= e((string) ($editKlas['nama'] ?? '')) ?>"
                     placeholder="Contoh: Akademik & Kemahasiswaan"
                     required
                     class="field-input">
            </div>
          </div>

          <div class="stack-xs">
            <label for="klas-uraian" class="field-label">Uraian (opsional)</label>
            <textarea id="klas-uraian"
                      name="uraian"
                      rows="2"
                      placeholder="Deskripsi singkat cakupan klasifikasi surat..."
                      class="field-textarea"><?= e((string) ($editKlas['uraian'] ?? '')) ?></textarea>
          </div>

          <div class="form-footer">
            <?php if ($editKlas): ?>
              <a href="klasifikasi.php" class="btn-cancel"><span>Batal</span></a>
            <?php else: ?>
              <button type="button" id="btn-batal-klas" class="btn-cancel"><span>Batal</span></button>
            <?php endif; ?>
            <button type="submit" class="btn-submit">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
              <span><?= $editKlas ? 'Simpan Perubahan' : 'Simpan Klasifikasi' ?></span>
            </button>
          </div>
        </form>
      </section>

      <!-- Pencarian & Tambah Klasifikasi -->
      <section aria-label="Pencarian dan Tambah Klasifikasi" class="filter-panel">
        <div class="filter-row">
          <div class="filter-search">
            <label for="cari-klasifikasi" class="sr-only">Cari klasifikasi</label>
            <span class="material-symbols-outlined filter-search__icon"
                  aria-hidden="true">search</span>
            <input id="cari-klasifikasi"
                   type="search"
                   placeholder="Cari kode atau nama klasifikasi..."
                   class="filter-search__input">
          </div>

          <button id="btn-tambah-klasifikasi" type="button" class="btn">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
            <span>Tambah Klasifikasi</span>
          </button>
        </div>
      </section>

      <!-- Tabel Daftar Klasifikasi -->
      <section aria-label="Daftar Klasifikasi Surat" class="card">
        <div class="section-bar">
          <h2 class="section-title">
            Daftar Kode Klasifikasi
          </h2>
          <span class="table-footer__info"><?= $totalKlas ?> kode klasifikasi</span>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="wide-table__th-first"><span>No</span></th>
                <th class="wide-table__th"><span>Kode</span></th>
                <th class="wide-table__th"><span>Nama</span></th>
                <th class="wide-table__th"><span>Uraian</span></th>
                <th class="wide-table__th-last"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php $no = 1; foreach ($daftarKlas as $row): ?>
                <tr data-klasifikasi-row data-search="<?= e(strtolower($row['kode'] . ' ' . $row['nama'] . ' ' . ($row['uraian'] ?? ''))) ?>">
                  <td class="data-table__no"><span><?= $no++ ?></span></td>
                  <td class="data-table__td-mono-muted"><span><?= e((string) $row['kode']) ?></span></td>
                  <td class="data-table__td-strong"><span><?= e((string) $row['nama']) ?></span></td>
                  <td class="data-table__td-muted"><span><?= e((string) ($row['uraian'] ?? '-')) ?></span></td>
                  <td class="data-table__td-end">
                    <div class="row-actions">
                      <a href="klasifikasi.php?edit=<?= (int) $row['id_klasifikasi'] ?>" class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                        <span>Edit</span>
                      </a>
                      <form method="POST" action="klasifikasi.php" onsubmit="return confirm('Yakin ingin menghapus kode klasifikasi ini?');" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id_klasifikasi" value="<?= (int) $row['id_klasifikasi'] ?>">
                        <button type="submit" class="action-delete">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="klasifikasi-empty-row" class="<?= $totalKlas === 0 ? '' : 'hidden' ?>">
                <td colspan="5" class="data-table__empty-xl">
                  <span>Belum ada data klasifikasi surat.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>

  <script src="assets/js/klasifikasi.js"></script>
  <script>
    (function () {
      var panel = document.getElementById('klas-form-panel');
      var btnTambah = document.getElementById('btn-tambah-klasifikasi');
      var btnBatal = document.getElementById('btn-batal-klas');
      if (btnTambah && panel) {
        btnTambah.addEventListener('click', function () {
          panel.classList.remove('hidden');
          var input = document.getElementById('klas-kode');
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
