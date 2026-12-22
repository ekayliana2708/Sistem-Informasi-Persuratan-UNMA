-- Database: `sip-unma`
-- Target: MySQL 8.x / MariaDB kompatibel
-- Charset: utf8mb4 seragam di seluruh tabel

SET NAMES utf8mb4;
SET time_zone = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;

CREATE DATABASE IF NOT EXISTS `sip-unma`
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;
USE `sip-unma`;

-- --------------------------------------------------------
-- 1. Tabel Pengguna & Hak Akses (`tbl_user`)
--    Role hanya 2: admin & petugas
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user` (
  `id_user` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'Simpan hash modern (bcrypt/argon2)',
  `nama` VARCHAR(100) NOT NULL,
  `nip` VARCHAR(30) DEFAULT NULL,
  `telepon` VARCHAR(30) DEFAULT NULL,
  `jabatan_unit` VARCHAR(100) DEFAULT NULL COMMENT 'Contoh: Staf TU, Operator Persuratan',
  `role` ENUM('admin', 'petugas') NOT NULL DEFAULT 'petugas' COMMENT 'admin: penuh (termasuk kelola user & backup/restore); petugas: manajemen persuratan saja',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `reset_token` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uq_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_user` (`id_user`, `username`, `email`, `password`, `nama`, `nip`, `jabatan_unit`, `role`, `is_active`) VALUES
(1, 'admin', 'admin.tu@unma.ac.id', '$2y$10$cojAla7JU1rhkp/T5Un86.EfVOqOGk8nnB0bfVpXCKlJq3pw69eRK', 'Administrator TU', '102222373', 'Bagian Tata Usaha', 'admin', 1),
(2, 'petugas', 'petugas.tu@unma.ac.id', '$2y$10$qhPH24IRBhZ9j0IJK/vLROB.etbzupAWHM.ndkPx7dKz5H3TjdqHi', 'Petugas Persuratan', '2303498942', 'Bagian Tata Usaha', 'petugas', 1);

-- --------------------------------------------------------
-- 2. Tabel Master Klasifikasi Surat (`tbl_klasifikasi`)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_klasifikasi`;
CREATE TABLE `tbl_klasifikasi` (
  `id_klasifikasi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(255) NOT NULL,
  `uraian` TEXT DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_klasifikasi`),
  UNIQUE KEY `uq_klasifikasi_kode` (`kode`),
  KEY `idx_klasifikasi_user` (`id_user`),
  CONSTRAINT `fk_klasifikasi_user` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_klasifikasi` (`id_klasifikasi`, `kode`, `nama`, `uraian`, `id_user`) VALUES
(1, 'AKD', 'Akademik & Kemahasiswaan', 'Surat menyangkut perkuliahan, beasiswa, yudisium, dan kegiatan mahasiswa', 1),
(2, 'UMM', 'Umum & Administrasi', 'Surat pengantar, permohonan, undangan, dan administrasi umum', 1),
(3, 'KEU', 'Keuangan & Sarana', 'Pengajuan anggaran, bantuan/donasi, dan perlengkapan', 1);

-- --------------------------------------------------------
-- 3. Tabel Pengaturan Aplikasi (`tbl_sett`)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_sett`;
CREATE TABLE `tbl_sett` (
  `id_sett` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `surat_masuk` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `surat_keluar` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `referensi` TINYINT UNSIGNED NOT NULL DEFAULT 10,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_sett`),
  KEY `idx_sett_user` (`id_user`),
  CONSTRAINT `fk_sett_user` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_sett` (`id_sett`, `surat_masuk`, `surat_keluar`, `referensi`, `id_user`) VALUES
(1, 10, 10, 10, 1);

-- --------------------------------------------------------
-- 4. Tabel Surat Masuk (`tbl_surat_masuk`)
--    no_agenda akan terisi otomatis = COALESCE(MAX(no_agenda), 0) + 1
--    bila tidak diisi (NULL atau 0) saat INSERT.
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_surat_masuk`;
CREATE TABLE `tbl_surat_masuk` (
  `id_surat_masuk` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_agenda` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Auto MAX(no_agenda)+1 via trigger saat NULL/0',
  `no_surat` VARCHAR(100) NOT NULL,
  `id_klasifikasi` INT UNSIGNED DEFAULT NULL,
  `asal_surat` VARCHAR(255) NOT NULL,
  `perihal` VARCHAR(255) DEFAULT NULL,
  `isi` MEDIUMTEXT NOT NULL,
  `tgl_surat` DATE NOT NULL,
  `tgl_diterima` DATE NOT NULL,
  `file_lampiran` VARCHAR(255) DEFAULT NULL COMMENT 'Nama file PDF/lampiran surat masuk',
  `status_surat` ENUM('diterima', 'didisposisikan', 'diproses', 'selesai', 'diarsipkan') NOT NULL DEFAULT 'diterima',
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_surat_masuk`),
  KEY `idx_sm_no_agenda` (`no_agenda`),
  KEY `idx_sm_tgl_diterima` (`tgl_diterima`),
  KEY `idx_sm_no_surat` (`no_surat`),
  KEY `idx_sm_klasifikasi` (`id_klasifikasi`),
  KEY `idx_sm_user` (`id_user`),
  CONSTRAINT `fk_sm_klasifikasi` FOREIGN KEY (`id_klasifikasi`)
    REFERENCES `tbl_klasifikasi` (`id_klasifikasi`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sm_user` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Tabel Disposisi Surat Masuk (`tbl_disposisi`)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_disposisi`;
CREATE TABLE `tbl_disposisi` (
  `id_disposisi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_surat_masuk` INT UNSIGNED NOT NULL,
  `tujuan` VARCHAR(255) NOT NULL COMMENT 'Unit/bagian/jabatan penerima disposisi',
  `id_penerima_user` INT UNSIGNED DEFAULT NULL COMMENT 'Opsional jika penerima memiliki akun di sistem',
  `isi_disposisi` MEDIUMTEXT NOT NULL,
  `sifat` ENUM('Biasa', 'Penting', 'Segera', 'Rahasia') NOT NULL DEFAULT 'Biasa',
  `batas_waktu` DATE DEFAULT NULL,
  `status_tindak_lanjut` ENUM('belum_dibaca', 'dibaca', 'sedang_diproses', 'selesai') NOT NULL DEFAULT 'belum_dibaca',
  `catatan_tindak_lanjut` VARCHAR(255) DEFAULT NULL,
  `tgl_selesai` DATE DEFAULT NULL,
  `catatan` VARCHAR(255) DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL COMMENT 'Penginput/pemberi catatan disposisi',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_disposisi`),
  KEY `idx_disp_surat_masuk` (`id_surat_masuk`),
  KEY `idx_disp_penerima` (`id_penerima_user`),
  KEY `idx_disp_status` (`status_tindak_lanjut`),
  KEY `idx_disp_user` (`id_user`),
  CONSTRAINT `fk_disp_surat_masuk` FOREIGN KEY (`id_surat_masuk`)
    REFERENCES `tbl_surat_masuk` (`id_surat_masuk`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_disp_penerima` FOREIGN KEY (`id_penerima_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_disp_user` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Tabel Surat Keluar (`tbl_surat_keluar`)
--    no_agenda akan terisi otomatis = COALESCE(MAX(no_agenda), 0) + 1
--    bila tidak diisi (NULL atau 0) saat INSERT.
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_surat_keluar`;
CREATE TABLE `tbl_surat_keluar` (
  `id_surat_keluar` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_agenda` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Auto MAX(no_agenda)+1 via trigger saat NULL/0',
  `no_surat` VARCHAR(100) NOT NULL,
  `id_klasifikasi` INT UNSIGNED DEFAULT NULL,
  `id_surat_masuk_balasan` INT UNSIGNED DEFAULT NULL COMMENT 'Opsional jika surat keluar membalas surat masuk tertentu',
  `tujuan` VARCHAR(255) NOT NULL,
  `perihal` VARCHAR(255) DEFAULT NULL,
  `isi` MEDIUMTEXT NOT NULL,
  `tgl_surat` DATE NOT NULL,
  `tgl_catat` DATE NOT NULL,
  `file_arsip` VARCHAR(255) DEFAULT NULL COMMENT 'Nama file PDF/arsip surat keluar',
  `status_keluar` ENUM('konsep', 'menunggu_persetujuan', 'disetujui', 'terkirim', 'diarsipkan') NOT NULL DEFAULT 'konsep',
  `catatan_arahan` VARCHAR(255) DEFAULT NULL COMMENT 'Catatan persetujuan/revisi/arahan pengiriman/distribusi',
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_surat_keluar`),
  KEY `idx_sk_no_agenda` (`no_agenda`),
  KEY `idx_sk_tgl_surat` (`tgl_surat`),
  KEY `idx_sk_no_surat` (`no_surat`),
  KEY `idx_sk_klasifikasi` (`id_klasifikasi`),
  KEY `idx_sk_balasan` (`id_surat_masuk_balasan`),
  KEY `idx_sk_status` (`status_keluar`),
  KEY `idx_sk_user` (`id_user`),
  CONSTRAINT `fk_sk_klasifikasi` FOREIGN KEY (`id_klasifikasi`)
    REFERENCES `tbl_klasifikasi` (`id_klasifikasi`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_balasan` FOREIGN KEY (`id_surat_masuk_balasan`)
    REFERENCES `tbl_surat_masuk` (`id_surat_masuk`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_sk_user` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Tabel Surat Keputusan / SK (`tbl_sk`)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_sk`;
CREATE TABLE `tbl_sk` (
  `id_sk` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_sk` VARCHAR(100) NOT NULL,
  `tgl_sk` DATE NOT NULL,
  `perihal` VARCHAR(255) NOT NULL,
  `sumber_sk` ENUM('Rektorat', 'Fakultas', 'Yayasan') NOT NULL,
  `file_sk` VARCHAR(255) DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_sk`),
  KEY `idx_sk_tgl` (`tgl_sk`),
  KEY `idx_sk_user` (`id_user`),
  CONSTRAINT `fk_sk_user_pencatat` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Tabel Riwayat / Log Aktivitas & Status (`tbl_log_persuratan`)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `tbl_log_persuratan`;
CREATE TABLE `tbl_log_persuratan` (
  `id_log` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `entitas` ENUM('surat_masuk', 'surat_keluar', 'disposisi', 'sk', 'klasifikasi', 'backup_restore') NOT NULL,
  `id_entitas` INT UNSIGNED DEFAULT NULL,
  `aksi` VARCHAR(100) NOT NULL COMMENT 'Contoh: create, update, delete, disposisi, ubah_status, backup, restore',
  `status_baru` VARCHAR(100) DEFAULT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `id_user` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `idx_log_entitas` (`entitas`, `id_entitas`),
  KEY `idx_log_user` (`id_user`),
  KEY `idx_log_created` (`created_at`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`id_user`)
    REFERENCES `tbl_user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Triggers: Nomor Agenda Otomatis (MAX + 1)
-- Jika data terakhir dihapus, insert berikutnya otomatis
-- menyesuaikan ke angka setelah no_agenda terbesar yang ada.
-- --------------------------------------------------------
DELIMITER $$

DROP TRIGGER IF EXISTS `trg_surat_masuk_auto_agenda`$$
CREATE TRIGGER `trg_surat_masuk_auto_agenda`
BEFORE INSERT ON `tbl_surat_masuk`
FOR EACH ROW
BEGIN
  IF NEW.`no_agenda` IS NULL OR NEW.`no_agenda` = 0 THEN
    SET NEW.`no_agenda` = COALESCE((SELECT MAX(`no_agenda`) FROM `tbl_surat_masuk`), 0) + 1;
  END IF;
END$$

DROP TRIGGER IF EXISTS `trg_surat_keluar_auto_agenda`$$
CREATE TRIGGER `trg_surat_keluar_auto_agenda`
BEFORE INSERT ON `tbl_surat_keluar`
FOR EACH ROW
BEGIN
  IF NEW.`no_agenda` IS NULL OR NEW.`no_agenda` = 0 THEN
    SET NEW.`no_agenda` = COALESCE((SELECT MAX(`no_agenda`) FROM `tbl_surat_keluar`), 0) + 1;
  END IF;
END$$

DELIMITER ;

COMMIT;
SET FOREIGN_KEY_CHECKS = 1;
