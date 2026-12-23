<?php
/**
 * config/app.php
 * Konstanta dan konfigurasi global aplikasi SIP-UNMA.
 */

define('APP_NAME', 'SIP-UNMA');
define('APP_VERSION', 'v2.4');
define('APP_TIMEZONE', 'Asia/Jakarta');

define('UPLOAD_BASE_DIR', dirname(__DIR__) . '/uploads');
define('MAX_UPLOAD_BYTES', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_UPLOAD_EXT', ['pdf', 'jpg', 'jpeg', 'png']);
