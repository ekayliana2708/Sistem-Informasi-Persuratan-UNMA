<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
requireRole('admin');
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/surat_helper.php';
require __DIR__ . '/includes/backup_helper.php';

$menuAktif = 'pengaturan';
$pdo       = getDbConnection();
$csrfToken = suratCsrfToken();
$adminId   = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;

// Proses POST: tambah, edit, hapus pengguna
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = (string) ($_POST['aksi'] ?? '');

    if (!suratVerifyCsrf($_POST['csrf_token'] ?? null)) {
        $_SESSION['flash_peng_error'] = 'Sesi formulir tidak valid. Silakan muat ulang halaman.';
    } elseif ($aksi === 'backup_db') {
        $sqlDump  = backupGenerateSql($pdo, DB_NAME);
        $fileName = 'backup-sip-unma-' . date('Ymd_His') . '.sql';
        suratCatatLog($pdo, 'backup_restore', null, 'backup', null, 'Melakukan backup database ' . $fileName, $adminId);

        header('Content-Type: application/sql; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . strlen($sqlDump));
        echo $sqlDump;
        exit;
    } elseif ($aksi === 'restore_db') {
        if (empty($_FILES['sql_file']) || $_FILES['sql_file']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_peng_error'] = 'Silakan pilih file backup .sql yang valid.';
        } else {
            $ext = strtolower(pathinfo((string) $_FILES['sql_file']['name'], PATHINFO_EXTENSION));
            if ($ext !== 'sql') {
                $_SESSION['flash_peng_error'] = 'File restore harus berformat .sql.';
            } elseif ((int) $_FILES['sql_file']['size'] > 20 * 1024 * 1024) {
                $_SESSION['flash_peng_error'] = 'Ukuran file SQL melebihi batas maksimal 20 MB.';
            } else {
                $content = file_get_contents((string) $_FILES['sql_file']['tmp_name']);
                $result  = backupRestoreSql($pdo, $content === false ? '' : $content);
                if ($result['ok']) {
                    suratCatatLog($pdo, 'backup_restore', null, 'restore', null, 'Restore database berhasil (' . $result['count'] . ' perintah)', $adminId);
                    $_SESSION['flash_peng'] = 'Restore database berhasil dijalankan (' . $result['count'] . ' perintah SQL).';
                } else {
                    $_SESSION['flash_peng_error'] = $result['error'];
                }
            }
        }
    } elseif ($aksi === 'hapus_user') {
        $idRaw  = (string) ($_POST['id_user'] ?? '');
        $idUser = ctype_digit($idRaw) ? (int) $idRaw : 0;

        if ($idUser === $adminId) {
            $_SESSION['flash_peng_error'] = 'Tidak dapat menghapus akun yang sedang digunakan.';
        } elseif ($idUser > 0) {
            $stmtGet = $pdo->prepare('SELECT username FROM tbl_user WHERE id_user = ? LIMIT 1');
            $stmtGet->execute([$idUser]);
            $row = $stmtGet->fetch();

            if ($row) {
                $pdo->prepare('DELETE FROM tbl_user WHERE id_user = ?')->execute([$idUser]);
                suratCatatLog($pdo, 'backup_restore', $idUser, 'delete_user', null, 'Menghapus pengguna ' . $row['username'], $adminId);
                $_SESSION['flash_peng'] = 'Pengguna berhasil dihapus.';
            }
        }
    } elseif ($aksi === 'tambah_user' || $aksi === 'edit_user') {
        $idRaw    = (string) ($_POST['id_user'] ?? '');
        $idUser   = ctype_digit($idRaw) ? (int) $idRaw : 0;
        $username = trim((string) ($_POST['username'] ?? ''));
        $namaU    = trim((string) ($_POST['nama'] ?? ''));
        $nip      = trim((string) ($_POST['nip'] ?? ''));
        $jabatanU = trim((string) ($_POST['jabatan_unit'] ?? ''));
        $role     = (($_POST['role'] ?? 'petugas') === 'admin') ? 'admin' : 'petugas';
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $password = (string) ($_POST['password'] ?? '');

        if ($username === '' || $namaU === '') {
            $_SESSION['flash_peng_error'] = 'Username dan Nama lengkap wajib diisi.';
        } elseif ($aksi === 'tambah_user' && strlen($password) < 6) {
            $_SESSION['flash_peng_error'] = 'Kata sandi pengguna baru minimal 6 karakter.';
        } else {
            try {
                if ($aksi === 'tambah_user') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare(
                        'INSERT INTO tbl_user (username, password, nama, nip, jabatan_unit, role, is_active)
                         VALUES (?, ?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([
                        $username,
                        $hash,
                        $namaU,
                        $nip !== '' ? $nip : null,
                        $jabatanU !== '' ? $jabatanU : null,
                        $role,
                        $isActive,
                    ]);
                    $_SESSION['flash_peng'] = 'Pengguna baru berhasil ditambahkan.';
                } else {
                    if ($password !== '') {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare(
                            'UPDATE tbl_user
                             SET username = ?, password = ?, nama = ?, nip = ?, jabatan_unit = ?, role = ?, is_active = ?
                             WHERE id_user = ?'
                        );
                        $stmt->execute([
                            $username,
                            $hash,
                            $namaU,
                            $nip !== '' ? $nip : null,
                            $jabatanU !== '' ? $jabatanU : null,
                            $role,
                            $isActive,
                            $idUser,
                        ]);
                    } else {
                        $stmt = $pdo->prepare(
                            'UPDATE tbl_user
                             SET username = ?, nama = ?, nip = ?, jabatan_unit = ?, role = ?, is_active = ?
                             WHERE id_user = ?'
                        );
                        $stmt->execute([
                            $username,
                            $namaU,
                            $nip !== '' ? $nip : null,
                            $jabatanU !== '' ? $jabatanU : null,
                            $role,
                            $isActive,
                            $idUser,
                        ]);
                    }
                    $_SESSION['flash_peng'] = 'Data pengguna berhasil diperbarui.';
                }
            } catch (PDOException $e) {
                $_SESSION['flash_peng_error'] = 'Username sudah digunakan atau data tidak valid.';
            }
        }
    }

    header('Location: pengaturan.php');
    exit;
}

// Flash messages
$flashSukses = $_SESSION['flash_peng'] ?? null;
$flashError  = $_SESSION['flash_peng_error'] ?? null;
unset($_SESSION['flash_peng'], $_SESSION['flash_peng_error']);

// Mode edit
$editUser = null;
if (isset($_GET['edit']) && ctype_digit((string) $_GET['edit'])) {
    $stmtEdit = $pdo->prepare(
        'SELECT id_user, username, nama, nip, jabatan_unit, role, is_active
         FROM tbl_user WHERE id_user = ? LIMIT 1'
    );
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editUser = $stmtEdit->fetch() ?: null;
}

// Daftar pengguna dari database
$daftarUsers = $pdo->query(
    'SELECT id_user, username, nama, nip, jabatan_unit, role, is_active
     FROM tbl_user
     ORDER BY id_user ASC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan — Universitas Majalengka</title>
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
            Pengaturan Sistem
          </h1>
          <p class="page-desc">
            Manajemen akun pengguna, hak akses peran, serta pencadangan dan pemulihan basis data.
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

      <!-- Tab Pengaturan -->
      <div role="tablist" aria-label="Menu Pengaturan" class="settings-tabs">
        <button id="tab-pengguna"
                role="tab"
                type="button"
                aria-selected="true"
                aria-controls="panel-pengguna"
                data-tab-target="panel-pengguna"
                class="settings-tab-active">
          <span class="material-symbols-outlined icon-md" aria-hidden="true">manage_accounts</span>
          <span>Manajemen Pengguna</span>
        </button>

        <button id="tab-backup"
                role="tab"
                type="button"
                aria-selected="false"
                aria-controls="panel-backup"
                data-tab-target="panel-backup"
                class="settings-tab">
          <span class="material-symbols-outlined icon-md" aria-hidden="true">cloud_download</span>
          <span>Backup Database</span>
        </button>

        <button id="tab-restore"
                role="tab"
                type="button"
                aria-selected="false"
                aria-controls="panel-restore"
                data-tab-target="panel-restore"
                class="settings-tab">
          <span class="material-symbols-outlined icon-md"
                aria-hidden="true">settings_backup_restore</span>
          <span>Restore Database</span>
        </button>
      </div>

      <!-- Panel 1: Manajemen Pengguna -->
      <section id="panel-pengguna" role="tabpanel" aria-labelledby="tab-pengguna" class="panel">
        <!-- Form Tambah / Edit Pengguna -->
        <div id="user-form-panel" class="form-panel<?= $editUser ? '' : ' hidden' ?>" style="margin-bottom:20px;">
          <form action="pengaturan.php" method="POST" class="form-lg">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="aksi" value="<?= $editUser ? 'edit_user' : 'tambah_user' ?>">
            <?php if ($editUser): ?>
              <input type="hidden" name="id_user" value="<?= (int) $editUser['id_user'] ?>">
            <?php endif; ?>

            <h3 class="section-title"><?= $editUser ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?></h3>

            <div class="form-grid-md">
              <div class="stack-xs">
                <label for="u-username" class="field-label">Username</label>
                <input id="u-username" name="username" type="text" value="<?= e((string) ($editUser['username'] ?? '')) ?>" required class="field-input-mono">
              </div>

              <div class="stack-xs">
                <label for="u-nama" class="field-label">Nama Lengkap</label>
                <input id="u-nama" name="nama" type="text" value="<?= e((string) ($editUser['nama'] ?? '')) ?>" required class="field-input">
              </div>

              <div class="stack-xs">
                <label for="u-nip" class="field-label">NIP / ID Pegawai</label>
                <input id="u-nip" name="nip" type="text" value="<?= e((string) ($editUser['nip'] ?? '')) ?>" class="field-input-mono">
              </div>

              <div class="stack-xs">
                <label for="u-jabatan" class="field-label">Jabatan / Unit</label>
                <input id="u-jabatan" name="jabatan_unit" type="text" value="<?= e((string) ($editUser['jabatan_unit'] ?? '')) ?>" class="field-input">
              </div>

              <div class="stack-xs">
                <label for="u-role" class="field-label">Peran (Role)</label>
                <select id="u-role" name="role" class="field-select">
                  <option value="petugas"<?= (($editUser['role'] ?? 'petugas') === 'petugas') ? ' selected' : '' ?>>Petugas</option>
                  <option value="admin"<?= (($editUser['role'] ?? '') === 'admin') ? ' selected' : '' ?>>Admin</option>
                </select>
              </div>

              <div class="stack-xs">
                <label for="u-password" class="field-label">Kata Sandi<?= $editUser ? ' (kosongkan jika tidak diganti)' : '' ?></label>
                <input id="u-password" name="password" type="password"<?= $editUser ? '' : ' required' ?> class="field-input">
              </div>
            </div>

            <label class="inline-row" style="gap:8px;font-size:14px;">
              <input type="checkbox" name="is_active" value="1"<?= (!isset($editUser) || (int) $editUser['is_active'] === 1) ? ' checked' : '' ?>>
              <span>Akun aktif</span>
            </label>

            <div class="form-footer">
              <?php if ($editUser): ?>
                <a href="pengaturan.php" class="btn-cancel"><span>Batal</span></a>
              <?php else: ?>
                <button type="button" id="btn-batal-user" class="btn-cancel"><span>Batal</span></button>
              <?php endif; ?>
              <button type="submit" class="btn-submit">
                <span class="material-symbols-outlined icon-md" aria-hidden="true">save</span>
                <span><?= $editUser ? 'Simpan Perubahan' : 'Simpan Pengguna' ?></span>
              </button>
            </div>
          </form>
        </div>

        <div class="section-bar">
          <div class="stack-xs">
            <h2 class="section-title">
              Daftar Pengguna Sistem
            </h2>
            <p class="page-desc">
              Kelola hak akses staf administrasi, operator persuratan, dan pimpinan unit.
            </p>
          </div>

          <div class="toolbar__actions">
            <div class="search-box">
              <label for="cari-pengguna" class="sr-only">Cari pengguna</label>
              <span class="material-symbols-outlined filter-search__icon"
                    aria-hidden="true">search</span>
              <input id="cari-pengguna"
                     type="search"
                     placeholder="Cari nama atau NIP..."
                     class="search-box__input">
            </div>

            <button id="btn-tambah-pengguna" type="button" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">person_add</span>
              <span>Tambah Pengguna</span>
            </button>
          </div>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="wide-table__th-first"><span>No</span></th>
                <th class="wide-table__th"><span>Nama Lengkap</span></th>
                <th class="wide-table__th"><span>NIP / ID Pegawai</span></th>
                <th class="wide-table__th"><span>Peran</span></th>
                <th class="wide-table__th"><span>Status</span></th>
                <th class="wide-table__th-last"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <?php $no = 1; foreach ($daftarUsers as $u): ?>
                <?php
                  $search = strtolower($u['nama'] . ' ' . $u['username'] . ' ' . ($u['nip'] ?? '') . ' ' . ($u['jabatan_unit'] ?? ''));
                ?>
                <tr data-user-row data-search="<?= e($search) ?>">
                  <td class="wide-table__no"><span><?= $no++ ?></span></td>
                  <td class="wide-table__td-label">
                    <div class="stack-xs">
                      <span><?= e((string) $u['nama']) ?></span>
                      <span class="user-chip__role"><?= e((string) $u['username']) ?></span>
                    </div>
                  </td>
                  <td class="wide-table__td-mono-muted"><span><?= e((string) ($u['nip'] ?: '-')) ?></span></td>
                  <td class="wide-table__td-body-muted"><span><?= e(ucfirst((string) $u['role'])) ?><?= !empty($u['jabatan_unit']) ? ' — ' . e((string) $u['jabatan_unit']) : '' ?></span></td>
                  <td class="wide-table__td">
                    <span class="role-badge"><span><?= (int) $u['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></span>
                  </td>
                  <td class="wide-table__td-actions">
                    <div class="row-actions">
                      <a href="pengaturan.php?edit=<?= (int) $u['id_user'] ?>" class="action-edit">
                        <span class="material-symbols-outlined icon-md" aria-hidden="true">edit</span>
                        <span>Edit</span>
                      </a>
                      <?php if ((int) $u['id_user'] !== $adminId): ?>
                        <form method="POST" action="pengaturan.php" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');" style="display:inline;">
                          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                          <input type="hidden" name="aksi" value="hapus_user">
                          <input type="hidden" name="id_user" value="<?= (int) $u['id_user'] ?>">
                          <button type="submit" class="action-delete">
                            <span class="material-symbols-outlined icon-md" aria-hidden="true">delete</span>
                            <span>Hapus</span>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr id="user-empty-row" class="<?= count($daftarUsers) === 0 ? '' : 'hidden' ?>">
                <td colspan="6" class="data-table__empty">
                  <span>Tidak ada pengguna yang sesuai dengan pencarian.</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Panel 2: Backup Database -->
      <section id="panel-backup" role="tabpanel" aria-labelledby="tab-backup" class="panel hidden">
        <div class="section-bar">
          <div class="stack-xs">
            <h2 class="section-title">Backup Database</h2>
            <p class="page-desc">
              Unduh seluruh struktur dan data basis data <code><?= e(DB_NAME) ?></code> dalam format <code>.sql</code> untuk penyimpanan cadangan lokal.
            </p>
          </div>
          <form method="POST" action="pengaturan.php">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="aksi" value="backup_db">
            <button type="submit" class="btn">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">cloud_download</span>
              <span>Unduh Backup (.sql)</span>
            </button>
          </form>
        </div>
      </section>

      <!-- Panel 3: Restore Database -->
      <section id="panel-restore" role="tabpanel" aria-labelledby="tab-restore" class="panel hidden">
        <div class="section-bar">
          <div class="stack-xs">
            <h2 class="section-title">Restore Database</h2>
            <p class="page-desc">
              Unggah file backup <code>.sql</code> untuk memulihkan data. <strong>Perhatian:</strong> tindakan ini akan menimpa tabel yang ada.
            </p>
          </div>
        </div>
        <form method="POST" action="pengaturan.php" enctype="multipart/form-data" onsubmit="return confirm('Yakin ingin memulihkan database dari file SQL ini? Data saat ini dapat tertimpa.');" class="form-lg" style="margin-top:16px;">
          <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
          <input type="hidden" name="aksi" value="restore_db">
          <div class="stack-xs">
            <label for="sql_file" class="field-label">Pilih File Backup (.sql, maks. 20 MB)</label>
            <input id="sql_file" name="sql_file" type="file" accept=".sql" required class="field-file">
          </div>
          <div class="form-footer">
            <button type="submit" class="btn-danger">
              <span class="material-symbols-outlined icon-md" aria-hidden="true">settings_backup_restore</span>
              <span>Jalankan Restore</span>
            </button>
          </div>
        </form>
      </section>
    </main>

  </div>

  <script src="assets/js/pengaturan.js"></script>
  <script>
    (function () {
      var panel = document.getElementById('user-form-panel');
      var btnTambah = document.getElementById('btn-tambah-pengguna');
      var btnBatal = document.getElementById('btn-batal-user');
      if (btnTambah && panel) {
        btnTambah.addEventListener('click', function () {
          panel.classList.remove('hidden');
          var input = document.getElementById('u-username');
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
