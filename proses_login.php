<?php
/**
 * proses_login.php
 * Memproses autentikasi pengguna dari form login.
 */

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

/**
 * Simpan pesan error ke session dan arahkan kembali ke halaman login.
 */
function failLogin(string $message): never
{
    $_SESSION['login_error'] = $message;
    header('Location: login.php');
    exit;
}

// Validasi token CSRF
$csrfPost    = $_POST['csrf_token'] ?? '';
$csrfSession = $_SESSION['csrf_token'] ?? '';
if ($csrfSession === '' || !hash_equals($csrfSession, $csrfPost)) {
    failLogin('Sesi tidak valid. Silakan muat ulang halaman dan coba lagi.');
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    failLogin('Username dan kata sandi wajib diisi.');
}

require_once __DIR__ . '/config/koneksi.php';

try {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'SELECT id_user, username, password, nama, jabatan_unit, role, is_active
         FROM tbl_user
         WHERE username = :username
         LIMIT 1'
    );
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    failLogin('Terjadi kesalahan koneksi database. Hubungi administrator.');
}

if (!$user || !password_verify($password, $user['password'])) {
    failLogin('Username atau kata sandi salah.');
}

if ((int) $user['is_active'] !== 1) {
    failLogin('Akun Anda sedang dinonaktifkan. Hubungi administrator.');
}

// Login berhasil: perbarui session ID untuk mencegah session fixation
session_regenerate_id(true);
unset($_SESSION['csrf_token'], $_SESSION['login_error']);

$_SESSION['user_id']      = (int) $user['id_user'];
$_SESSION['username']     = $user['username'];
$_SESSION['nama']         = $user['nama'];
$_SESSION['role']         = $user['role'];
$_SESSION['jabatan_unit'] = $user['jabatan_unit'] ?? '';
$_SESSION['flash_login']  = true;

header('Location: beranda.php');
exit;
