<?php
/**
 * Sidebar navigasi utama (dipakai semua halaman portal).
 * Halaman pemanggil mengisi $menuAktif sebelum memanggil file ini, contoh: $menuAktif = 'transaksi';
 */
$menuAktif = $menuAktif ?? '';
$menu = [
    ['beranda',     'beranda.php',         'dashboard',             'Beranda'],
    ['transaksi',   'transaksi-surat.php', 'mail',                  'Transaksi Surat'],
    ['sk',          'kumpulan-sk.php',     'gavel',                 'Kumpulan SK'],
    ['disposisi',   'disposisi.php',       'assignment_turned_in',  'Disposisi'],
    ['agenda',      'buku-agenda.php',     'menu_book',             'Buku Agenda'],
    ['rekap',       'rekap-surat.php',     'summarize',             'Rekap Surat'],
    ['klasifikasi', 'klasifikasi.php',     'category',              'Klasifikasi'],
    ['log',         'log-aktivitas.php',   'history',               'Log Aktivitas'],
];
if (($_SESSION['role'] ?? '') === 'admin') {
    $menu[] = ['pengaturan', 'pengaturan.php', 'settings', 'Pengaturan'];
}
?>
<aside class="sidebar">
  <div class="sidebar__top">
    <!-- Identitas Institusi -->
    <div class="brand">
      <img src="assets/img/logo-unma.png" alt="Logo Universitas Majalengka" class="brand-logo">
      <div class="brand-text">
        <span class="brand-name">UNIVERSITAS MAJALENGKA</span>
        <span class="brand-sub">Tata Persuratan</span>
      </div>
    </div>

    <!-- Menu Navigasi -->
    <nav aria-label="Navigasi Utama" class="nav">
      <?php foreach ($menu as [$kunci, $url, $ikon, $label]): $aktif = $menuAktif === $kunci; ?>
        <a href="<?= e($url) ?>"<?= $aktif ? ' aria-current="page"' : '' ?>
           class="<?= $aktif ? 'nav__link nav__link--active' : 'nav__link' ?>">
          <span class="material-symbols-outlined icon-lg"
                aria-hidden="true"><?= e($ikon) ?></span>
          <span><?= e($label) ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
  </div>

  <!-- Keluar -->
  <div class="sidebar__foot">
    <a href="logout.php" class="nav__link">
      <span class="material-symbols-outlined icon-lg" aria-hidden="true">logout</span>
      <span>Keluar Sesi</span>
    </a>
    <span class="version">UNMA-SIMSURAT v2.4</span>
  </div>
</aside>
