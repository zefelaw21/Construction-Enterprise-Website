<?php
// ============================================================
// Menkorer Construction - Database Connection (MySQLi)
// ============================================================
require_once __DIR__ . '/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    error_log('Database Connection Failed: ' . $conn->connect_error);
    http_response_code(503);
    die('<div style="font-family:sans-serif;padding:40px;text-align:center;color:#9E2A2B;">
        <h2>Service Temporarily Unavailable</h2>
        <p>Unable to connect to the database. Please try again shortly.</p>
    </div>');
}

$conn->set_charset('utf8mb4');
$conn->query("SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
$conn->query("SET CHARACTER SET utf8mb4");
$conn->query("SET character_set_connection = 'utf8mb4'");
$conn->query("SET character_set_results = 'utf8mb4'");
$conn->query("SET character_set_client = 'utf8mb4'");

// -------------------------------------------------------
// Helper: get all settings as associative array
// -------------------------------------------------------
function get_settings(mysqli $db): array {
    $result = $db->query("SELECT setting_key, setting_value_en, setting_value_am FROM settings");
    $s = [];
    while ($row = $result->fetch_assoc()) {
        $s[$row['setting_key']] = [
            'en' => $row['setting_value_en'],
            'am' => $row['setting_value_am'],
        ];
    }
    return $s;
}

// -------------------------------------------------------
// Helper: get single setting value by key and lang
// -------------------------------------------------------
function setting(mysqli $db, string $key, string $lang = 'en'): string {
    $key  = $db->real_escape_string($key);
    $lang = ($lang === 'am') ? 'setting_value_am' : 'setting_value_en';
    $r = $db->query("SELECT $lang FROM settings WHERE setting_key='$key' LIMIT 1");
    if ($r && $row = $r->fetch_row()) return $row[0] ?? '';
    return '';
}

// -------------------------------------------------------
// Helper: sanitize input
// -------------------------------------------------------
function clean(string $val): string {
    return htmlspecialchars(strip_tags(trim($val)), ENT_QUOTES, 'UTF-8');
}

// -------------------------------------------------------
// Helper: current language from session/cookie
// -------------------------------------------------------
function current_lang(): string {
    init_session();
    return ($_SESSION['lang'] ?? $_COOKIE['lang'] ?? DEFAULT_LANG) === 'am' ? 'am' : 'en';
}

// -------------------------------------------------------
// Helper: translate shorthand
// -------------------------------------------------------
function t(array $row, string $field, string $lang = ''): string {
    if (!$lang) $lang = current_lang();
    $key = $field . '_' . $lang;
    $fallback = $field . '_en';
    return $row[$key] ?? $row[$fallback] ?? '';
}
