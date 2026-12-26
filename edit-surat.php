<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/surat_helper.php';

$menuAktif   = 'transaksi';
$pdo         = getDbConnection();
$klasifikasi = suratGetKlasifikasi($pdo);
$csrfToken   = suratCsrfToken();
$errorMsg    = null;

$jenis = (($_REQUEST['jenis'] ?? 'masuk') === 'keluar') ? 'keluar' : 'masuk';
$idRaw = (string) ($_REQUEST['id'] ?? '');
$id    = ctype_digit($idRaw) ? (int) $idRaw : 0;

if ($id <= 0) {
    $_SESSION['flash_surat_error'] = 'ID surat tidak valid.';
    header('Location: transaksi-surat.php');
    exit;
}

function fetchSuratById(PDO $pdo, string $jenis, int $id): ?array
{
    if ($jenis === 'masuk') {
        $stmt = $pdo->prepare(
            'SELECT id_surat_masuk AS id, no_agenda, no_surat, id_klasifikasi, asal_surat AS asal_tujuan,
                    perihal, tgl_surat, tgl_diterima AS tgl_catat, file_lampiran AS file_berkas,
                    status_surat AS status, keterangan
             FROM tbl_surat_masuk
             WHERE id_surat_masuk = ?
             LIMIT 1'
        );
    } else {
        $stmt = $pdo->prepare(
            'SELECT id_surat_keluar AS id, no_agenda, no_surat, id_klasifikasi, tujuan AS asal_tujuan,
                    perihal, tgl_surat, tgl_catat, file_arsip AS file_berkas,
                    status_keluar AS status, catatan_arahan, keterangan
             FROM tbl_surat_keluar
             WHERE id_surat_keluar = ?
             LIMIT 1'
        );
    }

    $stmt->execute([$id]);
    $row = $stmt->fetch();

    return $row ?: null;
}

$surat = fetchSuratById($pdo, $jenis, $id);
if ($surat === null) {
    $_SESSION['flash_surat_error'] = 'Data surat tidak ditemukan.';
    header('Location: transaksi-surat.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $noAgendaRaw   = trim((string) ($_POST['no_agenda'] ?? ''));
        $noAgenda      = ctype_digit($noAgendaRaw) ? (int) $noAgendaRaw : (int) $surat['no_agenda'];
        $noSurat       = trim((string) ($_POST['no_surat'] ?? ''));
        $idKlasRaw     = (string) ($_POST['id_klasifikasi'] ?? '');
        $idKlasifikasi = ($idKlasRaw !== '' && ctype_digit($idKlasRaw)) ? (int) $idKlasRaw : null;
        $asalTujuan    = trim((string) ($_POST['asal_tujuan'] ?? ''));
        $statusInput   = (string) ($_POST['status_surat'] ?? $surat['status']);
        $status        = suratNormalizeStatus($jenis, $statusInput);
        $tglSurat      = trim((string) ($_POST['tgl_surat'] ?? ''));
        $tglCatat      = trim((string) ($_POST['tgl_diterima'] ?? ''));
        $perihal       = trim((string) ($_POST['perihal'] ?? ''));
        $keterangan    = trim((string) ($_POST['keterangan'] ?? ''));
        $catatanArahan = trim((string) ($_POST['catatan_arahan'] ?? ''));
        $userId        = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        if ($noSurat === '' || $asalTujuan === '' || $tglSurat === '' || $tglCatat === '' || $perihal === '') {
            $errorMsg = 'No. Surat, Asal/Tujuan, Tanggal Surat, Tanggal Diterima/Dikirim, dan Perihal wajib diisi.';
        } else {
            $subFolder = $jenis === 'masuk' ? 'surat_masuk' : 'surat_keluar';
            $upload    = suratUploadLampiran('lampiran', $subFolder);

            if ($upload['error'] !== null) {
                $errorMsg = $upload['error'];
            } else {
                $namaFile = $upload['file'] ?? ($surat['file_berkas'] ?: null);
                $ketDb    = $keterangan !== '' ? $keterangan : null;

                if ($jenis === 'masuk') {
                    $stmt = $pdo->prepare(
                        'UPDATE tbl_surat_masuk
                         SET no_agenda = ?, no_surat = ?, id_klasifikasi = ?, asal_surat = ?,
                             perihal = ?, isi = ?, tgl_surat = ?, tgl_diterima = ?,
                             file_lampiran = ?, status_surat = ?, keterangan = ?
                         WHERE id_surat_masuk = ?'
                    );
                    $stmt->execute([
                        $noAgenda,
                        $noSurat,
                        $idKlasifikasi,
                        $asalTujuan,
                        $perihal,
                        $perihal,
                        $tglSurat,
                        $tglCatat,
                        $namaFile,
                        $status,
                        $ketDb,
                        $id,
                    ]);
                    suratCatatLog($pdo, 'surat_masuk', $id, 'update', $status, 'Memperbarui surat masuk ' . $noSurat, $userId);
                } else {
                    $stmt = $pdo->prepare(
                        'UPDATE tbl_surat_keluar
                         SET no_agenda = ?, no_surat = ?, id_klasifikasi = ?, tujuan = ?,
                             perihal = ?, isi = ?, tgl_surat = ?, tgl_catat = ?,
                             file_arsip = ?, status_keluar = ?, catatan_arahan = ?, keterangan = ?
                         WHERE id_surat_keluar = ?'
                    );
                    $stmt->execute([
                        $noAgenda,
                        $noSurat,
                        $idKlasifikasi,
                        $asalTujuan,
                        $perihal,
                        $perihal,
                        $tglSurat,
                        $tglCatat,
                        $namaFile,
                        $status,
                        $catatanArahan !== '' ? $catatanArahan : null,
                        $ketDb,
                        $id,
                    ]);
                    suratCatatLog($pdo, 'surat_keluar', $id, 'update', $status, 'Memperbarui surat keluar ' . $noSurat, $userId);
                }

                // Hapus berkas lama jika diganti dengan berkas baru
                if ($upload['file'] !== null && !empty($surat['file_berkas'])) {
                    $oldPath = __DIR__ . '/uploads/' . $subFolder . '/' . basename((string) $surat['file_berkas']);
                    if (is_file($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $_SESSION['flash_surat'] = 'Perubahan surat berhasil disimpan.';
                header('Location: transaksi-surat.php');
                exit;
            }
        }
    }
}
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
        <?php if ($errorMsg !== null): ?>
          <div role="alert" style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#fee2e2;color:#991b1b;font-size:14px;">
            <?= e($errorMsg) ?>
          </div>
        <?php endif; ?>
        <form id="edit-surat-form" action="edit-surat.php?jenis=<?= e($jenis) ?>&amp;id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="form-lg">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="jenis" value="<?= e($jenis) ?>">
          <input type="hidden" name="id" value="<?= $id ?>">
          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="edit-jenis-surat" class="field-label">Jenis Surat</label>
              <select id="edit-jenis-surat" class="field-select" disabled>
                <option value="masuk"<?= $jenis === 'masuk' ? ' selected' : '' ?>>Surat Masuk</option>
                <option value="keluar"<?= $jenis === 'keluar' ? ' selected' : '' ?>>Surat Keluar</option>
              </select>
            </div>

            <div class="stack-xs">
              <label for="edit-no-agenda" class="field-label">No. Agenda</label>
              <input id="edit-no-agenda"
                     name="no_agenda"
                     type="number"
                     min="1"
                     value="<?= (int) $surat['no_agenda'] ?>"
                     required
                     class="field-date">
            </div>

            <div class="stack-xs">
              <label for="edit-no-surat" class="field-label">No. Surat</label>
              <input id="edit-no-surat"
                     name="no_surat"
                     type="text"
                     value="<?= e((string) $surat['no_surat']) ?>"
                     required
                     class="field-date">
            </div>

            <div class="stack-xs">
              <label for="edit-klasifikasi" class="field-label">Kode Klasifikasi</label>
              <select id="edit-klasifikasi" name="id_klasifikasi" class="field-select">
                <option value="">Pilih kode klasifikasi...</option>
                <?php foreach ($klasifikasi as $k): ?>
                  <option value="<?= (int) $k['id_klasifikasi'] ?>"<?= ((int) ($surat['id_klasifikasi'] ?? 0) === (int) $k['id_klasifikasi']) ? ' selected' : '' ?>>
                    <?= e($k['kode'] . ' — ' . $k['nama']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="edit-asal-tujuan" class="field-label">Asal / Tujuan Surat</label>
              <input id="edit-asal-tujuan"
                     name="asal_tujuan"
                     type="text"
                     value="<?= e((string) $surat['asal_tujuan']) ?>"
                     required
                     class="field-input-plain">
            </div>

            <div class="stack-xs">
              <label for="edit-status" class="field-label">Status Surat</label>
              <select id="edit-status" name="status_surat" class="field-select">
                <?php if ($jenis === 'masuk'): ?>
                  <?php foreach (['diterima' => 'Diterima', 'didisposisikan' => 'Disposisi', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'diarsipkan' => 'Diarsipkan'] as $val => $label): ?>
                    <option value="<?= e($val) ?>"<?= $surat['status'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                <?php else: ?>
                  <?php foreach (['konsep' => 'Konsep', 'menunggu_persetujuan' => 'Menunggu Persetujuan', 'disetujui' => 'Disetujui', 'terkirim' => 'Terkirim', 'diarsipkan' => 'Diarsipkan'] as $val => $label): ?>
                    <option value="<?= e($val) ?>"<?= $surat['status'] === $val ? ' selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="edit-tgl-surat" class="field-label">Tanggal Surat</label>
              <input id="edit-tgl-surat" name="tgl_surat" type="date" value="<?= e((string) $surat['tgl_surat']) ?>" required class="field-date">
            </div>

            <div class="stack-xs">
              <label for="edit-tgl-diterima" class="field-label">Tanggal Diterima / Dikirim</label>
              <input id="edit-tgl-diterima"
                     name="tgl_diterima"
                     type="date"
                     value="<?= e((string) $surat['tgl_catat']) ?>"
                     required
                     class="field-date">
            </div>
          </div>

          <div class="stack-xs">
            <label for="edit-perihal" class="field-label">Isi Ringkas / Perihal</label>
            <textarea id="edit-perihal"
                      name="perihal"
                      rows="3"
                      required
                      class="field-textarea-plain"><?= e((string) ($surat['perihal'] ?? '')) ?></textarea>
          </div>

          <?php if ($jenis === 'keluar'): ?>
          <div class="stack-xs">
            <label for="edit-catatan-arahan" class="field-label">Catatan Persetujuan / Arahan Distribusi</label>
            <textarea id="edit-catatan-arahan"
                      name="catatan_arahan"
                      rows="2"
                      class="field-textarea-plain"><?= e((string) ($surat['catatan_arahan'] ?? '')) ?></textarea>
          </div>
          <?php endif; ?>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="edit-keterangan" class="field-label">Keterangan</label>
              <input id="edit-keterangan"
                     name="keterangan"
                     type="text"
                     value="<?= e((string) ($surat['keterangan'] ?? '')) ?>"
                     class="field-input-plain">
            </div>

            <div class="stack-xs">
              <label for="edit-lampiran"
                     class="field-label">Ganti Lampiran Berkas (PDF / JPG / PNG)</label>
              <input id="edit-lampiran"
                     name="lampiran"
                     type="file"
                     accept=".pdf,.jpg,.jpeg,.png"
                     class="field-file">
              <?php if (!empty($surat['file_berkas'])): ?>
                <span class="file-note">
                  Berkas saat ini: <?= e((string) $surat['file_berkas']) ?> —
                  <a href="lihat-berkas.php?jenis=<?= e($jenis) ?>&amp;file=<?= urlencode((string) $surat['file_berkas']) ?>" target="_blank" rel="noopener">Lihat</a>
                  |
                  <a href="lihat-berkas.php?jenis=<?= e($jenis) ?>&amp;file=<?= urlencode((string) $surat['file_berkas']) ?>&amp;download=1">Unduh</a>
                </span>
              <?php else: ?>
                <span class="file-note">Berkas saat ini: Belum ada lampiran</span>
              <?php endif; ?>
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
