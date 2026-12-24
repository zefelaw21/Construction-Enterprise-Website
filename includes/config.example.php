<?php
// ============================================================
// Menkorer Construction - Configuration Template
// Copy this file to includes/config.php and set your credentials.
// ============================================================

// Database credentials (override via environment variables in production)
// ── LOCAL (XAMPP) ──
define('DB_HOST', getenv('MK_DB_HOST') ?: 'localhost');
define('DB_USER', getenv('MK_DB_USER') ?: 'root');
define('DB_PASS', getenv('MK_DB_PASS') ?: '');
define('DB_NAME', getenv('MK_DB_NAME') ?: 'menkorer');

// ── PRODUCTION EXAMPLE ──
// define('DB_HOST', 'sqlXXX.infinityfree.com');
// define('DB_USER', 'your_db_user');
// define('DB_PASS', 'your_db_password');
// define('DB_NAME', 'your_db_name');

define('SITE_ROOT',    dirname(__DIR__));
define('UPLOADS_PATH', SITE_ROOT . '/uploads/');

// Site URL & base path — auto-detected for both root and subdirectory installs
$_protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$_host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$_doc_root  = !empty($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
$_site_real = realpath(SITE_ROOT);
$_base_path = '';
if ($_doc_root && $_site_real) {
    $norm_doc  = str_replace('\\', '/', $_doc_root);
    $norm_site = str_replace('\\', '/', $_site_real);
    if (strpos($norm_site, $norm_doc) === 0) {
        $_base_path = rtrim(substr($norm_site, strlen($norm_doc)), '/');
    }
}
define('BASE_PATH',   $_base_path);
define('SITE_URL',    $_protocol . '://' . rtrim($_host, '/') . BASE_PATH);
define('UPLOADS_URL', SITE_URL . '/uploads/');

// Session name
define('SESSION_NAME', 'menkorer_session');

/**
 * Initialize a hardened PHP session once across all entrypoints.
 */
function init_session(): void {
    if (session_status() === PHP_SESSION_NONE) {
        $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_name(SESSION_NAME);
        session_set_cookie_params([
            'lifetime' => 3600,
            'path'     => '/',
            'secure'   => $is_https,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

init_session();

// Default language
define('DEFAULT_LANG', 'en');

// Allowed upload types
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime', 'video/x-msvideo', 'video/x-matroska', 'video/mpeg']);
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10 MB

// Timezone
date_default_timezone_set('Africa/Addis_Ababa');

// Error reporting — turn OFF display_errors on production
error_reporting(0);
ini_set('display_errors', '0');
