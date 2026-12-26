# Sistem Informasi Persuratan UNMA

Aplikasi web untuk membantu pengelolaan persuratan Universitas Majalengka, mencakup surat masuk, surat keluar, disposisi, surat keputusan (SK), klasifikasi, buku agenda, rekap, profil pengguna, dan pengaturan akun.

Aplikasi dibangun dengan PHP native dan MySQL/MariaDB tanpa framework. Antarmuka menggunakan HTML, CSS, dan JavaScript.

## Fitur Utama

- Autentikasi pengguna dengan session dan perlindungan CSRF.
- Hak akses **admin** dan **petugas**.
- Pencatatan surat masuk dan surat keluar.
- Unggah lampiran berformat PDF, JPG, JPEG, atau PNG dengan batas ukuran 5 MB.
- Pencatatan disposisi surat masuk beserta status tindak lanjut.
- Pengelolaan kumpulan Surat Keputusan (SK).
- Pengelolaan klasifikasi surat.
- Buku agenda dan rekapitulasi surat.
- Pencatatan log aktivitas persuratan.
- Nomor agenda otomatis untuk surat masuk dan surat keluar.
- Pengelolaan profil dan kata sandi pengguna.
- Pengelolaan akun pengguna khusus untuk admin.

## Teknologi

- PHP 8.1 atau lebih baru
- MySQL 8 atau MariaDB yang kompatibel
- PDO MySQL
- HTML5
- CSS3
- JavaScript
- Google Fonts dan Material Symbols

## Struktur Proyek

```text
.
├── assets/
│   ├── css/          # Gaya tampilan aplikasi
│   ├── img/          # Logo dan aset gambar
│   └── js/           # Interaksi JavaScript per halaman
├── config/
│   └── koneksi.php   # Konfigurasi dan koneksi PDO
├── database/
│   └── sip-unma.sql  # Schema, data awal, dan trigger database
├── includes/
│   ├── auth.php      # Middleware autentikasi dan helper session
│   ├── login_card.php
│   ├── sidebar.php
│   └── surat_helper.php
├── uploads/          # Lampiran surat yang diunggah
├── index.php         # Redirect ke halaman login
├── login.php
├── beranda.php
├── transaksi-surat.php
├── tambah-surat.php
├── edit-surat.php
├── disposisi.php
├── kumpulan-sk.php
├── buku-agenda.php
├── rekap-surat.php
├── klasifikasi.php
├── pengaturan.php
├── profil_staff.php
└── proses_login.php
```

## Persyaratan

- PHP 8.1+
- Ekstensi PHP `pdo_mysql`
- MySQL 8 atau MariaDB
- Web server Apache/Nginx atau PHP built-in server
- Folder `uploads/` harus dapat ditulis oleh web server

## Instalasi Lokal

### 1. Clone repository

```bash
git clone https://github.com/ekayliana2708/Sistem-Informasi-Persuratan-UNMA.git
cd Sistem-Informasi-Persuratan-UNMA
```

### 2. Siapkan database

Database dapat diimpor melalui phpMyAdmin atau MySQL CLI:

```bash
mysql -u root -p < database/sip-unma.sql
```

File SQL akan membuat database `sip-unma`, tabel, dua data pengguna awal, data klasifikasi awal, dan trigger nomor agenda.

### 3. Sesuaikan koneksi database

Buka `config/koneksi.php` dan sesuaikan nilai berikut jika lingkungan Anda berbeda:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'sip-unma');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
```

### 4. Siapkan folder upload

```bash
mkdir -p uploads/surat_masuk uploads/surat_keluar uploads/sk
chmod 755 uploads uploads/surat_masuk uploads/surat_keluar uploads/sk
```

Jika aplikasi dijalankan melalui Apache/XAMPP, pastikan Apache memiliki izin menulis folder `uploads`.

### 5. Jalankan aplikasi

#### Menggunakan PHP built-in server

```bash
php -S 127.0.0.1:8000
```

Buka `http://127.0.0.1:8000`.

#### Menggunakan XAMPP

Letakkan project di folder `htdocs`, jalankan Apache dan MySQL, lalu buka URL sesuai lokasi folder, misalnya:

```text
http://localhost/Sistem-Informasi-Persuratan-UNMA/
```

## Akun Awal

Database menyediakan dua akun awal:

| Username | Peran | Hak Akses |
| --- | --- | --- |
| `admin` | Admin | Mengelola seluruh modul, termasuk pengguna dan pengaturan |
| `petugas` | Petugas | Mengelola persuratan, disposisi, agenda, dan rekap |

Kata sandi akun awal disimpan sebagai hash dalam `database/sip-unma.sql`. Gunakan kata sandi yang sudah ditentukan oleh administrator proyek atau ubah kata sandi melalui fitur **Profil** setelah berhasil login.

Untuk pertama kali menjalankan aplikasi secara lokal, gunakan akun yang diberikan oleh pengelola repository atau buat akun baru melalui halaman Pengaturan dengan login sebagai admin.

## Konfigurasi Web Server

- Pastikan session PHP aktif.
- Pastikan ekstensi `pdo_mysql` aktif.
- Pastikan folder `uploads/` dapat ditulis.
- Pastikan PHP mendukung `password_hash()` dan `password_verify()`.
- Gunakan HTTPS pada lingkungan produksi.

## Alur Pengguna

1. Pengguna masuk melalui halaman login.
2. Sistem memvalidasi token CSRF dan kredensial.
3. Session pengguna disimpan berdasarkan role.
4. Admin dapat mengakses menu Pengaturan.
5. Petugas dapat mengelola modul persuratan.
6. Surat dan perubahan status dicatat ke database beserta log aktivitas.
7. Pengguna dapat keluar melalui menu Keluar Sesi.

## Keamanan

- Query database menggunakan prepared statement PDO.
- Kata sandi pengguna disimpan menggunakan hash PHP.
- Form dilindungi dengan token CSRF.
- Session diperbarui setelah login untuk mengurangi risiko session fixation.
- Halaman dilindungi middleware autentikasi.
- Akses halaman pengaturan dibatasi untuk role admin.
- Output dinamis yang ditampilkan ke HTML menggunakan escaping.

## Pengembangan

Tidak ada package manager atau proses build yang diperlukan. Jalankan PHP dan MySQL, lalu buka aplikasi melalui web server.

Periksa konfigurasi dan sintaks PHP sebelum commit:

```bash
find . -name "*.php" -print0 | xargs -0 -n1 php -l
```

## Lisensi

Lisensi belum ditambahkan pada repository ini. Tambahkan file `LICENSE` sebelum mendistribusikan atau menggunakan proyek secara luas.
