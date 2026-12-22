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
$login_title    = 'FAKULTAS TEKNIK UNIVERSITAS MAJALENGKA';
$login_subtitle = 'Login Admin';
$login_logo     = 'assets/img/logo-unma.png';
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
  </style>
</head>
<body>

  <a class="login-back" href="index.php">&larr; Kembali ke Beranda</a>

  <?php include __DIR__ . '/includes/login_card.php'; ?>

  <p class="login-footer">&copy; <?= date('Y') ?> Fakultas Teknik Universitas Majalengka</p>

</body>
</html>