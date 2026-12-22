<?php
/**
 * includes/auth.php
 * Middleware dan helper autentikasi serta otorisasi berbasis role.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mengecek apakah pengguna sudah login.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] > 0;
}

/**
 * Mengambil data pengguna yang sedang login dari session.
 */
function currentUser(): array
{
    return [
        'id'           => $_SESSION['user_id'] ?? null,
        'username'     => $_SESSION['username'] ?? '',
        'nama'         => $_SESSION['nama'] ?? '',
        'role'         => $_SESSION['role'] ?? '',
        'jabatan_unit' => $_SESSION['jabatan_unit'] ?? '',
    ];
}

/**
 * Memastikan pengguna memiliki salah satu role yang diizinkan.
 */
function requireRole(string ...$roles): void
{
    $userRole = $_SESSION['role'] ?? '';
    if (!in_array($userRole, $roles, true)) {
        http_response_code(403);
        exit('Akses ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}

/**
 * Helper escape output HTML untuk mencegah XSS.
 */
if (!function_exists('e')) {
    function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}

// Wajib login untuk setiap halaman yang meng-include file ini
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

// Data pengguna aktif yang tersedia untuk seluruh halaman portal dan sidebar
$user    = currentUser();
$nama    = $user['nama'];
$jabatan = $user['jabatan_unit'];
