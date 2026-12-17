<?php
/**
 * includes/login_card.php
 * Card login Universitas Majalengka (komponen yang bisa di-include).
 *
 * Cara pakai (contoh di login.php):
 *
 *   <?php
 *   session_start();
 *   $login_action = 'proses_login.php';   // opsional
 *   include 'includes/login_card.php';
 *   ?>
 *
 * Variabel opsional (isi SEBELUM include):
 *   $login_action   -> tujuan form (default: proses_login.php)
 *   $login_title    -> judul card   (default: UNIVERSITAS MAJALENGKA)
 *   $login_subtitle -> subjudul     (default: Login Admin)
 *   $login_logo     -> path logo    (default: assets/img/logo-unma.png)
 *   $login_error    -> pesan error  (default: diambil dari $_SESSION['login_error'])
 */

$login_action   = $login_action   ?? 'proses_login.php';
$login_title    = $login_title    ?? 'UNIVERSITAS MAJALENGKA';
$login_subtitle = $login_subtitle ?? 'Login Admin';
$login_logo     = $login_logo     ?? 'assets/img/logo-unma.png';

// Ambil pesan error dari session (jika ada), lalu hapus agar tidak muncul lagi
if (!isset($login_error)) {
    $login_error = '';
    if (isset($_SESSION['login_error'])) {
        $login_error = $_SESSION['login_error'];
        unset($_SESSION['login_error']);
    }
}

// Token CSRF (opsional, dipakai jika sudah dibuat di $_SESSION['csrf_token'])
$csrf_token = $_SESSION['csrf_token'] ?? '';
?>
<style>
  .unma-login-card, .unma-login-card * { box-sizing: border-box; }
  .unma-login-card {
    --unma-primary: #005E99;
    --unma-primary-hover: #0077C0;
    --unma-text: #191C1E;
    --unma-muted: #404751;
    --unma-border: #C0C7D2;
    --unma-field-bg: #F2F4F6;
    --unma-error-bg: #FFDAD6;
    --unma-error-text: #93000A;
    width: 100%;
    max-width: 28rem;
    margin: 0 auto;
    padding: 2rem;
    background: #FFFFFF;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, .10), 0 4px 10px rgba(0, 0, 0, .06);
    font-family: "Commissioner", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    color: var(--unma-text);
  }
  .unma-login-header { text-align: center; margin-bottom: 1.5rem; }
  .unma-login-header img { width: 80px; height: 80px; object-fit: contain; margin-bottom: .5rem; }
  .unma-login-header h1 {
    margin: 0 0 .25rem; font-size: 22px; line-height: 28px; font-weight: 600;
    letter-spacing: .03em; font-family: "Outfit", "Commissioner", sans-serif;
  }
  .unma-login-header p { margin: 0; font-size: 14px; color: var(--unma-muted); }

  .unma-login-alert {
    display: flex; align-items: center; gap: .5rem;
    padding: .5rem 1rem; margin-bottom: 1rem; border-radius: 12px;
    background: var(--unma-error-bg); color: var(--unma-error-text);
    font-size: 13px; font-weight: 500;
  }

  .unma-login-form { display: flex; flex-direction: column; gap: 1rem; }
  .unma-login-field { display: flex; flex-direction: column; gap: .25rem; }
  .unma-login-field > label { font-size: 14px; font-weight: 600; }
  .unma-login-input-wrap { position: relative; display: flex; align-items: center; }
  .unma-login-input-wrap .unma-icon {
    position: absolute; left: 14px; width: 20px; height: 20px;
    color: var(--unma-muted); pointer-events: none;
  }
  .unma-login-input-wrap input {
    width: 100%; padding: .85rem 1rem .85rem 2.9rem;
    border: 1px solid var(--unma-border); border-radius: 12px;
    background: var(--unma-field-bg); color: var(--unma-text);
    font: inherit; font-size: 14px;
    transition: background-color .12s ease-out, border-color .12s ease-out, box-shadow .12s ease-out;
  }
  .unma-login-input-wrap input.has-toggle { padding-right: 3rem; }
  .unma-login-input-wrap input:focus {
    outline: none; background: #fff; border-color: var(--unma-primary);
    box-shadow: 0 0 0 3px rgba(0, 94, 153, .2);
  }
  .unma-login-toggle {
    position: absolute; right: 6px; display: inline-flex; align-items: center; justify-content: center;
    padding: 8px; border: 0; background: transparent; border-radius: 10px;
    color: var(--unma-muted); cursor: pointer;
  }
  .unma-login-toggle:hover { background: #ECEEF0; color: var(--unma-text); }
  .unma-login-toggle:focus-visible { outline: 2px solid var(--unma-primary); }
  .unma-login-toggle svg { width: 20px; height: 20px; }

  .unma-login-options {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .5rem;
    font-size: 14px;
  }
  .unma-login-remember { display: inline-flex; align-items: center; gap: .5rem; cursor: pointer; color: var(--unma-muted); }
  .unma-login-remember input { width: 16px; height: 16px; accent-color: var(--unma-primary); cursor: pointer; }
  .unma-login-options a { color: var(--unma-primary); font-weight: 600; text-decoration: none; }
  .unma-login-options a:hover { text-decoration: underline; }

  .unma-login-submit {
    display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
    width: 100%; padding: .85rem 1.5rem; border: 0; border-radius: 12px;
    background: var(--unma-primary); color: #fff; cursor: pointer;
    font: inherit; font-size: 14px; font-weight: 600;
    box-shadow: 0 1px 2px rgba(0, 0, 0, .15);
    transition: background-color .12s ease-out, transform .12s ease-out;
  }
  .unma-login-submit:hover { background: var(--unma-primary-hover); }
  .unma-login-submit:active { transform: scale(.99); }
  .unma-login-submit:focus-visible { outline: 2px solid var(--unma-primary); outline-offset: 2px; }
  .unma-login-submit svg { width: 20px; height: 20px; }
</style>

<article class="unma-login-card">
  <header class="unma-login-header">
    <img src="<?= htmlspecialchars($login_logo, ENT_QUOTES, 'UTF-8') ?>" alt="Logo Universitas Majalengka">
    <h1><?= htmlspecialchars($login_title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p><?= htmlspecialchars($login_subtitle, ENT_QUOTES, 'UTF-8') ?></p>
  </header>

  <?php if (!empty($login_error)): ?>
    <div class="unma-login-alert" role="alert">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
      <span><?= htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8') ?></span>
    </div>
  <?php endif; ?>

  <form class="unma-login-form" action="<?= htmlspecialchars($login_action, ENT_QUOTES, 'UTF-8') ?>" method="POST" autocomplete="on">
    <?php if ($csrf_token !== ''): ?>
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="unma-login-field">
      <label for="unma-username">Username</label>
      <div class="unma-login-input-wrap">
        <svg class="unma-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a5 5 0 100-10 5 5 0 000 10zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
        <input id="unma-username" name="username" type="text" autocomplete="username" placeholder="Masukkan username" required
               value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </div>

    <div class="unma-login-field">
      <label for="unma-password">Kata Sandi</label>
      <div class="unma-login-input-wrap">
        <svg class="unma-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 8h-1V6a5 5 0 00-10 0v2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V10a2 2 0 00-2-2zM9 6a3 3 0 016 0v2H9V6z"/></svg>
        <input id="unma-password" class="has-toggle" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
        <button type="button" id="unma-toggle-password" class="unma-login-toggle" aria-label="Tampilkan kata sandi">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 5c-5 0-9.3 3.1-11 7 1.7 3.9 6 7 11 7s9.3-3.1 11-7c-1.7-3.9-6-7-11-7zm0 11a4 4 0 110-8 4 4 0 010 8zm0-6.4a2.4 2.4 0 100 4.8 2.4 2.4 0 000-4.8z"/></svg>
        </button>
      </div>
    </div>

    <div class="unma-login-options">
      <label class="unma-login-remember">
        <input type="checkbox" name="remember" value="1">
        <span>Ingat saya</span>
      </label>
      <a href="lupa_password.php">Lupa kata sandi?</a>
    </div>

    <button type="submit" class="unma-login-submit">
      <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8a2 2 0 002-2V5a2 2 0 00-2-2h-8v2h8v14z"/></svg>
      <span>Login</span>
    </button>
  </form>
</article>

<script>
  (function () {
    var btn = document.getElementById('unma-toggle-password');
    var input = document.getElementById('unma-password');
    if (!btn || !input) return;
    btn.addEventListener('click', function () {
      var hidden = input.type === 'password';
      input.type = hidden ? 'text' : 'password';
      btn.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  })();
</script>
