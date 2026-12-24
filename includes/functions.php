<?php
// ============================================================
// Menkorer Construction - Shared Functions
// ============================================================
init_session();

// -------------------------------------------------------
// Output escaping & URL safety helpers
// -------------------------------------------------------
function e(?string $val): string {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

function safe_url(?string $url, string $fallback = '#'): string {
    $url = trim((string)$url);
    if ($url === '' || $url === '#') return $fallback;
    if (preg_match('/^(https?:\/\/|\/|tel:|mailto:)/i', $url)) {
        if (strpos($url, '/') === 0 && strpos($url, '//') !== 0) {
            return SITE_URL . $url;
        }
        return $url;
    }
    return $fallback;
}

function media_url(?string $path, string $fallback = ''): string {
    $path = trim((string)$path);
    if ($path === '') return $fallback;
    if (preg_match('/^https?:\/\//i', $path)) return $path;
    return SITE_URL . '/' . ltrim($path, '/');
}

// -------------------------------------------------------
// CSRF Protection
// -------------------------------------------------------
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token = null): bool {
    $provided = $token ?? ($_POST['csrf_token'] ?? $_GET['csrf'] ?? '');
    if (!is_string($provided) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $provided);
}

function require_csrf(string $redirect = ''): void {
    if (!verify_csrf()) {
        set_flash('error', 'Security verification failed. Please try again.');
        if ($redirect) {
            header('Location: ' . $redirect);
            exit;
        }
        http_response_code(403);
        exit('Invalid security token.');
    }
}

// -------------------------------------------------------
// Flash messages
// -------------------------------------------------------
function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function get_flash(): ?array {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function render_flash(): string {
    $f = get_flash();
    if (!$f) return '';
    $cls = $f['type'] === 'success' ? 'alert-success' : ($f['type'] === 'error' ? 'alert-danger' : 'alert-info');
    return '<div class="alert ' . $cls . ' alert-dismissible fade show" role="alert">'
        . e($f['msg'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

// -------------------------------------------------------
// File upload helper (strict MIME + image header check)
// -------------------------------------------------------
function upload_file(array $file, string $dest_dir, array $allowed_types, int $max_size = 0): array {
    if ($max_size === 0) $max_size = MAX_FILE_SIZE;
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error code: ' . ($file['error'] ?? 'unknown')];
    }
    if (($file['size'] ?? 0) > $max_size) {
        return ['success' => false, 'error' => 'File too large. Max ' . round($max_size / 1048576, 1) . 'MB allowed.'];
    }
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['success' => false, 'error' => 'Invalid upload source.'];
    }

    // Detect real MIME type from file contents
    $mime = '';
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo) {
            $mime = (string)finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
    } elseif (function_exists('mime_content_type')) {
        $mime = (string)mime_content_type($file['tmp_name']);
    }

    // Verify image files via getimagesize if MIME is generic
    $is_img_allowed = !empty(array_intersect($allowed_types, ALLOWED_IMAGE_TYPES));
    if ($is_img_allowed && ($mime === '' || $mime === 'application/octet-stream')) {
        $img_info = @getimagesize($file['tmp_name']);
        if ($img_info && !empty($img_info['mime'])) {
            $mime = $img_info['mime'];
        }
    }

    if (!in_array($mime, $allowed_types, true)) {
        return ['success' => false, 'error' => 'File type not allowed: ' . $mime];
    }

    // Map MIME to safe extension rather than trusting user filename extension
    $mime_to_ext = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'video/mp4'  => 'mp4',
        'video/webm' => 'webm',
        'video/ogg'  => 'ogv',
    ];
    $ext = $mime_to_ext[$mime] ?? strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $ext = preg_replace('/[^a-z0-9]/', '', $ext);
    if ($ext === '') {
        return ['success' => false, 'error' => 'Could not determine safe file extension.'];
    }

    $filename = 'mk_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest     = rtrim($dest_dir, '/') . '/' . $filename;
    if (!is_dir($dest_dir)) mkdir($dest_dir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'error' => 'Could not save file. Check folder permissions.'];
    }
    return ['success' => true, 'filename' => $filename, 'path' => $dest];
}

// -------------------------------------------------------
// Delete file safely (only inside uploads/)
// -------------------------------------------------------
function safe_delete_file(string $path): void {
    $real    = realpath($path);
    $uploads = realpath(SITE_ROOT . '/uploads');
    if ($real && $uploads && strpos($real, $uploads . DIRECTORY_SEPARATOR) === 0 && is_file($real)) {
        unlink($real);
    }
}

// -------------------------------------------------------
// Pagination helper
// -------------------------------------------------------
function paginate(int $total, int $per_page, int $current_page, string $url_pattern): array {
    $pages = max(1, (int)ceil($total / $per_page));
    $current_page = max(1, min($pages, $current_page));
    $offset = ($current_page - 1) * $per_page;
    return [
        'total'        => $total,
        'per_page'     => $per_page,
        'current_page' => $current_page,
        'pages'        => $pages,
        'offset'       => $offset,
        'url_pattern'  => $url_pattern,
    ];
}

function render_pagination(array $p): string {
    if ($p['pages'] <= 1) return '';
    $html = '<nav aria-label="Pagination"><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $p['pages']; $i++) {
        $url = e(sprintf($p['url_pattern'], $i));
        $active = $i === $p['current_page'] ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . $url . '">' . $i . '</a></li>';
    }
    $html .= '</ul></nav>';
    return $html;
}

// -------------------------------------------------------
// Language switch URL
// -------------------------------------------------------
function lang_switch_url(string $to_lang): string {
    $params = $_GET;
    $params['lang'] = $to_lang;
    return '?' . http_build_query($params);
}

// -------------------------------------------------------
// Active nav helper
// -------------------------------------------------------
function nav_active(string $page): string {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return $current === $page ? ' active' : '';
}

// -------------------------------------------------------
// Format date bilingual
// -------------------------------------------------------
function format_date(string $date, string $lang = 'en'): string {
    if (!$date || $date === '0000-00-00') return '';
    $ts = strtotime($date);
    return $lang === 'am'
        ? date('d/m/Y', $ts)
        : date('M j, Y', $ts);
}

// -------------------------------------------------------
// Truncate text
// -------------------------------------------------------
function truncate(string $text, int $max = 120): string {
    $text = strip_tags($text);
    return mb_strlen($text) > $max ? mb_substr($text, 0, $max) . '…' : $text;
}
