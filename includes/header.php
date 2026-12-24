<?php
// ── Public Header ─────────────────────────────────────────────
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

$_s   = get_settings($conn);   // all settings
$_L   = $LANG;
$_en  = $_L === 'en';

function ls(array $s, string $key): string {
    global $_L;
    $col = $_L === 'am' ? 'am' : 'en';
    return $s[$key][$col] ?? $s[$key]['en'] ?? '';
}

$site_name = ls($_s, 'site_name_en') ?: ($_en ? 'Menkorer Construction' : 'መንቆረር ኮንስትራክሽን');
$site_name_en_lbl = $_s['site_name_en']['en'] ?? 'Menkorer Construction';
$site_name_am_lbl = $_s['site_name_en']['am'] ?? 'መንቆረር ኮንስትራክሽን';
$tagline   = ls($_s, 'tagline_en');

// Current page for active nav
$current_file = basename($_SERVER['PHP_SELF'], '.php');
function is_active(string $page): string {
    global $current_file;
    $map = [
        'index'    => ['index'],
        'about'    => ['about'],
        'services' => ['services'],
        'projects' => ['projects','project'],
        'gallery'  => ['gallery'],
        'tenders'  => ['tenders'],
        'contact'  => ['contact'],
    ];
    return in_array($current_file, $map[$page] ?? []) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="<?= $_L ?>" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($tagline) ?> — Professional construction services in Debre Markos, Ethiopia.">
    <meta property="og:title" content="<?= htmlspecialchars($site_name) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($tagline) ?>">
    <title><?= isset($page_title) ? htmlspecialchars($page_title).' | ' : '' ?><?= htmlspecialchars($site_name) ?></title>

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts (Barlow + Barlow Condensed + Noto Serif Ethiopic) -->
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800&family=Noto+Serif+Ethiopic:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Main CSS — construction enterprise theme -->
    <?php $_css_ver = @filemtime(SITE_ROOT . '/asset/css/style.css') ?: time(); ?>
    <link href="<?= SITE_URL ?>/asset/css/style.css?v=<?= $_css_ver ?>" rel="stylesheet">

    <?php if (isset($extra_head)) echo $extra_head; ?>
</head>
<body class="lang-<?= $_L ?>">

<!-- ── Navbar ────────────────────────────────────────────── -->
<nav class="mk-nav" id="mainNav">
    <div class="container">
        <!-- Logo -->
        <a href="<?= SITE_URL ?>/" class="nav-logo" style="gap:14px;">
            <?php
            $logo_src = media_url($_s['logo_path']['en'] ?? '');
            if ($logo_src):
            ?>
            <img src="<?= e($logo_src) ?>"
                 alt="<?= e($site_name) ?>"
                 style="width:60px;height:60px;border-radius:50%;object-fit:cover;
                        border:2px solid var(--gold);
                        box-shadow:0 0 0 3px rgba(232,150,17,.22);
                        flex-shrink:0;background:#fff;">
            <?php else: ?>
            <div style="width:60px;height:60px;border-radius:50%;
                        background:linear-gradient(135deg,var(--gold),var(--gold-dark));
                        display:flex;align-items:center;justify-content:center;
                        font-size:1.5rem;color:var(--navy-deep);font-weight:800;flex-shrink:0;
                        border:2px solid rgba(255,255,255,.2);
                        box-shadow:0 0 0 3px rgba(232,150,17,.22);">M</div>
            <?php endif; ?>
            <div class="nav-logo-text">
                <span class="name-en" style="font-size:1.05rem;"><?= e($site_name_en_lbl) ?></span>
                <span class="name-am" style="font-size:.8rem;"><?= e($site_name_am_lbl) ?></span>
            </div>
        </a>

        <!-- Links -->
        <ul class="nav-links" id="navLinks">
            <li><a href="<?= SITE_URL ?>/" class="<?= is_active('index') ?>"><?= $_en ? 'Home' : 'መነሻ' ?></a></li>
            <li><a href="<?= SITE_URL ?>/about.php" class="<?= is_active('about') ?>"><?= $_en ? 'About Us' : 'ስለ እኛ' ?></a></li>
            <li><a href="<?= SITE_URL ?>/services.php" class="<?= is_active('services') ?>"><?= $_en ? 'Services' : 'አገልግሎቶች' ?></a></li>
            <li><a href="<?= SITE_URL ?>/projects.php" class="<?= is_active('projects') ?>"><?= $_en ? 'Projects' : 'ፕሮጀክቶች' ?></a></li>
            <li><a href="<?= SITE_URL ?>/gallery.php" class="<?= is_active('gallery') ?>"><?= $_en ? 'Gallery' : 'ጋለሪ' ?></a></li>
            <li><a href="<?= SITE_URL ?>/tenders.php" class="<?= is_active('tenders') ?>"><?= $_en ? 'Tenders & Careers' : 'ጨረታዎች እና ስራ' ?></a></li>
            <li><a href="<?= SITE_URL ?>/contact.php" class="<?= is_active('contact') ?>"><?= $_en ? 'Contact' : 'ያናጋኑን' ?></a></li>
        </ul>

        <!-- Right side -->
        <div class="nav-right">
            <!-- Language switcher -->
            <div class="lang-switcher">
                <a href="<?= e(lang_switch_url('en')) ?>" class="<?= $_L === 'en' ? 'active' : '' ?>">EN</a>
                <a href="<?= e(lang_switch_url('am')) ?>" class="<?= $_L === 'am' ? 'active' : '' ?>">አማ</a>
            </div>
            <!-- Mobile toggle -->
            <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>
