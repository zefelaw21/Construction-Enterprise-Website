<?php
$page_title = 'Wipe & Reset';
require_once 'includes/auth.php';

$done    = [];
$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_reset'])) {
    require_csrf('reset.php');

    // Must type the exact confirmation phrase
    $phrase = trim($_POST['confirm_phrase'] ?? '');
    if ($phrase !== 'RESET EVERYTHING') {
        $errors[] = 'Confirmation phrase is wrong. Type exactly: RESET EVERYTHING';
    } else {

        // ── 1. Delete all uploaded files from disk (safely) ──────────
        $upload_dirs = [
            SITE_ROOT . '/uploads/slides/',
            SITE_ROOT . '/uploads/projects/',
            SITE_ROOT . '/uploads/team/',
            SITE_ROOT . '/uploads/certificates/',
            SITE_ROOT . '/uploads/media/',
            SITE_ROOT . '/uploads/tenders/',
        ];
        $file_count = 0;
        foreach ($upload_dirs as $dir) {
            if (!is_dir($dir)) continue;
            $files = glob($dir . '*');
            if ($files) {
                foreach ($files as $file) {
                    if (is_file($file) && basename($file) !== '.htaccess') {
                        unlink($file);
                        $file_count++;
                    }
                }
            }
        }
        $done[] = "Deleted $file_count uploaded files from server.";

        // ── 2. Clear all content tables (keep admin_users) ───────────
        $tables_to_clear = [
            'project_images',
            'projects',
            'slides',
            'stats',
            'services',
            'team',
            'certificates',
            'tenders',
            'jobs',
            'testimonials',
            'contacts',
            'media',
            'partners',
        ];

        $conn->query("SET FOREIGN_KEY_CHECKS=0");
        foreach ($tables_to_clear as $t) {
            if ($conn->query("TRUNCATE TABLE `$t`")) {
                $done[] = "Cleared table: <strong>$t</strong>";
            } else {
                $errors[] = "Failed to clear $t: " . $conn->error;
            }
        }
        $conn->query("SET FOREIGN_KEY_CHECKS=1");

        // ── 3. Reset settings to defaults (keep logo_path) ───────────
        $defaults = [
            ['site_name_en',      'Menkorer Construction',               'መንቆረር ኮንስትራክሽን'],
            ['site_name_am',      'Menkorer Construction',               'መንቆረር ኮንስትራክሽን'],
            ['tagline_en',        'Building the Future of Ethiopia',      'የኢትዮጵያን ወደፊት እየገነባን'],
            ['tagline_am',        'Building the Future of Ethiopia',      'የኢትዮጵያን ወደፊት እየገነባን'],
            ['phone1',            '',                                     ''],
            ['phone2',            '',                                     ''],
            ['email',             '',                                     ''],
            ['address_en',        'Debre Markos, East Gojjam, Ethiopia',  'ደብረ ማርቆስ፣ ምስራቅ ጎጃም፣ ኢትዮጵያ'],
            ['address_am',        'Debre Markos, East Gojjam, Ethiopia',  'ደብረ ማርቆስ፣ ምስራቅ ጎጃም፣ ኢትዮጵያ'],
            ['about_profile_en',  '',                                     ''],
            ['about_profile_am',  '',                                     ''],
            ['about_vision_en',   '',                                     ''],
            ['about_vision_am',   '',                                     ''],
            ['about_mission_en',  '',                                     ''],
            ['about_mission_am',  '',                                     ''],
            ['map_lat',           '10.3333',                              '10.3333'],
            ['map_lng',           '37.7333',                              '37.7333'],
            ['facebook_url',      '#',                                    '#'],
            ['linkedin_url',      '#',                                    '#'],
            ['youtube_url',       '#',                                    '#'],
            ['telegram_url',      '#',                                    '#'],
            ['tiktok_url',        '#',                                    '#'],
            ['instagram_url',     '#',                                    '#'],
            ['twitter_url',       '#',                                    '#'],
            ['whatsapp_number',   '#',                                    '#'],
            ['about_image',       '', ''],
            ['footer_text_en',    '© ' . date('Y') . ' Menkorer Construction. All Rights Reserved.',
                                  '© ' . date('Y') . ' መንቆረር ኮንስትራክሽን። መብቱ በህግ የተጠበቀ ነው።'],
        ];

        foreach ($defaults as $d) {
            $k  = $conn->real_escape_string($d[0]);
            $ve = $conn->real_escape_string($d[1]);
            $va = $conn->real_escape_string($d[2]);
            $conn->query("UPDATE settings SET setting_value_en='$ve', setting_value_am='$va' WHERE setting_key='$k'");
        }
        $done[] = 'Reset all site settings to defaults (logo preserved).';

        if (empty($errors)) {
            $success = true;
            set_flash('success', 'Full reset completed. The site has been wiped clean.');
        }
    }
}

require_once 'includes/header.php';
?>

<div class="row justify-content-center">
<div class="col-lg-7">

    <?php if ($success): ?>
    <!-- Success State -->
    <div style="background:var(--card);border:2px solid #27ae60;border-radius:4px;padding:36px;text-align:center;">
        <div style="width:70px;height:70px;background:#27ae60;border-radius:50%;
                    display:flex;align-items:center;justify-content:center;
                    margin:0 auto 16px;font-size:1.8rem;color:#fff;">
            <i class="fas fa-check"></i>
        </div>
        <h3 style="color:#27ae60;margin-bottom:10px;">Reset Complete</h3>
        <p style="color:var(--text);margin-bottom:6px;">All content has been wiped. Your admin account is untouched.</p>
        <hr style="margin:20px 0;">
        <div style="text-align:left;background:var(--bg-alt);border-radius:4px;padding:16px;">
            <p class="fw-bold mb-2" style="font-size:.85rem;text-transform:uppercase;color:var(--text-muted);">What was cleared:</p>
            <?php foreach ($done as $d): ?>
            <div style="font-size:.85rem;color:var(--text);padding:3px 0;">
                <i class="fas fa-check-circle text-success me-2"></i><?= $d ?>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-3 justify-content-center mt-4">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
            </a>
            <a href="settings.php" class="btn btn-outline-secondary">
                <i class="fas fa-cog me-2"></i>Update Settings
            </a>
        </div>
    </div>

    <?php else: ?>

    <!-- Warning Card -->
    <div style="background:var(--card);border:2px solid #F5A623;border-radius:4px;padding:28px;margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;">
            <div style="width:52px;height:52px;background:#F5A623;border-radius:4px;
                        display:flex;align-items:center;justify-content:center;
                        font-size:1.4rem;color:#fff;flex-shrink:0;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <h4 style="margin:0 0 4px;color:#c0392b;">Danger Zone — Wipe &amp; Reset</h4>
                <p style="margin:0;font-size:.875rem;color:#666;">This action is permanent and cannot be undone.</p>
            </div>
        </div>
        <hr style="border-color:var(--border);margin:16px 0;">
        <p class="fw-bold mb-2" style="font-size:.85rem;">This will permanently delete:</p>
        <div class="row g-2">
            <?php
            $items = [
                ['fas fa-images','All hero slides'],
                ['fas fa-chart-bar','All quick stats'],
                ['fas fa-tools','All services'],
                ['fas fa-project-diagram','All projects + images'],
                ['fas fa-users','All team members'],
                ['fas fa-certificate','All certificates'],
                ['fas fa-file-contract','All tenders'],
                ['fas fa-briefcase','All job openings'],
                ['fas fa-quote-left','All testimonials'],
                ['fas fa-envelope','All contact messages'],
                ['fas fa-photo-video','All media library files'],
                ['fas fa-hdd','All uploaded files on server'],
            ];
            foreach ($items as $item): ?>
            <div class="col-6">
                <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:#c0392b;padding:4px 0;">
                    <i class="<?= $item[0] ?>" style="width:16px;"></i> <?= $item[1] ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <hr style="border-color:var(--border);margin:16px 0;">
        <div style="background:var(--card);border-radius:3px;padding:12px;border:1px solid var(--border);">
            <div style="display:flex;align-items:center;gap:8px;font-size:.85rem;color:#27ae60;">
                <i class="fas fa-shield-alt"></i>
                <strong>Will NOT be deleted:</strong>
                Admin username, password, logo, and site name.
            </div>
        </div>
    </div>

    <!-- Errors -->
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
        <div><i class="fas fa-times-circle me-2"></i><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Confirmation Form -->
    <div class="card rounded-3">
        <div class="card-header py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-keyboard me-2 text-danger"></i>Confirm Reset
            </h6>
        </div>
        <div class="card-body p-4">
            <p style="font-size:.875rem;color:#2c3e50;margin-bottom:16px;">
                To confirm, type <strong style="color:#c0392b;font-family:monospace;
                background:#fdf3f3;padding:2px 8px;border-radius:4px;">RESET EVERYTHING</strong> in the box below:
            </p>
            <form method="POST" id="resetForm">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <input type="text" name="confirm_phrase" id="confirmPhrase"
                           class="form-control"
                           placeholder="Type: RESET EVERYTHING"
                           autocomplete="off"
                           style="font-family:monospace;font-size:.9rem;
                                  border:2px solid var(--border);border-radius:3px;">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="understandCheck" required>
                    <label class="form-check-label" for="understandCheck" style="font-size:.875rem;">
                        I understand this action is <strong>permanent</strong> and
                        <strong>cannot be reversed</strong>.
                    </label>
                </div>
                <input type="hidden" name="confirm_reset" value="1">
                <button type="submit" id="resetBtn" class="btn btn-danger w-100" disabled
                        style="border-radius:3px;padding:11px;font-weight:600;">
                    <i class="fas fa-trash-alt me-2"></i>Wipe Everything &amp; Reset
                </button>
            </form>
        </div>
    </div>

    <div class="mt-3 text-center">
        <a href="index.php" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Cancel — Go Back to Dashboard
        </a>
    </div>

    <?php endif; ?>

</div>
</div>

<?php
$extra_scripts = '<script>
// Enable the reset button only when phrase matches AND checkbox is checked
var phraseInput   = document.getElementById("confirmPhrase");
var checkBox      = document.getElementById("understandCheck");
var resetBtn      = document.getElementById("resetBtn");

function checkReady() {
    if (!phraseInput || !checkBox || !resetBtn) return;
    var ok = phraseInput.value.trim() === "RESET EVERYTHING" && checkBox.checked;
    resetBtn.disabled = !ok;
    resetBtn.style.opacity = ok ? "1" : "0.5";
}

if (phraseInput) phraseInput.addEventListener("input", checkReady);
if (checkBox)    checkBox.addEventListener("change", checkReady);

// Extra confirm on submit
var resetForm = document.getElementById("resetForm");
if (resetForm) {
    resetForm.addEventListener("submit", function(e) {
        if (!confirm("FINAL WARNING: This will permanently delete ALL content. Are you absolutely sure?")) {
            e.preventDefault();
        }
    });
}
</script>';

require_once 'includes/footer.php';
?>

