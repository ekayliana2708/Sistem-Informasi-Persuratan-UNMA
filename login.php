<?php
session_start();

// Jika sudah login, langsung arahkan ke beranda
if (isset($_SESSION['user_id'])) {
    header('Location: beranda.php');
    exit;
}

// Buat token CSRF (dipakai otomatis oleh includes/login_card.php)
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Pengaturan card (opsional, sesuaikan dengan struktur folder kamu)
$login_action   = 'proses_login.php';
<<<<<<< HEAD
$login_title    = 'FAKULTAS TEKNIK UNIVERSITAS MAJALENGKA';
$login_subtitle = 'Login Admin';
=======
$login_title    = 'UNIVERSITAS MAJALENGKA';
$login_subtitle = 'Sistem Informasi Persuratan';
>>>>>>> 317f70ad153f0bec2739c754fe809f3596891ac3
$login_logo     = 'assets/img/logo-unma.png';

// Pop-up "Logout Berhasil" muncul setelah diarahkan dari logout.php
$tampilLogoutToast = isset($_GET['logout']) && $_GET['logout'] === '1';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — Universitas Majalengka</title>
  <link rel="icon" href="<?= htmlspecialchars($login_logo, ENT_QUOTES, 'UTF-8') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Outfit:wght@600;700&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    html, body { height: 100%; margin: 0; }
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 1.25rem;
      padding: 1.5rem;
      font-family: "Commissioner", system-ui, sans-serif;
      background: linear-gradient(135deg, #005E99 0%, #0077C0 55%, #F7F9FB 55%);
    }
    .login-back {
      align-self: center;
      color: #fff;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      background: rgba(255, 255, 255, .15);
      padding: .5rem 1rem;
      border-radius: 9999px;
    }
    .login-back:hover { background: rgba(255, 255, 255, .25); }
    .login-footer { font-size: 12px; color: #404751; text-align: center; }

    /* Toast notifikasi logout (sama dengan toast login di style.css) */
    .logout-toast {
      position: fixed;
      right: 24px;
      bottom: 24px;
      z-index: 50;
      width: 100%;
      max-width: 384px;
      background: #2D3133;
      color: #EFF1F3;
      border-radius: 16px;
      padding: 16px;
      box-shadow: 0 20px 25px -5px rgba(0, 0, 0, .1), 0 8px 10px -6px rgba(0, 0, 0, .1);
      display: flex;
      align-items: flex-start;
      gap: 12px;
      transition: opacity .25s ease, transform .25s ease;
    }
    .logout-toast.is-hidden {
      opacity: 0;
      transform: translateY(12px);
      pointer-events: none;
    }
    .logout-toast__icon {
      flex-shrink: 0;
      width: 18px;
      height: 18px;
      color: #9BCBFF;
      margin-top: 1px;
    }
    .logout-toast__body {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 4px;
    }
    .logout-toast__title {
      font-family: "Commissioner", sans-serif;
      font-size: 14px;
      line-height: 20px;
      font-weight: 600;
      letter-spacing: .1px;
    }
    .logout-toast__text {
      margin: 0;
      font-family: "Commissioner", sans-serif;
      font-size: 14px;
      line-height: 20px;
      font-weight: 400;
      color: rgba(239, 241, 243, .9);
    }
    .logout-toast__close {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 4px;
      border: 0;
      border-radius: 6px;
      background: none;
      color: rgba(239, 241, 243, .8);
      cursor: pointer;
      line-height: 1;
      font-size: 18px;
    }
    .logout-toast__close:hover {
      color: #EFF1F3;
    }
    .logout-toast__close:focus-visible {
      outline: none;
      box-shadow: 0 0 0 2px #9BCBFF;
    }
  </style>
</head>
<body>

  <a class="login-back" href="index.php">&larr; Kembali ke Beranda</a>

  <?php include __DIR__ . '/includes/login_card.php'; ?>

  <p class="login-footer">&copy; <?= date('Y') ?> Fakultas Teknik Universitas Majalengka</p>

  <?php if ($tampilLogoutToast): ?>
  <div id="logout-success-toast" role="status" aria-live="polite" class="logout-toast">
    <svg class="logout-toast__icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
      <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm-1 14.4l-4-4 1.4-1.4 2.6 2.6 5.6-5.6L18 9.4l-7 7z"/>
    </svg>
    <div class="logout-toast__body">
      <span class="logout-toast__title">Logout Berhasil</span>
      <p class="logout-toast__text">Sesi Anda telah diakhiri dengan aman.</p>
    </div>
    <button id="close-logout-toast" type="button" aria-label="Tutup notifikasi" class="logout-toast__close">&times;</button>
  </div>
  <script>
    (function () {
      var toast = document.getElementById('logout-success-toast');
      var closeBtn = document.getElementById('close-logout-toast');
      if (!toast) return;

      function hideToast() {
        toast.classList.add('is-hidden');
      }

      if (closeBtn) {
        closeBtn.addEventListener('click', hideToast);
      }

      // Hapus parameter ?logout=1 dari URL agar toast tidak muncul lagi saat refresh
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', window.location.pathname);
      }

      setTimeout(hideToast, 5000);
    })();
  </script>
  <?php endif; ?>

</body>
</html>