<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';
require __DIR__ . '/config/koneksi.php';

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$pdo    = getDbConnection();
$userId = (int) ($_SESSION['user_id'] ?? 0);

// Ambil data pengguna aktif dari database tbl_user
$stmtUser = $pdo->prepare(
    'SELECT id_user, username, email, password, nama, nip, jabatan_unit, role
     FROM tbl_user
     WHERE id_user = ?
     LIMIT 1'
);
$stmtUser->execute([$userId]);
$rowUser = $stmtUser->fetch();

if (!$rowUser) {
    header('Location: logout.php');
    exit;
}

$p = [
    'id_user' => (int) $rowUser['id_user'],
    'username'=> (string) $rowUser['username'],
    'nama'    => (string) $rowUser['nama'],
    'nip'     => (string) ($rowUser['nip'] ?? ''),
    'jabatan' => (string) ($rowUser['jabatan_unit'] ?? ''),
    'unit'    => (string) ($rowUser['jabatan_unit'] ?? ''),
    'email'   => (string) ($rowUser['email'] ?? ''),
    'telepon' => (string) ($_SESSION['telepon'] ?? ''),
    'role'    => (string) $rowUser['role'],
];

$notif = null; // ['aksi' => 'profil'|'sandi', 'tipe' => 'sukses'|'error', 'pesan' => '...']

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');

    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        $notif = [
            'aksi'  => $aksi,
            'tipe'  => 'error',
            'pesan' => 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.',
        ];

    } elseif ($aksi === 'profil') {
        $namaBaru = trim((string) ($_POST['nama'] ?? ''));
        $unit     = trim((string) ($_POST['unit'] ?? ''));
        $email    = trim((string) ($_POST['email'] ?? ''));
        $telepon  = trim((string) ($_POST['telepon'] ?? ''));

        if ($namaBaru === '' || $unit === '') {
            $notif = [
                'aksi'  => 'profil',
                'tipe'  => 'error',
                'pesan' => 'Nama lengkap dan unit kerja wajib diisi.',
            ];
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $notif = [
                'aksi'  => 'profil',
                'tipe'  => 'error',
                'pesan' => 'Format email dinas tidak valid.',
            ];
        } elseif ($telepon !== '' && !preg_match('/^\+?[0-9][0-9\s\-]{7,18}$/', $telepon)) {
            $notif = [
                'aksi'  => 'profil',
                'tipe'  => 'error',
                'pesan' => 'Nomor telepon tidak valid.',
            ];
        } else {
            $stmtUpdate = $pdo->prepare(
                'UPDATE tbl_user
                 SET nama = ?, jabatan_unit = ?, email = ?
                 WHERE id_user = ?'
            );
            $stmtUpdate->execute([$namaBaru, $unit, $email !== '' ? $email : null, $userId]);

            $_SESSION['nama']         = $namaBaru;
            $_SESSION['jabatan_unit'] = $unit;
            $_SESSION['telepon']      = $telepon;

            $nama    = $namaBaru;
            $jabatan = $unit;
            $p['nama']    = $namaBaru;
            $p['unit']    = $unit;
            $p['jabatan'] = $unit;
            $p['email']   = $email;
            $p['telepon'] = $telepon;

            $notif = [
                'aksi'  => 'profil',
                'tipe'  => 'sukses',
                'pesan' => 'Perubahan profil staf berhasil disimpan.',
            ];
        }

    } elseif ($aksi === 'sandi') {
        $lama         = (string) ($_POST['sandi_lama'] ?? '');
        $baru         = (string) ($_POST['sandi_baru'] ?? '');
        $hashSekarang = (string) ($rowUser['password'] ?? '');

        if ($lama === '' || $baru === '') {
            $notif = [
                'aksi'  => 'sandi',
                'tipe'  => 'error',
                'pesan' => 'Lengkapi kata sandi saat ini dan kata sandi baru.',
            ];
        } elseif (!password_verify($lama, $hashSekarang)) {
            $notif = [
                'aksi'  => 'sandi',
                'tipe'  => 'error',
                'pesan' => 'Kata sandi saat ini tidak sesuai.',
            ];
        } elseif (strlen($baru) < 8) {
            $notif = [
                'aksi'  => 'sandi',
                'tipe'  => 'error',
                'pesan' => 'Kata sandi baru minimal 8 karakter.',
            ];
        } elseif ($lama === $baru) {
            $notif = [
                'aksi'  => 'sandi',
                'tipe'  => 'error',
                'pesan' => 'Kata sandi baru tidak boleh sama dengan yang lama.',
            ];
        } else {
            $hashBaru = password_hash($baru, PASSWORD_DEFAULT);
            $stmtPass = $pdo->prepare('UPDATE tbl_user SET password = ? WHERE id_user = ?');
            $stmtPass->execute([$hashBaru, $userId]);
            $rowUser['password'] = $hashBaru;

            $notif = [
                'aksi'  => 'sandi',
                'tipe'  => 'sukses',
                'pesan' => 'Kata sandi berhasil diperbarui.',
            ];
        }
    }
}

// Inisial avatar dari dua kata pertama nama (tanpa gelar)
$kata    = preg_split('/\s+/', trim(explode(',', $p['nama'])[0])) ?: [];
$inisial = '';
foreach (array_slice($kata, 0, 2) as $k) {
    $inisial .= mb_strtoupper(mb_substr($k, 0, 1));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Staf — Universitas Majalengka</title>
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
          <a href="beranda.php" class="nav__link">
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
          <h1 class="page-title">Profil Staf</h1>
          <p class="page-desc">
            Informasi kepegawaian, unit kerja, dan pengaturan keamanan akun Tata Persuratan.
          </p>
        </div>

        <a href="beranda.php" class="btn btn--light">
          <span class="material-symbols-outlined icon-md" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Beranda</span>
        </a>
      </header>

      <!-- Kartu Identitas Staf -->
      <section aria-label="Identitas Kepegawaian" class="card card--roomy">
        <div class="profile-head">
          <div class="profile-id">
            <div class="avatar"><?= e($inisial) ?></div>
            <div class="profile-meta">
              <div class="profile-title">
                <h2 class="profile-name"><?= e($p['nama']) ?></h2>
                <span class="badge badge--aktif">Aktif</span>
              </div>
              <p class="page-desc"><?= e($p['jabatan']) ?> — <?= e($p['unit']) ?></p>
            </div>
          </div>
        </div>

        <div class="info-grid">
          <div class="info-item">
            <span class="info-item__label">NIP / ID Pegawai</span>
            <span class="info-item__value info-item__value--mono"><?= e($p['nip']) ?></span>
          </div>
          <div class="info-item">
            <span class="info-item__label">Email Dinas</span>
            <span class="info-item__value"><?= e($p['email']) ?></span>
          </div>
          <div class="info-item">
            <span class="info-item__label">No. Telepon</span>
            <span class="info-item__value info-item__value--mono"><?= e($p['telepon']) ?></span>
          </div>
          <div class="info-item">
            <span class="info-item__label">Hak Akses</span>
            <span class="info-item__value"><?= e($p['hak_akses']) ?></span>
          </div>
        </div>
      </section>

      <!-- Grid Pengaturan Profil & Keamanan Akun -->
      <div class="profile-grid">
        <!-- Formulir Pembaruan Kontak -->
        <section aria-label="Pembaruan Data Staf" class="card card--fill profile-grid__wide">
          <div class="card__body">
            <div class="card__head">
              <h2 class="section-title">Data Kepegawaian &amp; Kontak</h2>
              <p class="section-desc">
                Perbarui informasi kontak dinas yang digunakan untuk notifikasi disposisi.
              </p>
            </div>

            <?php if ($notif && $notif['aksi'] === 'profil'): ?>
            <?php $sukses = $notif['tipe'] === 'sukses'; ?>
            <div role="alert" class="alert <?= $sukses ? 'alert--success' : 'alert--error' ?>">
              <span class="material-symbols-outlined icon-md"
                    aria-hidden="true"><?= $sukses ? 'check_circle' : 'error' ?></span>
              <span class="alert__text"><?= e($notif['pesan']) ?></span>
            </div>
            <?php endif; ?>

            <form id="profile-form"
                  method="post"
                  action="profil_staff.php"
                  novalidate
                  class="form-grid">
              <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
              <input type="hidden" name="aksi" value="profil">
              <label class="field">
                <span class="field__label">Nama Lengkap</span>
                <input type="text"
                       name="nama"
                       required
                       maxlength="100"
                       value="<?= e($p['nama']) ?>"
                       class="input">
              </label>

              <label class="field">
                <span class="field__label">Unit Kerja</span>
                <input type="text"
                       name="unit"
                       required
                       maxlength="100"
                       value="<?= e($p['unit']) ?>"
                       class="input">
              </label>

              <label class="field">
                <span class="field__label">Email Dinas</span>
                <input type="email"
                       name="email"
                       required
                       maxlength="120"
                       value="<?= e($p['email']) ?>"
                       class="input">
              </label>

              <label class="field">
                <span class="field__label">No. Telepon</span>
                <input type="tel"
                       name="telepon"
                       required
                       maxlength="20"
                       value="<?= e($p['telepon']) ?>"
                       class="input">
              </label>

              <div class="form-grid__full form-actions">
                <button type="submit" class="btn btn--wide">
                  <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
                  <span>Simpan Perubahan</span>
                </button>
              </div>
            </form>
          </div>
        </section>

        <!-- Keamanan Akun -->
        <section aria-label="Keamanan Akun" class="card card--fill profile-grid__narrow">
          <div class="card__body">
            <div class="card__head">
              <h2 class="section-title">Keamanan Kata Sandi</h2>
              <p class="section-desc">
                Ganti kata sandi secara berkala untuk melindungi arsip universitas.
              </p>
            </div>

            <?php if ($notif && $notif['aksi'] === 'sandi'): ?>
            <?php $sukses = $notif['tipe'] === 'sukses'; ?>
            <div role="alert" class="alert <?= $sukses ? 'alert--success' : 'alert--error' ?>">
              <span class="material-symbols-outlined icon-md"
                    aria-hidden="true"><?= $sukses ? 'check_circle' : 'error' ?></span>
              <span class="alert__text"><?= e($notif['pesan']) ?></span>
            </div>
            <?php endif; ?>

            <form id="password-form"
                  method="post"
                  action="profil_staff.php"
                  novalidate
                  class="form-stack">
              <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
              <input type="hidden" name="aksi" value="sandi">
              <label class="field">
                <span class="field__label">Kata Sandi Saat Ini</span>
                <input type="password"
                       name="sandi_lama"
                       autocomplete="current-password"
                       required
                       placeholder="Masukkan kata sandi saat ini"
                       class="input">
              </label>

              <label class="field">
                <span class="field__label">Kata Sandi Baru</span>
                <input type="password"
                       name="sandi_baru"
                       autocomplete="new-password"
                       required
                       minlength="8"
                       placeholder="Minimal 8 karakter"
                       class="input">
              </label>

              <button type="submit" class="btn btn--block btn--wide">
                <span class="material-symbols-outlined icon-md" aria-hidden="true">key</span>
                <span>Perbarui Kata Sandi</span>
              </button>
            </form>
          </div>
        </section>
      </div>
    </main>

  </div>

  <script src="assets/js/profil.js"></script>
</body>
</html>