<?php
/**
 * includes/csrf.php
 * Helper pembuatan dan verifikasi token CSRF.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Mengambil atau membuat token CSRF di session.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Memvalidasi token CSRF dari request POST.
 */
function verifyCsrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
