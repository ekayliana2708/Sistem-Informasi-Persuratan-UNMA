<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/surat_helper.php';

$menuAktif     = 'disposisi';
$pdo           = getDbConnection();
$csrfToken     = suratCsrfToken();
$allowedSifat  = ['Biasa', 'Penting', 'Segera', 'Rahasia'];
$allowedStatus = [
    'belum_dibaca'    => 'Belum Dibaca',
    'dibaca'          => 'Dibaca',
    'sedang_diproses' => 'Sedang Diproses',
    'selesai'         => 'Selesai',
];
$userId = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

// Proses POST: tambah, edit, hapus disposisi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');

    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_disp_error'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } elseif ($aksi === 'hapus') {
        $idRaw  = (string) ($_POST['id_disposisi'] ?? '');
        $idDisp = ctype_digit($idRaw) ? (int) $idRaw : 0;

        if ($idDisp > 0) {
            $stmtGet = $pdo->prepare('SELECT tujuan FROM tbl_disposisi WHERE id_disposisi = ? LIMIT 1');
            $stmtGet->execute([$idDisp]);
            $row = $stmtGet->fetch();

            if ($row) {
                $pdo->prepare('DELETE FROM tbl_disposisi WHERE id_disposisi = ?')->execute([$idDisp]);
                suratCatatLog($pdo, 'disposisi', $idDisp, 'delete', null, 'Menghapus disposisi ke ' . $row['tujuan'], $userId);
                $_SESSION['flash_disp'] = 'Lembar disposisi berhasil dihapus.';
            }
        }
    } elseif ($aksi === 'tambah' || $aksi === 'edit') {
        $idRaw      = (string) ($_POST['id_disposisi'] ?? '');
        $idDisp     = ctype_digit($idRaw) ? (int) $idRaw : 0;
        $idSmRaw    = (string) ($_POST['id_surat_masuk'] ?? '');
        $idSm       = ctype_digit($idSmRaw) ? (int) $idSmRaw : 0;
        $tujuan     = trim((string) ($_POST['tujuan'] ?? ''));
        $isi        = trim((string) ($_POST['isi_disposisi'] ?? ''));
        $sifat      = (string) ($_POST['sifat'] ?? 'Biasa');
        $batasWaktu = trim((string) ($_POST['batas_waktu'] ?? ''));
        $status     = (string) ($_POST['status_tindak_lanjut'] ?? 'belum_dibaca');
        $catatan    = trim((string) ($_POST['catatan'] ?? ''));

        if ($idSm <= 0 || $tujuan === '' || $isi === '' || !in_array($sifat, $allowedSifat, true) || !array_key_exists($status, $allowedStatus)) {
            $_SESSION['flash_disp_error'] = 'Surat Masuk, Tujuan, Isi Disposisi, Sifat, dan Status wajib diisi dengan benar.';
        } else {
            $batasDb   = $batasWaktu !== '' ? $batasWaktu : null;
            $catatanDb = $catatan !== '' ? $catatan : null;

            if ($aksi === 'tambah') {
                $stmt = $pdo->prepare(
                    'INSERT INTO tbl_disposisi
                     (id_surat_masuk, tujuan, isi_disposisi, sifat, batas_waktu, status_tindak_lanjut, catatan, id_user)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$idSm, $tujuan, $isi, $sifat, $batasDb, $status, $catatanDb, $userId]);
                $idBaru = (int) $pdo->lastInsertId();

                // Tandai status surat masuk menjadi didisposisikan jika masih diterima
                $pdo->prepare(
                    "UPDATE tbl_surat_masuk SET status_surat = 'didisposisikan' WHERE id_surat_masuk = ? AND status_surat = 'diterima'"
                )->execute([$idSm]);

                suratCatatLog($pdo, 'disposisi', $idBaru, 'create', $status, 'Membuat disposisi ke ' . $tujuan, $userId);
                $_SESSION['flash_disp'] = 'Lembar disposisi baru berhasil disimpan.';
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE tbl_disposisi
                     SET id_surat_masuk = ?, tujuan = ?, isi_disposisi = ?, sifat = ?,
                         batas_waktu = ?, status_tindak_lanjut = ?, catatan = ?
                     WHERE id_disposisi = ?'
                );
                $stmt->execute([$idSm, $tujuan, $isi, $sifat, $batasDb, $status, $catatanDb, $idDisp]);
                suratCatatLog($pdo, 'disposisi', $idDisp, 'update', $status, 'Memperbarui disposisi ke ' . $tujuan, $userId);
                $_SESSION['flash_disp'] = 'Perubahan lembar disposisi berhasil disimpan.';
            }
        }
    }

    header('Location: disposisi.php');
    exit;
}

// Flash messages
$flashSukses = $_SESSION['flash_disp'] ?? null;
$flashError  = $_SESSION['flash_disp_error'] ?? null;
unset($_SESSION['flash_disp'], $_SESSION['flash_disp_error']);

// Mode edit
$editDisp = null;
if (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {
    $stmtEdit = $pdo->prepare('SELECT * FROM tbl_disposisi WHERE id_disposisi = ? LIMIT 1');
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editDisp = $stmtEdit->fetch() ?: null;
}

// Daftar surat masuk untuk pilihan dropdown
$opsiSuratMasuk = $pdo->query(
    'SELECT id_surat_masuk, no_agenda, no_surat, asal_surat
     FROM tbl_surat_masuk
     ORDER BY no_agenda DESC, id_surat_masuk DESC'
)->fetchAll();

// Daftar disposisi dari database
$daftarDisposisi = $pdo->query(
    'SELECT d.id_disposisi, d.id_surat_masuk, d.tujuan, d.isi_disposisi, d.sifat,
            d.batas_waktu, d.status_tindak_lanjut, d.catatan,
            sm.no_agenda, sm.no_surat, sm.asal_surat
     FROM tbl_disposisi d
     LEFT JOIN tbl_surat_masuk sm ON sm.id_surat_masuk = d.id_surat_masuk
     ORDER BY d.id_disposisi DESC'
)->fetchAll();
$totalDisp = count($daftarDisposisi);

function dispFormatTanggal(?string $tgl): string
{
    if (!$tgl) {
        return '-';
    }
    $ts = strtotime($tgl);
    return $ts === false ? $tgl : date('d M Y', $ts);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Disposisi Surat — Universitas Majalengka</title>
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
            Disposisi Surat
          </h1>
          <p class="page-desc">
            Pengelolaan lembar disposisi, tujuan tindak lanjut, dan status penyelesaian surat Universitas Majalengka.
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

      <!-- Form Tambah / Edit Disposisi -->
      <section id="disp-form-panel" aria-label="Formulir Disposisi" class="form-panel<?= $editDisp ? '' : ' hidden' ?>" style="margin-bottom:20px;">
        <form action="disposisi.php" method="POST" class="form-lg">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="aksi" value="<?= $editDisp ? 'edit' : 'tambah' ?>">
          <?php if ($editDisp): ?>
            <input type="hidden" name="id_disposisi" value="<?= (int) $editDisp['id_disposisi'] ?>">
          <?php endif; ?>

          <h2 class="section-title"><?= $editDisp ? 'Edit Lembar Disposisi' : 'Buat Disposisi Baru' ?></h2>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="disp-surat" class="field-label">Surat Masuk</label>
              <select id="disp-surat" name="id_surat_masuk" required class="field-select">
                <option value="">Pilih surat masuk...</option>
                <?php foreach ($opsiSuratMasuk as $sm): ?>
                  <option value="<?= (int) $sm['id_surat_masuk'] ?>"<?= ((int) ($editDisp['id_surat_masuk'] ?? 0) === (int) $sm['id_surat_masuk']) ? ' selected' : '' ?>>
                    <?= e('SM/' . $sm['no_agenda'] . ' — ' . $sm['no_surat'] . ' (' . $sm['asal_surat'] . ')') ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="disp-tujuan" class="field-label">Tujuan Disposisi</label>
              <input id="disp-tujuan"
                     name="tujuan"
                     type="text"
                     value="<?= e((string) ($editDisp['tujuan'] ?? '')) ?>"
                     placeholder="Contoh: Wakil Rektor I / Kabag TU"
                     required
                     class="field-input">
            </div>

            <div class="stack-xs">
              <label for="disp-sifat" class="field-label">Sifat Disposisi</label>
              <select id="disp-sifat" name="sifat" required class="field-select">
                <?php foreach ($allowedSifat as $sf): ?>
                  <option value="<?= e($sf) ?>"<?= (($editDisp['sifat'] ?? 'Biasa') === $sf) ? ' selected' : '' ?>><?= e($sf) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="disp-batas" class="field-label">Batas Waktu</label>
              <input id="disp-batas"
                     name="batas_waktu"
                     type="date"
                     value="<?= e((string) ($editDisp['batas_waktu'] ?? '')) ?>"
                     class="field-date">
            </div>

            <div class="stack-xs">
              <label for="disp-status" class="field-label">Status Tindak Lanjut</label>
              <select id="disp-status" name="status_tindak_lanjut" required class="field-select">
                <?php foreach ($allowedStatus as $val => $label): ?>
                  <option value="<?= e($val) ?>"<?= (($editDisp['status_tindak_lanjut'] ?? 'belum_dibaca') === $val) ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="disp-catatan" class="field-label">Catatan (opsional)</label>
              <input id="disp-catatan"
                     name="catatan"
                     type="text"
                     value="<?= e((string) ($editDisp['catatan'] ?? '')) ?>"
                     placeholder="Catatan tambahan..."
                     class="field-input">
            </div>
          </div>

          <div class="stack-xs">
            <label for="disp-isi" class="field-label">Isi Disposisi</label>
            <textarea id="disp-isi"
                      name="isi_disposisi"
                      rows="2"
                      placeholder="Tuliskan instruksi / isi disposisi..."
                      required
                      class="field-textarea"><?= e((string) ($editDisp['isi_disposisi'] ?? '')) ?></textarea>
          </div>

          <div class="form-footer">
            <?php if ($editDisp): ?>
              <a href="disposisi.php" class="btn-cancel"><span>Batal</span></a>
            <?php else: ?>
              <button type="button" id="btn-batal-disp" class="btn-cancel"><span>Batal</span></button>
            <?php endif; ?>
            <button type="submit" class="btn-submit">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
              <span><?= $editDisp ? 'Simpan Perubahan' : 'Simpan Disposisi' ?></span>
            </button>
          </div>
        </form>
      </section>

      <!-- Pencarian, Filter Status & Buat Disposisi -->
      <section aria-label="Pencarian dan Filter Disposisi" class="filter-panel">
        <div class="filter-row">
          <div class="filter-row__left">
            <div class="filter-search">
              <label for="cari-disposisi" class="sr-only">Cari disposisi</label>
              <span class="material-symbols-outlined filter-search__icon"
                    aria-hidden="true">search</span>
              <input id="cari-disposisi"
                     type="search"
                     placeholder="Cari no. agenda, tujuan disposisi, atau perihal..."
                     class="filter-search__input">
            </div>
          </div>

          <button id="btn-tambah-disp" type="button" class="btn">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">add</span>
            <span>Buat Disposisi Baru</span>
          </button>
        </div>
      </section>

      <!-- Tabel Daftar Disposisi -->
      <section aria-label="Daftar Disposisi Surat" class="card">
        <div class="section-bar">
          <h2 class="section-title">
            Daftar Lembar Disposisi
          </h2>
          <span id="disposisi-count" class="table-footer__info"><?= $totalDisp ?> lembar disposisi</span>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="data-table__th-first"><span>No</span></th>
                <th class="data-table__th"><span>Tujuan Disposisi</span></th>
                <th class="data-table__th"><span>Isi Disposisi</span></th>
                <th class="data-table__th"><span>Sifat dan Batas Waktu</span></th>
                <th class="data-table__th-right"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php $no = 1; foreach ($daftarDisposisi as $row): ?>
                <?php
                  $searchText = strtolower(trim(
                      $no . ' ' . ($row['no_surat'] ?? '') . ' ' . ($row['tujuan'] ?? '') . ' ' .
                      ($row['isi_disposisi'] ?? '') . ' ' . ($row['sifat'] ?? '')
                  ));
                ?>
                <tr data-disposisi-row
                    data-status="<?= e((string) $row['status_tindak_lanjut']) ?>"
                    data-search="<?= e($searchText) ?>">
                  <td class="data-table__no"><span><?= $no++ ?></span></td>
                  <td class="data-table__td-strong">
                    <div class="stack-xs">
                      <span><?= e((string) $row['tujuan']) ?></span>
                      <?php if (!empty($row['no_surat'])): ?>
                        <span class="user-chip__role">SM/<?= (int) $row['no_agenda'] ?> &bull; <?= e((string) $row['no_surat']) ?></span>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td class="data-table__td-muted"><span><?= e((string) $row['isi_disposisi']) ?></span></td>
                  <td class="data-table__td">
                    <div class="stack-xs">
                      <span class="<?= in_array($row['sifat'], ['Segera', 'Rahasia'], true) ? 'text-urgent' : 'user-chip__role' ?>"><?= e((string) $row['sifat']) ?></span>
                      <span class="text-mono-muted"><?= e(dispFormatTanggal($row['batas_waktu'])) ?></span>
                    </div>
                  </td>
                  <td class="data-table__td-end">
                    <div class="row-actions">
                      <a href="cetak-disposisi.php?id=<?= (int) $row['id_disposisi'] ?>"
                         target="_blank"
                         rel="noopener"
                         class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">print</span>
                        <span>Cetak</span>
                      </a>
                      <a href="disposisi.php?edit=<?= (int) $row['id_disposisi'] ?>" class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                        <span>Edit</span>
                      </a>
                      <form method="POST" action="disposisi.php" onsubmit="return confirm('Yakin ingin menghapus disposisi ini?');" style="display:inline;">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="aksi" value="hapus">
                        <input type="hidden" name="id_disposisi" value="<?= (int) $row['id_disposisi'] ?>">
                        <button type="submit" class="action-delete">
                          <span class="material-symbols-outlined icon-md" aria-hidden="true">delete</span>
                          <span>Hapus</span>
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="disposisi-empty-row" class="<?= $totalDisp === 0 ? '' : 'hidden' ?>">
                <td colspan="5" class="data-table__empty">
                  <span>Belum ada lembar disposisi.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </main>

  </div>

  <script src="assets/js/disposisi.js"></script>
  <script>
    (function () {
      var panel = document.getElementById('disp-form-panel');
      var btnTambah = document.getElementById('btn-tambah-disp');
      var btnBatal = document.getElementById('btn-batal-disp');
      if (btnTambah && panel) {
        btnTambah.addEventListener('click', function () {
          panel.classList.remove('hidden');
          var input = document.getElementById('disp-tujuan');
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
