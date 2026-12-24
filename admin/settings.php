<?php
$page_title = 'Site Settings';
require_once 'includes/auth.php';

// ── Handle POST ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('settings.php');

    // Logo upload
    if (!empty($_FILES['logo_file']['name'])) {
        $res = upload_file($_FILES['logo_file'], SITE_ROOT . '/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            $old = $conn->query("SELECT setting_value_en FROM settings WHERE setting_key='logo_path'")->fetch_row()[0] ?? '';
            if ($old && strpos($old,'http')===false) safe_delete_file(SITE_ROOT . '/' . $old);
            $lp = $conn->real_escape_string('uploads/media/' . $res['filename']);
            $conn->query("INSERT INTO settings (setting_key,setting_value_en,setting_value_am) VALUES ('logo_path','$lp','$lp') ON DUPLICATE KEY UPDATE setting_value_en='$lp',setting_value_am='$lp'");
        } else { set_flash('error', 'Logo upload failed: ' . $res['error']); header('Location: settings.php'); exit; }
    }

    // About image upload — file takes priority; URL field is fallback
    if (!empty($_FILES['about_image_file']['name'])) {
        $res = upload_file($_FILES['about_image_file'], SITE_ROOT . '/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            $old_ai = $conn->query("SELECT setting_value_en FROM settings WHERE setting_key='about_image'")->fetch_row()[0] ?? '';
            if ($old_ai && strpos($old_ai, 'http') === false) safe_delete_file(SITE_ROOT . '/' . $old_ai);
            $ai = $conn->real_escape_string('uploads/media/' . $res['filename']);
            $conn->query("INSERT INTO settings (setting_key,setting_value_en,setting_value_am)
                          VALUES ('about_image','$ai','$ai')
                          ON DUPLICATE KEY UPDATE setting_value_en='$ai',setting_value_am='$ai'");
        } else {
            set_flash('error', 'About image upload failed: ' . $res['error']);
            header('Location: settings.php'); exit;
        }
    } elseif (!empty(trim($_POST['f_about_image'] ?? ''))) {
        // No file — save the URL typed in the text field
        $ai = $conn->real_escape_string(trim($_POST['f_about_image']));
        $conn->query("INSERT INTO settings (setting_key,setting_value_en,setting_value_am)
                      VALUES ('about_image','$ai','$ai')
                      ON DUPLICATE KEY UPDATE setting_value_en='$ai',setting_value_am='$ai'");
    }
    // If both are empty → leave the existing about_image value untouched

    // Logo delete
    if (isset($_POST['delete_logo'])) {
        $old = $conn->query("SELECT setting_value_en FROM settings WHERE setting_key='logo_path'")->fetch_row()[0] ?? '';
        if ($old && strpos($old,'http')===false) safe_delete_file(SITE_ROOT . '/' . $old);
        $conn->query("UPDATE settings SET setting_value_en='',setting_value_am='' WHERE setting_key='logo_path'");
        set_flash('success', 'Logo removed.'); header('Location: settings.php'); exit;
    }
    // Save all text settings
    // Format: field name in form = "key__en" or "key__am" (double underscore to avoid conflicts)
    $all_keys = [
        'site_name_en','tagline_en',
        'address_en',
        'about_profile_en','about_vision_en','about_mission_en',
        'phone1','phone2','email',
        'map_lat','map_lng',
        'facebook_url','linkedin_url','youtube_url',
        'telegram_url','tiktok_url','instagram_url','twitter_url','whatsapp_number',
        'footer_text_en',
        // NOTE: about_image is handled separately above — NOT in this loop
    ];
    $single = ['phone1','phone2','email','map_lat','map_lng',
               'facebook_url','linkedin_url','youtube_url',
               'telegram_url','tiktok_url','instagram_url','twitter_url','whatsapp_number'];

    foreach ($all_keys as $key) {
        $k = $conn->real_escape_string($key);
        if (in_array($key, $single)) {
            $v = $conn->real_escape_string(trim($_POST['f_'.$key] ?? ''));
            $conn->query("INSERT INTO settings (setting_key,setting_value_en,setting_value_am)
                          VALUES ('$k','$v','$v')
                          ON DUPLICATE KEY UPDATE setting_value_en='$v', setting_value_am='$v'");
        } else {
            $v_en = $conn->real_escape_string(trim($_POST['f_'.$key.'_en'] ?? ''));
            $v_am = $conn->real_escape_string(trim($_POST['f_'.$key.'_am'] ?? ''));
            $conn->query("INSERT INTO settings (setting_key,setting_value_en,setting_value_am)
                          VALUES ('$k','$v_en','$v_am')
                          ON DUPLICATE KEY UPDATE setting_value_en='$v_en', setting_value_am='$v_am'");
        }
    }

    set_flash('success', 'Settings saved successfully.');
    header('Location: settings.php'); exit;
}

// ── Load current settings ──────────────────────────────────
$s = get_settings($conn);
$current_logo = $s['logo_path']['en'] ?? '';

// Helper: get current value safely
function cv(array $s, string $key, string $lang = 'en'): string {
    return htmlspecialchars($s[$key][$lang] ?? '', ENT_QUOTES, 'UTF-8');
}

require_once 'includes/header.php';
?>

<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="row g-4">

    <!-- ── Logo ─────────────────────────────────────────── -->
    <div class="col-12">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-image me-2 text-primary"></i>Site Logo</h6>
            </div>
            <div class="card-body p-4">
                <div class="row align-items-center g-4">
                    <div class="col-md-3 text-center">
                        <?php if ($current_logo):
                            $logo_src = (strpos($current_logo,'http')===0) ? $current_logo : SITE_URL.'/'.$current_logo;
                        ?>
                        <div style="background:var(--navy-deep);padding:16px;border-radius:4px;display:inline-block;">
                            <img src="<?= htmlspecialchars($logo_src) ?>" id="logoPreview"
                                 style="max-height:70px;max-width:200px;object-fit:contain;" alt="Logo">
                        </div>
                        <p class="text-success mt-2 mb-0" style="font-size:.8rem;">
                            <i class="fas fa-check-circle me-1"></i>Logo uploaded
                        </p>
                        <?php else: ?>
                        <div style="background:var(--bg-alt);border:2px dashed var(--border);border-radius:4px;padding:28px;">
                            <i class="fas fa-image fa-3x text-muted opacity-25 d-block mb-2"></i>
                            <small class="text-muted">No logo yet</small>
                        </div>
                        <img id="logoPreview" src="" style="display:none;max-height:70px;margin-top:10px;">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-9">
                        <label class="form-label fw-semibold">Upload New Logo</label>
                        <input type="file" name="logo_file" class="form-control mb-2"
                               accept="image/png,image/jpeg,image/gif,image/webp"
                               data-preview="logoPreview">
                        <small class="text-muted d-block mb-3">
                            Recommended: PNG with transparent background, min 200×60px.
                        </small>
                        <?php if ($current_logo): ?>
                        <button type="submit" name="delete_logo" value="1"
                                class="btn btn-sm btn-outline-danger btn-delete-confirm">
                            <i class="fas fa-trash me-1"></i>Remove Logo
                        </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── General ──────────────────────────────────────── -->
    <div class="col-12">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-globe me-2 text-primary"></i>General Information</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Site Name (English)</label>
                        <input type="text" name="f_site_name_en_en" class="form-control"
                               value="<?= cv($s,'site_name_en','en') ?>"
                               placeholder="Menkorer Construction">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Site Name (አማርኛ)</label>
                        <input type="text" name="f_site_name_en_am" class="form-control"
                               value="<?= cv($s,'site_name_en','am') ?>"
                               placeholder="መንቆረር ኮንስትራክሽን">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tagline (English)</label>
                        <input type="text" name="f_tagline_en_en" class="form-control"
                               value="<?= cv($s,'tagline_en','en') ?>"
                               placeholder="Building the Future of Ethiopia">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tagline (አማርኛ)</label>
                        <input type="text" name="f_tagline_en_am" class="form-control"
                               value="<?= cv($s,'tagline_en','am') ?>"
                               placeholder="የኢትዮጵያን ወደፊት እየገነባን">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Contact Info ─────────────────────────────────── -->
    <div class="col-12">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-phone me-2 text-success"></i>Contact Information</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Phone 1</label>
                        <input type="text" name="f_phone1" class="form-control"
                               value="<?= cv($s,'phone1') ?>" placeholder="+251 91X XXX XXXX">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Phone 2</label>
                        <input type="text" name="f_phone2" class="form-control"
                               value="<?= cv($s,'phone2') ?>" placeholder="+251 91X XXX XXXX">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email</label>
                        <input type="email" name="f_email" class="form-control"
                               value="<?= cv($s,'email') ?>" placeholder="info@menkorer.com">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address (English)</label>
                        <input type="text" name="f_address_en_en" class="form-control"
                               value="<?= cv($s,'address_en','en') ?>"
                               placeholder="Debre Markos, Amhara, Ethiopia">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Address (አማርኛ)</label>
                        <input type="text" name="f_address_en_am" class="form-control"
                               value="<?= cv($s,'address_en','am') ?>"
                               placeholder="ደብረ ማርቆስ፣ አማራ፣ ኢትዮጵያ">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Map Latitude</label>
                        <input type="text" name="f_map_lat" class="form-control"
                               value="<?= cv($s,'map_lat') ?>" placeholder="10.3333">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Map Longitude</label>
                        <input type="text" name="f_map_lng" class="form-control"
                               value="<?= cv($s,'map_lng') ?>" placeholder="37.7333">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Social Media ─────────────────────────────────────── -->
    <div class="col-12">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-share-alt me-2 text-info"></i>Social Media Links</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-facebook me-1" style="color:#1877f2;"></i>Facebook URL</label>
                        <input type="text" name="f_facebook_url" class="form-control" value="<?= cv($s,'facebook_url') ?>" placeholder="https://facebook.com/menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-telegram me-1" style="color:#0088cc;"></i>Telegram URL</label>
                        <input type="text" name="f_telegram_url" class="form-control" value="<?= cv($s,'telegram_url') ?>" placeholder="https://t.me/menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-tiktok me-1"></i>TikTok URL</label>
                        <input type="text" name="f_tiktok_url" class="form-control" value="<?= cv($s,'tiktok_url') ?>" placeholder="https://tiktok.com/@menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-instagram me-1" style="color:#e1306c;"></i>Instagram URL</label>
                        <input type="text" name="f_instagram_url" class="form-control" value="<?= cv($s,'instagram_url') ?>" placeholder="https://instagram.com/menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-twitter me-1" style="color:#1da1f2;"></i>Twitter / X URL</label>
                        <input type="text" name="f_twitter_url" class="form-control" value="<?= cv($s,'twitter_url') ?>" placeholder="https://twitter.com/menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-linkedin me-1" style="color:#0077b5;"></i>LinkedIn URL</label>
                        <input type="text" name="f_linkedin_url" class="form-control" value="<?= cv($s,'linkedin_url') ?>" placeholder="https://linkedin.com/company/menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-youtube me-1" style="color:#ff0000;"></i>YouTube URL</label>
                        <input type="text" name="f_youtube_url" class="form-control" value="<?= cv($s,'youtube_url') ?>" placeholder="https://youtube.com/@menkorer">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label"><i class="fab fa-whatsapp me-1" style="color:#25d366;"></i>WhatsApp Number</label>
                        <input type="text" name="f_whatsapp_number" class="form-control" value="<?= cv($s,'whatsapp_number') ?>" placeholder="+251918000000">
                        <small class="text-muted">Include country code, no spaces</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── About Us Content ─────────────────────────────── -->
    <div class="col-12">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-building me-2 text-warning"></i>About Us Content</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">

                    <!-- About Image -->
                    <div class="col-12">
                        <div class="row align-items-center g-3">
                            <div class="col-md-3">
                                <?php
                                $ai = $s['about_image']['en'] ?? '';
                                if ($ai && strpos($ai, 'http') === false) {
                                    $ai_src = SITE_URL . '/' . $ai;   // local upload — prepend base URL
                                } elseif ($ai) {
                                    $ai_src = $ai;                     // already an http URL
                                } else {
                                    $ai_src = 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=400&q=80';
                                }
                                ?>
                                <img src="<?= htmlspecialchars($ai_src) ?>" id="aboutImgPreview"
                                     style="width:100%;height:120px;object-fit:cover;border-radius:4px;border:2px solid var(--border);">
                            </div>
                            <div class="col-md-9">
                                <label class="form-label fw-semibold">About Us Section Image</label>
                                <input type="file" name="about_image_file" class="form-control mb-2"
                                       accept="image/*" data-preview="aboutImgPreview">
                                <small class="text-muted">This image appears on the About Us page. Or enter a URL below:</small>
                                <input type="text" name="f_about_image" class="form-control mt-1"
                                       value="<?= cv($s,'about_image') ?>"
                                       placeholder="https://... or leave blank to keep uploaded image">
                            </div>
                        </div>
                    </div>

                    <!-- Company Profile -->
                    <div class="col-12">
                        <div style="background:var(--card);border-radius:4px;padding:16px;border:1px solid var(--border);">
                            <p class="fw-semibold mb-1" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;color:#5a6478;">
                                Current Company Profile (EN)
                            </p>
                            <p style="font-size:.875rem;color:#2c3e50;margin:0;line-height:1.6;">
                                <?= cv($s,'about_profile_en','en') ?: '<span class="text-muted fst-italic">Not set yet</span>' ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Company Profile (English)</label>
                        <textarea name="f_about_profile_en_en" class="form-control" rows="5"
                                  placeholder="Write your company profile in English..."><?= cv($s,'about_profile_en','en') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Company Profile (አማርኛ)</label>
                        <textarea name="f_about_profile_en_am" class="form-control" rows="5"
                                  placeholder="የኩባንያ መረጃ በአማርኛ..."><?= cv($s,'about_profile_en','am') ?></textarea>
                    </div>

                    <!-- Vision -->
                    <div class="col-12">
                        <div style="background:var(--card);border-radius:4px;padding:16px;border:1px solid var(--border);">
                            <p class="fw-semibold mb-1" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;color:#166534;">
                                <i class="fas fa-eye me-1"></i> Current Vision (EN)
                            </p>
                            <p style="font-size:.875rem;color:#2c3e50;margin:0;line-height:1.6;">
                                <?= cv($s,'about_vision_en','en') ?: '<span class="text-muted fst-italic">Not set yet</span>' ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vision (English)</label>
                        <textarea name="f_about_vision_en_en" class="form-control" rows="3"
                                  placeholder="Our vision statement..."><?= cv($s,'about_vision_en','en') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Vision (አማርኛ)</label>
                        <textarea name="f_about_vision_en_am" class="form-control" rows="3"
                                  placeholder="ራዕያችን..."><?= cv($s,'about_vision_en','am') ?></textarea>
                    </div>

                    <!-- Mission -->
                    <div class="col-12">
                        <div style="background:var(--card);border-radius:4px;padding:16px;border:1px solid var(--border);">
                            <p class="fw-semibold mb-1" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;color:#92400e;">
                                <i class="fas fa-bullseye me-1"></i> Current Mission (EN)
                            </p>
                            <p style="font-size:.875rem;color:#2c3e50;margin:0;line-height:1.6;">
                                <?= cv($s,'about_mission_en','en') ?: '<span class="text-muted fst-italic">Not set yet</span>' ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mission (English)</label>
                        <textarea name="f_about_mission_en_en" class="form-control" rows="3"
                                  placeholder="Our mission statement..."><?= cv($s,'about_mission_en','en') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mission (አማርኛ)</label>
                        <textarea name="f_about_mission_en_am" class="form-control" rows="3"
                                  placeholder="ተልዕኮአችን..."><?= cv($s,'about_mission_en','am') ?></textarea>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ── Footer ───────────────────────────────────────── -->
    <div class="col-12">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-copyright me-2 text-secondary"></i>Footer</h6>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Copyright Text (English)</label>
                        <input type="text" name="f_footer_text_en_en" class="form-control"
                               value="<?= cv($s,'footer_text_en','en') ?>"
                               placeholder="© 2025 Menkorer Construction. All Rights Reserved.">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Copyright Text (አማርኛ)</label>
                        <input type="text" name="f_footer_text_en_am" class="form-control"
                               value="<?= cv($s,'footer_text_en','am') ?>"
                               placeholder="© 2025 መንቆረር ኮንስትራክሽን። መብቱ በህግ የተጠበቀ ነው።">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Save Button ──────────────────────────────────── -->
    <div class="col-12 pb-4">
        <button type="submit" class="btn btn-primary btn-lg px-5">
            <i class="fas fa-save me-2"></i>Save All Settings
        </button>
        <span class="text-muted ms-3" style="font-size:.875rem;">
            Changes are applied to the live site immediately.
        </span>
    </div>

</div>
</form>

<?php require_once 'includes/footer.php'; ?>

