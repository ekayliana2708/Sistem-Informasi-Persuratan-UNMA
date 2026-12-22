<?php
declare(strict_types=1);
require __DIR__ . '/includes/auth.php';
requireRole('admin');

$menuAktif = 'pengaturan';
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
            Pengaturan
          </h1>
          <p class="page-desc">
            Pengelolaan akun pengguna, pencadangan basis data, dan pemulihan sistem Tata Persuratan.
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

      <!-- Tab Pengaturan -->
      <div role="tablist" aria-label="Menu Pengaturan Sistem" class="settings-tabs">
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
              <tr data-user-row
                  data-search="siti rahmawati 198904122015032001 staf administrasi umum">
                <td class="wide-table__no"><span>1</span></td>
                <td class="wide-table__td-label"><span>Siti Rahmawati</span></td>
                <td class="wide-table__td-mono-muted"><span>198904122015032001</span></td>
                <td class="wide-table__td-body-muted"><span>Staf Administrasi Umum</span></td>
                <td class="wide-table__td">
                  <span class="role-badge"><span>Aktif</span></span>
                </td>
                <td class="wide-table__td-actions">
                  <div class="pager">
                    <button type="button" class="action-soft-edit">
                      <span class="material-symbols-outlined icon-sm" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-soft-delete">
                      <span class="material-symbols-outlined icon-sm"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-user-row
                  data-search="ahmad fauzi 197805192005011004 kepala biro administrasi">
                <td class="wide-table__no"><span>2</span></td>
                <td class="wide-table__td-label"><span>Dr. H. Ahmad Fauzi, M.Pd.</span></td>
                <td class="wide-table__td-mono-muted"><span>197805192005011004</span></td>
                <td class="wide-table__td-body-muted"><span>Kepala Biro Administrasi</span></td>
                <td class="wide-table__td">
                  <span class="role-badge"><span>Aktif</span></span>
                </td>
                <td class="wide-table__td-actions">
                  <div class="pager">
                    <button type="button" class="action-soft-edit">
                      <span class="material-symbols-outlined icon-sm" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-soft-delete">
                      <span class="material-symbols-outlined icon-sm"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-user-row data-search="rina marlina 199208142019032009 operator persuratan">
                <td class="wide-table__no"><span>3</span></td>
                <td class="wide-table__td-label"><span>Rina Marlina, S.Kom.</span></td>
                <td class="wide-table__td-mono-muted"><span>199208142019032009</span></td>
                <td class="wide-table__td-body-muted"><span>Operator Persuratan</span></td>
                <td class="wide-table__td">
                  <span class="role-badge"><span>Aktif</span></span>
                </td>
                <td class="wide-table__td-actions">
                  <div class="pager">
                    <button type="button" class="action-soft-edit">
                      <span class="material-symbols-outlined icon-sm" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-soft-delete">
                      <span class="material-symbols-outlined icon-sm"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr data-user-row data-search="budi santoso 198511032012121002 arsiparis unit">
                <td class="wide-table__no"><span>4</span></td>
                <td class="wide-table__td-label"><span>Budi Santoso, S.E.</span></td>
                <td class="wide-table__td-mono-muted"><span>198511032012121002</span></td>
                <td class="wide-table__td-body-muted"><span>Arsiparis Unit</span></td>
                <td class="wide-table__td">
                  <span class="badge badge--selesai"><span>Nonaktif</span></span>
                </td>
                <td class="wide-table__td-actions">
                  <div class="pager">
                    <button type="button" class="action-soft-edit">
                      <span class="material-symbols-outlined icon-sm" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </button>
                    <button type="button" class="action-soft-delete">
                      <span class="material-symbols-outlined icon-sm"
                            aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                  </div>
                </td>
              </tr>
              <tr id="user-empty-row" class="hidden">
                <td colspan="6" class="data-table__empty">
                  <span>Pengguna tidak ditemukan.</span>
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
            <h2 class="section-title">
              Pencadangan Basis Data (Backup)
            </h2>
            <p class="page-desc">
              Buat salinan cadangan seluruh data surat masuk, surat keluar, SK, dan klasifikasi dalam format SQL.
            </p>
          </div>

          <button id="btn-buat-backup" type="button" class="btn">
            <span class="material-symbols-outlined icon-md" aria-hidden="true">cloud_download</span>
            <span>Unduh Backup (.sql)</span>
          </button>
        </div>

        <div class="form-grid-md">
          <div class="info-note">
            <span class="user-chip__role">Backup Terakhir</span>
            <span class="text-mono">18 Desember 2026, 06:00 WIB</span>
          </div>
          <div class="info-note">
            <span class="user-chip__role">Ukuran Basis Data</span>
            <span class="text-mono">42,8 MB (simsurat_unma_prod)</span>
          </div>
        </div>

        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr class="data-table__head">
                <th class="wide-table__th-first"><span>Tanggal Backup</span></th>
                <th class="wide-table__th"><span>Nama Berkas</span></th>
                <th class="wide-table__th"><span>Ukuran</span></th>
                <th class="wide-table__th-last"><span>Aksi</span></th>
              </tr>
            </thead>
            <tbody class="data-table__body">
              <tr>
                <td class="wide-table__td-mono-muted-first"><span>18 Des 2026, 06:00</span></td>
                <td class="wide-table__td-mono"><span>backup_unma_20261218.sql</span></td>
                <td class="wide-table__td-mono-muted"><span>42,8 MB</span></td>
                <td class="wide-table__td-actions">
                  <button type="button" class="action-soft-edit">
                    <span class="material-symbols-outlined icon-sm"
                          aria-hidden="true">download</span>
                    <span>Unduh</span>
                  </button>
                </td>
              </tr>
              <tr>
                <td class="wide-table__td-mono-muted-first"><span>11 Des 2026, 06:00</span></td>
                <td class="wide-table__td-mono"><span>backup_unma_20261211.sql</span></td>
                <td class="wide-table__td-mono-muted"><span>41,5 MB</span></td>
                <td class="wide-table__td-actions">
                  <button type="button" class="action-soft-edit">
                    <span class="material-symbols-outlined icon-sm"
                          aria-hidden="true">download</span>
                    <span>Unduh</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Panel 3: Restore Database -->
      <section id="panel-restore"
               role="tabpanel"
               aria-labelledby="tab-restore"
               class="panel hidden">
        <div class="panel__head">
          <h2 class="section-title">
            Pemulihan Basis Data (Restore)
          </h2>
          <p class="page-desc">
            Unggah berkas cadangan (.sql atau .zip) untuk memulihkan data sistem ke kondisi sebelumnya.
          </p>
        </div>

        <div class="alert-danger">
          <span class="material-symbols-outlined alert-danger__icon"
                aria-hidden="true">warning</span>
          <p class="alert-danger__text">
            Proses restore akan menimpa seluruh data persuratan yang aktif saat ini. Pastikan Anda telah mengunduh backup terbaru sebelum melanjutkan.
          </p>
        </div>

        <form id="restore-form" class="form-md">
          <div class="form-grid-end">
            <div class="stack-xs">
              <label for="restore-file"
                     class="field-label">Pilih Berkas Cadangan Database (.sql / .zip)</label>
              <input id="restore-file"
                     type="file"
                     accept=".sql,.zip"
                     required
                     class="field-file-dashed">
            </div>

            <div class="stack-xs">
              <label for="restore-password" class="field-label">Konfirmasi Kata Sandi</label>
              <input id="restore-password"
                     type="password"
                     placeholder="Masukkan kata sandi akun..."
                     required
                     class="field-input">
            </div>
          </div>

          <div class="form-actions-end">
            <button id="btn-restore-db" type="submit" class="btn-danger-lg">
              <span class="material-symbols-outlined icon-md"
                    aria-hidden="true">settings_backup_restore</span>
              <span>Pulihkan Database</span>
            </button>
          </div>
        </form>
      </section>
    </main>

  </div>

  <script src="assets/js/pengaturan.js"></script>
</body>
</html>
