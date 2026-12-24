<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/functions.php';

init_session();

if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }

// Fetch logo & site name
$_login_logo = '';
$_site_name  = 'Menkorer Construction';
$_lr = $conn->query("SELECT setting_key, setting_value_en FROM settings WHERE setting_key IN ('logo_path','site_name_en')");
while ($_lr && $_row = $_lr->fetch_assoc()) {
    if ($_row['setting_key'] === 'logo_path')    $_login_logo = $_row['setting_value_en'];
    if ($_row['setting_key'] === 'site_name_en') $_site_name  = $_row['setting_value_en'];
}
$_login_logo_src = media_url($_login_logo);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Security token expired. Please refresh and try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        if ($username && $password) {
            $u      = $conn->real_escape_string($username);
            $result = $conn->query("SELECT * FROM admin_users WHERE username='$u' LIMIT 1");
            if ($result && $row = $result->fetch_assoc()) {
                if (password_verify($password, $row['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id']   = $row['id'];
                    $_SESSION['admin_name'] = $row['full_name'] ?: $row['username'];
                    set_flash('success', 'Welcome back, ' . $row['full_name'] . '!');
                    header('Location: index.php'); exit;
                }
            }
            $error = 'Invalid username or password.';
        } else {
            $error = 'Please fill in all fields.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Menkorer Construction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold:       #E89611;
            --gold-dark:  #B86E00;
            --navy:       #162238;
            --navy-deep:  #0E1729;
            --bg-warm:    #ECE9E2;
            --border-warm:#CEC5B6;
            --text:       #1B1813;
            --text-muted: #5C5347;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; font-family: 'Barlow', sans-serif; overflow: hidden; }

        /* ── TWO-PANEL LAYOUT ── */
        .login-wrapper {
            display: flex;
            height: 100vh;
            width: 100vw;
        }

        /* ── LEFT: BRANDED PANEL ── */
        .login-left-brand {
            flex: 1;
            background: var(--navy-deep);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 48px;
            overflow: hidden;
        }
        /* Blueprint grid */
        .login-left-brand::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(245,166,35,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,166,35,.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }
        /* Hazard stripe at bottom */
        .login-left-brand::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 5px;
            background: repeating-linear-gradient(
                -45deg,
                var(--gold) 0px, var(--gold) 9px,
                var(--navy-deep) 9px, var(--navy-deep) 18px
            );
        }
        .rp-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(245,166,35,.12);
            border: 1px solid rgba(245,166,35,.4);
            color: var(--gold);
            padding: 6px 18px; border-radius: 2px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: .75rem; font-weight: 800;
            letter-spacing: 2.5px; text-transform: uppercase;
            margin-bottom: 28px; position: relative; z-index: 1;
        }
        .rp-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 900;
            font-size: clamp(2rem, 3.5vw, 3rem);
            color: #fff; text-align: center; text-transform: uppercase;
            line-height: 1.1; letter-spacing: -.3px;
            margin-bottom: 16px; position: relative; z-index: 1;
        }
        .rp-title span { color: var(--gold); }
        .rp-desc {
            color: rgba(255,255,255,.55); font-size: .95rem;
            text-align: center; max-width: 420px; line-height: 1.75;
            margin-bottom: 48px; position: relative; z-index: 1;
        }
        .rp-features {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
            width: 100%; max-width: 480px; position: relative; z-index: 1;
        }
        .rp-feat {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(245,166,35,.15);
            border-radius: 4px; padding: 22px 20px; text-align: center;
            transition: all .25s;
        }
        .rp-feat:hover { background: rgba(245,166,35,.10); border-color: rgba(245,166,35,.4); transform: translateY(-3px); }
        .rp-feat i { font-size: 1.6rem; color: var(--gold); margin-bottom: 10px; display: block; }
        .rp-feat span { color: rgba(255,255,255,.8); font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: .88rem; text-transform: uppercase; letter-spacing: .5px; }
        .rp-footer {
            position: absolute; bottom: 24px; left: 0; right: 0;
            text-align: center; color: rgba(255,255,255,.25);
            font-size: .75rem; font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: 1px; text-transform: uppercase; z-index: 1;
        }

        /* ── RIGHT: FORM PANEL ── */
        .login-right-form {
            width: 420px; min-width: 320px; flex-shrink: 0;
            background: var(--bg-warm);
            display: flex; flex-direction: column;
            justify-content: center;
            padding: 48px 44px;
            position: relative; z-index: 2;
            border-left: 1px solid var(--border-warm);
            overflow-y: auto;
        }
        /* Gold top accent */
        .login-right-form::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--gold), var(--gold-dark));
        }

        /* Logo */
        .login-logo {
            display: flex; align-items: center; gap: 14px; margin-bottom: 36px;
        }
        .login-logo .logo-img {
            width: 52px; height: 52px; border-radius: 50%; object-fit: cover;
            border: 2px solid var(--gold); box-shadow: 0 0 0 3px rgba(245,166,35,.2);
            flex-shrink: 0;
        }
        .login-logo .icon-wrap {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: var(--navy-deep); flex-shrink: 0;
        }
        .login-logo-text .name {
            font-family: 'Barlow Condensed', sans-serif; font-weight: 900;
            font-size: .95rem; text-transform: uppercase; letter-spacing: .5px;
            color: var(--navy); display: block; line-height: 1.2;
        }
        .login-logo-text .sub { font-size: .72rem; color: var(--text-muted); display: block; }

        .login-heading {
            font-family: 'Barlow Condensed', sans-serif; font-weight: 900;
            font-size: 2rem; color: var(--navy); line-height: 1.1; margin-bottom: 6px;
        }
        .login-sub { color: var(--text-muted); font-size: .88rem; margin-bottom: 32px; }

        /* Form fields */
        .form-label {
            font-family: 'Barlow Condensed', sans-serif; font-weight: 800;
            font-size: .75rem; text-transform: uppercase; letter-spacing: .8px;
            color: var(--navy); margin-bottom: 5px; display: block;
        }
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid var(--border-warm); border-radius: 3px;
            font-size: .9rem; font-family: 'Barlow', sans-serif;
            background: #fff; color: var(--text); transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            outline: none; border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(245,166,35,.15);
        }
        .input-group { display: flex; }
        .input-icon {
            display: flex; align-items: center; justify-content: center;
            width: 42px; flex-shrink: 0; background: #EDEAE4;
            border: 1.5px solid var(--border-warm); border-right: none;
            border-radius: 3px 0 0 3px; color: var(--text-muted); font-size: .85rem;
        }
        .input-group .form-control { border-radius: 0 3px 3px 0; flex: 1; }
        .toggle-pwd {
            display: flex; align-items: center; justify-content: center;
            width: 42px; flex-shrink: 0; background: #EDEAE4;
            border: 1.5px solid var(--border-warm); border-left: none;
            border-radius: 0 3px 3px 0; color: var(--text-muted); cursor: pointer; transition: background .2s;
        }
        .toggle-pwd:hover { background: var(--gold); color: var(--navy-deep); }
        .input-group-pwd .form-control { border-radius: 0; }
        .mb-field { margin-bottom: 18px; }

        .btn-login {
            width: 100%; padding: 13px;
            background: var(--gold); border: none; border-radius: 3px;
            font-family: 'Barlow Condensed', sans-serif; font-weight: 900;
            font-size: 1rem; letter-spacing: 1px; text-transform: uppercase;
            color: var(--navy-deep); cursor: pointer; transition: all .25s; margin-top: 6px;
        }
        .btn-login:hover { background: var(--gold-dark); transform: translateY(-2px); box-shadow: 0 8px 24px rgba(245,166,35,.4); }

        .error-msg {
            background: rgba(192,57,43,.07); border: 1px solid rgba(192,57,43,.4);
            border-radius: 3px; padding: 10px 14px; color: #C0392B;
            font-size: .82rem; display: flex; align-items: center; gap: 8px; margin-bottom: 18px;
        }
        .back-link { text-align: center; margin-top: 24px; }
        .back-link a {
            color: var(--text-muted); font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700; font-size: .78rem; text-transform: uppercase;
            letter-spacing: .5px; text-decoration: none;
        }
        .back-link a:hover { color: var(--gold-dark); }

        /* Responsive */
        @media (max-width: 768px) {
            .login-left-brand { display: none; }
            .login-right-form  { width: 100%; padding: 36px 28px; border-left: none; }
            html, body { overflow: auto; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    <!-- ══ LEFT: BRANDED PANEL ══ -->
    <div class="login-left-brand">
        <div class="rp-badge"><i class="fas fa-hard-hat"></i> Admin Portal</div>
        <div class="rp-title">Manage Your<br><span>Construction</span><br>Business</div>
        <div class="rp-desc">Upload projects, manage tenders, track your team, and control all site content — all from one powerful dashboard.</div>
        <div class="rp-features">
            <div class="rp-feat"><i class="fas fa-project-diagram"></i><span>Projects</span></div>
            <div class="rp-feat"><i class="fas fa-images"></i><span>Media</span></div>
            <div class="rp-feat"><i class="fas fa-file-contract"></i><span>Tenders</span></div>
            <div class="rp-feat"><i class="fas fa-users"></i><span>Team</span></div>
        </div>
        <div class="rp-footer">Secure &bull; Role-based &bull; Real-time</div>
    </div>

    <!-- ══ RIGHT: FORM PANEL ══ -->
    <div class="login-right-form">

        <!-- Logo -->
        <div class="login-logo">
            <?php if ($_login_logo_src): ?>
            <img src="<?= htmlspecialchars($_login_logo_src) ?>" alt="Logo" class="logo-img">
            <?php else: ?>
            <div class="icon-wrap"><i class="fas fa-hard-hat"></i></div>
            <?php endif; ?>
            <div class="login-logo-text">
                <span class="name"><?= htmlspecialchars($_site_name) ?></span>
                <span class="sub">Admin Panel</span>
            </div>
        </div>

        <div class="login-heading">Welcome back</div>
        <div class="login-sub">Sign in to your admin dashboard to get started.</div>

        <?php if ($error): ?>
        <div class="error-msg">
            <i class="fas fa-exclamation-triangle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <?= csrf_field() ?>
            <div class="mb-field">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <div class="input-icon"><i class="fas fa-user"></i></div>
                    <input type="text" name="username" class="form-control"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="Enter your username" required autofocus>
                </div>
            </div>
            <div class="mb-field">
                <label class="form-label">Password</label>
                <div class="input-group input-group-pwd">
                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                    <input type="password" name="password" id="pwdField"
                           class="form-control" placeholder="Enter your password" required>
                    <button type="button" class="toggle-pwd" id="togglePwd">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Sign In &rarr;
            </button>
        </form>

        <div class="back-link">
            <a href="<?= SITE_URL ?>/"><i class="fas fa-arrow-left me-1"></i>Back to Website</a>
        </div>
    </div><!-- /.login-right-form -->

</div><!-- /.login-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePwd').addEventListener('click', function () {
    var f    = document.getElementById('pwdField');
    var icon = document.getElementById('eyeIcon');
    if (f.type === 'password') { f.type = 'text';     icon.className = 'fas fa-eye-slash'; }
    else                       { f.type = 'password'; icon.className = 'fas fa-eye'; }
});
</script>
</body>
</html>
