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

$jenis   = (($_REQUEST['jenis'] ?? 'masuk') === 'keluar') ? 'keluar' : 'masuk';
$isMasuk = $jenis === 'masuk';

$labelJudul   = $isMasuk ? 'Tambah Surat Masuk' : 'Tambah Surat Keluar';
$labelDesc    = $isMasuk
    ? 'Catat berkas surat masuk baru ke dalam sistem arsip Universitas Majalengka.'
    : 'Catat berkas surat keluar baru ke dalam sistem arsip Universitas Majalengka.';
$labelPihak   = $isMasuk ? 'Asal Surat' : 'Tujuan Surat';
$phPihak      = $isMasuk ? 'Nama instansi pengirim...' : 'Nama instansi tujuan...';
$labelTglCatat = $isMasuk ? 'Tanggal Diterima' : 'Tanggal Dikirim';
$opsiStatus   = $isMasuk
    ? [
        'diterima'       => 'Diterima',
        'didisposisikan' => 'Disposisi',
        'diproses'       => 'Diproses',
        'selesai'        => 'Selesai',
        'diarsipkan'     => 'Diarsipkan',
    ]
    : [
        'konsep'               => 'Konsep',
        'menunggu_persetujuan' => 'Menunggu Persetujuan',
        'disetujui'            => 'Disetujui',
        'terkirim'             => 'Terkirim',
        'diarsipkan'           => 'Diarsipkan',
    ];
$defaultStatus = $isMasuk ? 'diterima' : 'konsep';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Sesi formulir tidak valid. Silakan muat ulang halaman dan coba lagi.';
    } else {
        $noAgendaRaw   = trim((string) ($_POST['no_agenda'] ?? ''));
        $noAgenda      = ctype_digit($noAgendaRaw) ? (int) $noAgendaRaw : 0;
        $noSurat       = trim((string) ($_POST['no_surat'] ?? ''));
        $idKlasRaw     = (string) ($_POST['id_klasifikasi'] ?? '');
        $idKlasifikasi = ($idKlasRaw !== '' && ctype_digit($idKlasRaw)) ? (int) $idKlasRaw : null;
        $asalTujuan    = trim((string) ($_POST['asal_tujuan'] ?? ''));
        $statusInput   = (string) ($_POST['status_surat'] ?? $defaultStatus);
        $status        = suratNormalizeStatus($jenis, $statusInput);
        $tglSurat      = trim((string) ($_POST['tgl_surat'] ?? ''));
        $tglCatat      = trim((string) ($_POST['tgl_diterima'] ?? ''));
        $perihal       = trim((string) ($_POST['perihal'] ?? ''));
        $keterangan    = trim((string) ($_POST['keterangan'] ?? ''));
        $catatanArahan = trim((string) ($_POST['catatan_arahan'] ?? ''));
        $userId        = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

        if ($noSurat === '' || $asalTujuan === '' || $tglSurat === '' || $tglCatat === '' || $perihal === '') {
            $errorMsg = "No. Surat, {$labelPihak}, Tanggal Surat, {$labelTglCatat}, dan Perihal wajib diisi.";
        } else {
            $subFolder = $jenis === 'masuk' ? 'surat_masuk' : 'surat_keluar';
            $upload    = suratUploadLampiran('lampiran', $subFolder);

            if ($upload['error'] !== null) {
                $errorMsg = $upload['error'];
            } else {
                $namaFile = $upload['file'];
                $ketDb    = $keterangan !== '' ? $keterangan : null;

                if ($jenis === 'masuk') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO tbl_surat_masuk
                         (no_agenda, no_surat, id_klasifikasi, asal_surat, perihal, isi, tgl_surat, tgl_diterima, file_lampiran, status_surat, keterangan, id_user)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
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
                        $userId,
                    ]);
                    $idBaru = (int) $pdo->lastInsertId();
                    suratCatatLog($pdo, 'surat_masuk', $idBaru, 'create', $status, 'Menambahkan surat masuk ' . $noSurat, $userId);
                } else {
                    $stmt = $pdo->prepare(
                        'INSERT INTO tbl_surat_keluar
                         (no_agenda, no_surat, id_klasifikasi, tujuan, perihal, isi, tgl_surat, tgl_catat, file_arsip, status_keluar, catatan_arahan, keterangan, id_user)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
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
                        $userId,
                    ]);
                    $idBaru = (int) $pdo->lastInsertId();
                    suratCatatLog($pdo, 'surat_keluar', $idBaru, 'create', $status, 'Menambahkan surat keluar ' . $noSurat, $userId);
                }

                $_SESSION['flash_surat'] = 'Surat berhasil disimpan ke database.';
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
  <title><?= e($labelJudul) ?> — Universitas Majalengka</title>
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
            <?= e($labelJudul) ?>
          </h1>
          <p class="page-desc">
            <?= e($labelDesc) ?>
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

      <!-- Formulir Tambah Surat -->
      <section aria-label="Formulir Tambah Surat" class="form-panel">
        <?php if ($errorMsg !== null): ?>
          <div role="alert" style="margin-bottom:16px;padding:12px 14px;border-radius:10px;background:#fee2e2;color:#991b1b;font-size:14px;">
            <?= e($errorMsg) ?>
          </div>
        <?php endif; ?>
        <form id="tambah-surat-form" action="tambah-surat.php?jenis=<?= e($jenis) ?>" method="POST" enctype="multipart/form-data" class="form-lg">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="jenis" value="<?= e($jenis) ?>">
          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="tambah-no-agenda" class="field-label">No. Agenda (opsional, otomatis jika kosong)</label>
              <input id="tambah-no-agenda"
                     name="no_agenda"
                     type="number"
                     min="0"
                     placeholder="Otomatis MAX + 1 jika kosong"
                     class="field-input-mono">
            </div>

            <div class="stack-xs">
              <label for="tambah-no-surat" class="field-label">No. Surat</label>
              <input id="tambah-no-surat"
                     name="no_surat"
                     type="text"
                     placeholder="Masukkan nomor resmi surat..."
                     required
                     class="field-input-mono">
            </div>

            <div class="stack-xs">
              <label for="tambah-klasifikasi" class="field-label">Kode Klasifikasi</label>
              <select id="tambah-klasifikasi" name="id_klasifikasi" class="field-select">
                <option value="">Pilih kode klasifikasi...</option>
                <?php foreach ($klasifikasi as $k): ?>
                  <option value="<?= (int) $k['id_klasifikasi'] ?>">
                    <?= e($k['kode'] . ' — ' . $k['nama']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="tambah-asal-tujuan" class="field-label"><?= e($labelPihak) ?></label>
              <input id="tambah-asal-tujuan"
                     name="asal_tujuan"
                     type="text"
                     placeholder="<?= e($phPihak) ?>"
                     required
                     class="field-input">
            </div>

            <div class="stack-xs">
              <label for="tambah-status" class="field-label">Status Surat</label>
              <select id="tambah-status" name="status_surat" class="field-select">
                <?php foreach ($opsiStatus as $val => $label): ?>
                  <option value="<?= e($val) ?>"<?= $val === $defaultStatus ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="stack-xs">
              <label for="tambah-tgl-surat" class="field-label">Tanggal Surat</label>
              <input id="tambah-tgl-surat" name="tgl_surat" type="date" required class="field-date">
            </div>

            <div class="stack-xs">
              <label for="tambah-tgl-diterima"
                     class="field-label"><?= e($labelTglCatat) ?></label>
              <input id="tambah-tgl-diterima" name="tgl_diterima" type="date" required class="field-date">
            </div>
          </div>

          <div class="stack-xs">
            <label for="tambah-perihal" class="field-label">Isi Ringkas / Perihal</label>
            <textarea id="tambah-perihal"
                      name="perihal"
                      rows="3"
                      placeholder="Tuliskan ringkasan isi atau perihal surat..."
                      required
                      class="field-textarea"></textarea>
          </div>

          <?php if (!$isMasuk): ?>
          <div class="stack-xs">
            <label for="tambah-catatan-arahan" class="field-label">Catatan Persetujuan / Arahan Distribusi</label>
            <textarea id="tambah-catatan-arahan"
                      name="catatan_arahan"
                      rows="2"
                      placeholder="Opsional: catatan persetujuan atau arahan pengiriman surat keluar..."
                      class="field-textarea"></textarea>
          </div>
          <?php endif; ?>

          <div class="form-grid-md">
            <div class="stack-xs">
              <label for="tambah-keterangan" class="field-label">Keterangan</label>
              <input id="tambah-keterangan"
                     name="keterangan"
                     type="text"
                     placeholder="Catatan tambahan atau tujuan disposisi..."
                     class="field-input">
            </div>

            <div class="stack-xs">
              <label for="tambah-lampiran"
                     class="field-label">Lampiran Berkas (PDF / JPG / PNG)</label>
              <input id="tambah-lampiran"
                     name="lampiran"
                     type="file"
                     accept=".pdf,.jpg,.jpeg,.png"
                     class="field-file">
            </div>
          </div>

          <div class="form-footer">
            <a href="transaksi-surat.php" class="btn-cancel">
              <span>Batal</span>
            </a>

            <button id="btn-simpan-surat" type="submit" class="btn-submit">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
              <span>Simpan Surat</span>
            </button>
          </div>
        </form>
      </section>
    </main>

  </div>
</body>
</html>
