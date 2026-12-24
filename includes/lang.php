<?php
// ── Language handler ─────────────────────────────────────────
require_once __DIR__ . '/config.php';
init_session();

// Switch language
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'am'], true)) {
    $_SESSION['lang'] = $_GET['lang'];
    $is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    setcookie('lang', $_GET['lang'], [
        'expires'  => time() + 60 * 60 * 24 * 30,
        'path'     => '/',
        'secure'   => $is_https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    // Redirect back without lang param
    $params = $_GET;
    unset($params['lang']);
    $qs   = http_build_query($params);
    $base = strtok($_SERVER['REQUEST_URI'], '?') ?: '/';
    header('Location: ' . $base . ($qs ? '?' . $qs : ''));
    exit;
}

$LANG = $_SESSION['lang'] ?? $_COOKIE['lang'] ?? DEFAULT_LANG;
if (!in_array($LANG, ['en', 'am'], true)) $LANG = 'en';
$_SESSION['lang'] = $LANG;

// Direction: both LTR
$DIR = 'ltr';
