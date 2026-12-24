<?php
// Admin shared header — included AFTER auth.php
$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Fetch logo from settings for sidebar and topbar
$_admin_logo = '';
$_logo_row = $conn->query("SELECT setting_value_en FROM settings WHERE setting_key='logo_path' LIMIT 1");
if ($_logo_row && $_lr = $_logo_row->fetch_row()) {
    $_admin_logo = $_lr[0] ?? '';
}
$_admin_logo_src = media_url($_admin_logo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title ?? 'Admin Panel') ?> | Menkorer Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-w:  260px;
            /* Construction Amber / Gold */
            --gold:       #E89611;
            --gold-dark:  #B86E00;
            --gold-pale:  #F9EEDB;
            /* Steel Navy */
            --navy:       #162238;
            --navy-light: #223454;
            --navy-deep:  #0E1729;
            /* Half-bright warm stone/concrete surfaces */
            --bg:         #ECE9E2;
            --bg-alt:     #E2DDD3;
            --card:       #F7F5F0;
            --topbar-bg:  #E6E1D8;
            --border:     #CEC5B6;
            --border-light:#DDD6C9;
            /* Text */
            --text:       #1B1813;
            --text-muted: #5C5347;
        }
        * { box-sizing: border-box; }

        html, body {
            font-family: 'Barlow', sans-serif !important;
            background: var(--bg) !important;
            margin: 0;
            color: var(--text);
        }

        /* ── TOPBAR ── */
        .admin-topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0;
            height: 60px;
            background: var(--topbar-bg) !important;
            border-bottom: 2px solid var(--border) !important;
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 0 24px; z-index: 999;
            box-shadow: 0 2px 8px rgba(26,18,8,.08);
        }
        .admin-topbar .page-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--navy);
        }
        .admin-topbar .user-info { display: flex; align-items: center; gap: 10px; font-size: .875rem; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 3px;
            background: var(--gold); color: var(--navy-deep);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900; font-size: .9rem;
        }

        /* ── CONTENT AREA ── */
        .admin-content {
            margin-left: var(--sidebar-w);
            margin-top: 60px;
            padding: 28px;
            min-height: calc(100vh - 60px);
            background: var(--bg) !important;
        }

        /* ── CARDS ── */
        .card,
        .stat-card,
        .table-card,
        .modal-content {
            background: var(--card) !important;
            border: 1px solid var(--border) !important;
            border-radius: 4px !important;
            box-shadow: 0 2px 10px rgba(26,18,8,.07) !important;
        }
        .card-header,
        .card-footer {
            background: var(--bg-alt) !important;
            border-color: var(--border) !important;
        }
        .stat-card { padding: 20px; }
        .stat-card .icon {
            width: 48px; height: 48px; border-radius: 4px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }

        /* ── TABLES ── */
        .table-card { overflow: hidden; }
        .table-card .table { margin: 0; }
        .table-card .table th {
            background: var(--bg-alt) !important;
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800; font-size: .78rem;
            text-transform: uppercase; letter-spacing: 1px;
            color: var(--navy);
            border-bottom: 2px solid var(--border);
        }
        .table-card .table td { border-color: var(--border-light); }
        .table > :not(caption) > * > * { background-color: transparent !important; }
        .table-hover > tbody > tr:hover > * { background-color: rgba(245,166,35,.06) !important; }
        .bg-white { background: var(--card) !important; }

        /* ── FORM CONTROLS ── */
        .form-control, .form-select {
            background: #fff !important;
            border-color: var(--border) !important;
            border-radius: 3px !important;
            color: var(--text) !important;
            font-family: 'Barlow', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            background: #fff !important;
            border-color: var(--gold) !important;
            box-shadow: 0 0 0 3px rgba(245,166,35,.18) !important;
        }
        .form-label {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 800;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--navy);
        }
        .input-group-text {
            background: var(--bg-alt) !important;
            border-color: var(--border) !important;
            color: var(--navy);
        }

        /* ── BUTTONS ── */
        .btn-primary {
            background: var(--gold) !important;
            border-color: var(--gold) !important;
            color: var(--navy-deep) !important;
            font-family: 'Barlow Condensed', sans-serif !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            letter-spacing: .5px !important;
            border-radius: 3px !important;
        }
        .btn-primary:hover {
            background: var(--gold-dark) !important;
            border-color: var(--gold-dark) !important;
            color: var(--navy-deep) !important;
        }
        .btn-outline-primary {
            border-color: var(--gold) !important;
            color: var(--gold-dark) !important;
            border-radius: 3px !important;
        }
        .btn-outline-primary:hover {
            background: var(--gold) !important;
            color: var(--navy-deep) !important;
        }
        .btn-outline-secondary {
            border-color: var(--border) !important;
            color: var(--text-muted) !important;
            border-radius: 3px !important;
        }
        .btn-outline-secondary:hover {
            background: var(--bg-alt) !important;
            color: var(--navy) !important;
        }
        .btn-danger { border-radius: 3px !important; }
        .btn-success { border-radius: 3px !important; }
        .btn-warning { border-radius: 3px !important; }

        /* ── SIDEBAR ── */
        .admin-sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--navy-deep) !important;
            overflow-y: auto; z-index: 1000;
            transition: transform .3s ease;
            border-right: 3px solid var(--gold);
        }
        /* Hazard stripe at very top of sidebar */
        .admin-sidebar::before {
            content: '';
            display: block;
            height: 5px;
            background: repeating-linear-gradient(
                -45deg,
                var(--gold)      0px, var(--gold)      8px,
                var(--navy-deep) 8px, var(--navy-deep) 16px
            );
        }
        .sidebar-brand {
            padding: 16px 20px 14px;
            border-bottom: 1px solid rgba(245,166,35,.2);
            background: rgba(0,0,0,.2);
        }
        .sidebar-brand h5 {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            color: var(--gold);
            margin: 0;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .sidebar-brand small { color: rgba(255,255,255,.4); font-size: .72rem; }
        .sidebar-nav { padding: 10px 0; }
        .nav-section-title {
            color: rgba(245,166,35,.5);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 14px 20px 4px;
            font-weight: 800;
        }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: .875rem;
            transition: all .2s;
            border-left: 3px solid transparent;
            margin: 1px 8px;
            border-radius: 0 3px 3px 0;
            font-family: 'Barlow', sans-serif;
        }
        .sidebar-nav a:hover {
            background: rgba(245,166,35,.12);
            color: #fff;
            border-left-color: var(--gold);
        }
        .sidebar-nav a.active {
            background: rgba(245,166,35,.2) !important;
            color: var(--gold) !important;
            border-left-color: var(--gold) !important;
            font-weight: 600;
        }
        .sidebar-nav a i { width: 18px; text-align: center; }

        /* ── ALERTS ── */
        .alert { border-radius: 3px !important; }
        .alert-success { background: rgba(46,125,50,.1) !important; border-color: rgba(46,125,50,.3) !important; }
        .alert-danger  { background: rgba(192,57,43,.1) !important; border-color: rgba(192,57,43,.3) !important; }

        /* ── BADGES ── */
        .badge-ongoing   { background: #1565C0; }
        .badge-completed { background: #2E7D32; }
        .badge { border-radius: 2px !important; font-family: 'Barlow Condensed', sans-serif; font-weight: 700; letter-spacing: .5px; }

        /* ── IMAGE PREVIEW ── */
        .img-preview {
            max-width: 120px; max-height: 90px;
            object-fit: cover; border-radius: 3px;
            border: 2px solid var(--border);
        }

        /* ── PAGINATION ── */
        .page-link { border-color: var(--border) !important; color: var(--navy) !important; }
        .page-item.active .page-link { background: var(--gold) !important; border-color: var(--gold) !important; color: var(--navy-deep) !important; }

        /* ── MOBILE TOGGLE ── */
        .sidebar-toggle {
            display: none; background: none; border: none;
            font-size: 1.3rem; cursor: pointer; color: var(--navy);
        }
        @media (max-width: 768px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.open { transform: translateX(0); }
            .admin-topbar { left: 0; }
            .admin-content { margin-left: 0; }
            .sidebar-toggle { display: block; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <?php if ($_admin_logo_src): ?>
        <div style="display:flex;align-items:center;gap:10px;">
            <img src="<?= htmlspecialchars($_admin_logo_src) ?>"
                 alt="Logo"
                 style="width:44px;height:44px;border-radius:50%;object-fit:cover;
                        border:2px solid var(--gold);flex-shrink:0;">
            <div>
                <div style="color:var(--gold);font-family:'Barlow Condensed',sans-serif;font-weight:900;font-size:.95rem;letter-spacing:.5px;text-transform:uppercase;line-height:1.2;">Menkorer Admin</div>
                <small style="color:rgba(255,255,255,.4);font-size:.72rem;">መንቆረር ኮንስትራክሽን</small>
            </div>
        </div>
        <?php else: ?>
        <h5><i class="fas fa-hard-hat me-2"></i>Menkorer Admin</h5>
        <small>መንቆረር ኮንስትራክሽን</small>
        <?php endif; ?>
    </div>
    <div class="sidebar-nav">
        <div class="nav-section-title">Dashboard</div>
        <a href="index.php" class="<?= $current_page === 'index' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>

        <div class="nav-section-title">Site Content</div>
        <a href="settings.php" class="<?= $current_page === 'settings' ? 'active' : '' ?>">
            <i class="fas fa-cog"></i> Site Settings
        </a>
        <a href="slides.php" class="<?= $current_page === 'slides' ? 'active' : '' ?>">
            <i class="fas fa-images"></i> Hero Slides
        </a>
        <a href="stats.php" class="<?= $current_page === 'stats' ? 'active' : '' ?>">
            <i class="fas fa-chart-bar"></i> Quick Stats
        </a>
        <a href="services.php" class="<?= $current_page === 'services' ? 'active' : '' ?>">
            <i class="fas fa-tools"></i> Services
        </a>

        <div class="nav-section-title">Projects</div>
        <a href="projects.php" class="<?= $current_page === 'projects' ? 'active' : '' ?>">
            <i class="fas fa-project-diagram"></i> All Projects
        </a>
        <a href="project_add.php" class="<?= $current_page === 'project_add' ? 'active' : '' ?>">
            <i class="fas fa-plus-circle"></i> Add Project
        </a>

        <div class="nav-section-title">About & Team</div>
        <a href="team.php" class="<?= $current_page === 'team' ? 'active' : '' ?>">
            <i class="fas fa-users"></i> Team Members
        </a>
        <a href="partners.php" class="<?= $current_page === 'partners' ? 'active' : '' ?>">
            <i class="fas fa-handshake"></i> Partners
        </a>
        <a href="certificates.php" class="<?= $current_page === 'certificates' ? 'active' : '' ?>">
            <i class="fas fa-certificate"></i> Certificates
        </a>

        <div class="nav-section-title">Tenders & Careers</div>
        <a href="tenders.php" class="<?= $current_page === 'tenders' ? 'active' : '' ?>">
            <i class="fas fa-file-contract"></i> Tenders
        </a>
        <a href="jobs.php" class="<?= $current_page === 'jobs' ? 'active' : '' ?>">
            <i class="fas fa-briefcase"></i> Job Openings
        </a>

        <div class="nav-section-title">Engagement</div>
        <a href="testimonials.php" class="<?= $current_page === 'testimonials' ? 'active' : '' ?>">
            <i class="fas fa-quote-left"></i> Testimonials
        </a>
        <a href="contacts.php" class="<?= $current_page === 'contacts' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i> Contact Messages
        </a>
        <a href="media.php" class="<?= $current_page === 'media' ? 'active' : '' ?>">
            <i class="fas fa-photo-video"></i> Media Library
        </a>

        <div class="nav-section-title">Account</div>
        <a href="change_password.php" class="<?= $current_page === 'change_password' ? 'active' : '' ?>">
            <i class="fas fa-key"></i> Change Password
        </a>
        <a href="reset.php" class="<?= $current_page === 'reset' ? 'active' : '' ?>"
           style="color:rgba(255,100,100,.75);">
            <i class="fas fa-trash-alt"></i> Wipe &amp; Reset
        </a>
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<!-- Top Bar -->
<header class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <span class="page-title"><?= e($page_title ?? 'Dashboard') ?></span>
    </div>
    <div class="user-info">
        <a href="<?= SITE_URL ?>/" target="_blank" class="btn btn-sm btn-outline-secondary me-2">
            <i class="fas fa-external-link-alt me-1"></i>View Site
        </a>
        <div class="user-avatar"><?= strtoupper(substr($admin_name, 0, 1)) ?></div>
        <span class="d-none d-md-inline"><?= htmlspecialchars($admin_name) ?></span>
    </div>
</header>

<!-- Content wrapper starts here — closed in footer.php -->
<main class="admin-content">
<?php
$flash = get_flash();
if ($flash):
    $cls = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-danger' : 'alert-info');
?>
<div class="alert <?= $cls ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($flash['msg']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
