<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';
$page_title = $_en ? 'Contact Us' : 'ያናጋኑን';

// Pre-fill from tender/job link
$pre_type  = isset($_GET['re'])    ? htmlspecialchars(strip_tags($_GET['re']))    : '';
$pre_title = isset($_GET['title']) ? htmlspecialchars(strip_tags($_GET['title'])) : '';

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $errors[] = $_en ? 'Security check failed. Please refresh and try again.' : 'የደህንነት ማረጋገጫ አልተሳካም። እባክዎ እንደገና ይሞክሩ።';
    } else {
        $full_name   = trim($_POST['full_name'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $phone       = trim($_POST['phone'] ?? '');
        $company     = trim($_POST['company'] ?? '');
        $project_type= trim($_POST['project_type'] ?? '');
        $message     = trim($_POST['message'] ?? '');

        if (!$full_name) $errors[] = $_en ? 'Full name is required.' : 'ሙሉ ስም ያስፈልጋል።';
        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = $_en ? 'Invalid email address.' : 'ልክ ያልሆነ ኢሜይል ዝርዝር።';
        if (!$message || mb_strlen($message) < 10) $errors[] = $_en ? 'Please enter a message (at least 10 characters).' : 'እባክዎ መልዕክት ያስገቡ (ቢያንስ 10 ፊደሎች)።';

        if (empty($errors)) {
            $fn  = $conn->real_escape_string($full_name);
            $em  = $conn->real_escape_string($email);
            $ph  = $conn->real_escape_string($phone);
            $co  = $conn->real_escape_string($company);
            $pt  = $conn->real_escape_string($project_type);
            $msg = $conn->real_escape_string($message);
            $conn->query("INSERT INTO contacts (full_name,email,phone,company,project_type,message)
                          VALUES ('$fn','$em','$ph','$co','$pt','$msg')");
            $success = true;
        }
    }
}

$map_lat = '10.3333';
$map_lng  = '37.7333';

require_once 'includes/header.php';

// Read map coords from settings AFTER header loads $_s
$map_lat = ls($_s, 'map_lat') ?: '10.3333';
$map_lng = ls($_s, 'map_lng') ?: '37.7333';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en?'Get in Touch':'ያናጋኑን' ?></span>
        <h1><?= $_en?'Contact Menkorer Construction':'መንቆረር ኮንስትራክሽን ያናጋሩ' ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item active"><?= $_en?'Contact':'ያናጋኑን' ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">

            <!-- Contact Info -->
            <div class="col-lg-4" data-aos="fade-right">
                <h3 style="margin-bottom:8px;"><?= $_en?'Reach Us Directly':'በቀጥታ ያናጋሩን' ?></h3>
                <p style="color:var(--text-muted);margin-bottom:32px;">
                    <?= $_en?'We respond to all inquiries within 24 hours during business days.'
                             :'በሥራ ቀናት ሁሉንም ጥያቄዎች በ24 ሰዓት ውስጥ እንመልሳለን።' ?>
                </p>

                <!-- Phone -->
                <?php if (ls($_s,'phone1')): ?>
                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <div style="font-weight:700;margin-bottom:2px;"><?= $_en?'Phone':'ስልክ' ?></div>
                        <a href="tel:<?= htmlspecialchars(ls($_s,'phone1')) ?>" style="color:var(--text-muted);font-size:.9rem;">
                            <?= htmlspecialchars(ls($_s,'phone1')) ?>
                        </a>
                        <?php if (ls($_s,'phone2')): ?>
                        <br>
                        <a href="tel:<?= htmlspecialchars(ls($_s,'phone2')) ?>" style="color:var(--text-muted);font-size:.9rem;">
                            <?= htmlspecialchars(ls($_s,'phone2')) ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Email -->
                <?php if (ls($_s,'email')): ?>
                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div style="font-weight:700;margin-bottom:2px;"><?= $_en?'Email':'ኢሜይል' ?></div>
                        <a href="mailto:<?= htmlspecialchars(ls($_s,'email')) ?>" style="color:var(--text-muted);font-size:.9rem;">
                            <?= htmlspecialchars(ls($_s,'email')) ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Address -->
                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <div style="font-weight:700;margin-bottom:2px;"><?= $_en?'Head Office':'ዋና ጽ/ቤት' ?></div>
                        <p style="color:var(--text-muted);font-size:.9rem;margin:0;line-height:1.6;">
                            <?= htmlspecialchars(ls($_s,'address_en')) ?>
                        </p>
                    </div>
                </div>

                <!-- Hours -->
                <div class="contact-info-item">
                    <div class="icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <div style="font-weight:700;margin-bottom:4px;"><?= $_en?'Office Hours':'የቢሮ ሰዓት' ?></div>
                        <div style="color:var(--text-muted);font-size:.875rem;">
                            <?= $_en?'Monday – Friday: 8:00 AM – 5:00 PM':'ሰኞ – አርብ: 8:00 ሰዓት – 5:00 ሰዓት' ?>
                            <br><?= $_en?'Saturday: 8:00 AM – 12:00 PM':'ቅዳሜ: 8:00 ሰዓት – 12:00 ሰዓት' ?>
                        </div>
                    </div>
                </div>

                <!-- Social -->
                <div class="mt-4">
                    <div style="font-weight:700;margin-bottom:12px;"><?= $_en?'Follow Us':'ይከተሉን' ?></div>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php
                        $socials = [
                            ['facebook_url',    'fab fa-facebook-f',  'Facebook'],
                            ['telegram_url',    'fab fa-telegram',    'Telegram'],
                            ['instagram_url',   'fab fa-instagram',   'Instagram'],
                            ['tiktok_url',      'fab fa-tiktok',      'TikTok'],
                            ['twitter_url',     'fab fa-twitter',     'Twitter'],
                            ['linkedin_url',    'fab fa-linkedin-in', 'LinkedIn'],
                            ['youtube_url',     'fab fa-youtube',     'YouTube'],
                        ];
                        foreach ($socials as $s):
                            $url = safe_url(ls($_s, $s[0]), '');
                            if ($url !== ''): ?>
                        <a href="<?= e($url) ?>" target="_blank" rel="noopener"
                           style="width:40px;height:40px;background:var(--gold);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:var(--navy-deep);transition:var(--transition);"
                           onmouseover="this.style.background='var(--gold-dark)'"
                           onmouseout="this.style.background='var(--gold)'"
                           aria-label="<?= $s[2] ?>">
                            <i class="<?= $s[1] ?>"></i>
                        </a>
                        <?php endif; endforeach;
                        // WhatsApp — separate because it needs number formatting
                        $wa = ls($_s, 'whatsapp_number');
                        if ($wa && $wa !== '#'):
                            $wa_clean = preg_replace('/[^0-9+]/', '', $wa);
                        ?>
                        <a href="https://wa.me/<?= htmlspecialchars($wa_clean) ?>" target="_blank" rel="noopener"
                           style="width:40px;height:40px;background:var(--gold);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:var(--navy-deep);transition:var(--transition);"
                           onmouseover="this.style.background='var(--gold-dark)'"
                           onmouseout="this.style.background='var(--gold)'"
                           aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8" data-aos="fade-left">
                <?php if ($success): ?>
                <div style="background:#f0faf4;border:2px solid #2E7D32;border-radius:var(--radius);padding:40px;text-align:center;">
                    <div style="width:70px;height:70px;background:#2E7D32;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:1.8rem;color:#fff;">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3 style="color:#2E7D32;margin-bottom:10px;"><?= $_en?'Message Sent!':'መልዕክቱ ተላኩ!' ?></h3>
                    <p style="color:var(--text-muted);">
                        <?= $_en?'Thank you for reaching out. Our team will contact you within 24 hours.'
                                 :'ለማናገርዎ እናመሰግናለን። ቡድናችን በ24 ሰዓት ውስጥ ያናጋርዎታል።' ?>
                    </p>
                    <a href="contact.php" class="btn-mk btn-mk-primary mt-3">
                        <i class="fas fa-paper-plane"></i><?= $_en?'Send Another Message':'ሌላ መልዕክት ይላኩ' ?>
                    </a>
                </div>
                <?php else: ?>

                <div style="background:var(--bg-card);border-radius:var(--radius);box-shadow:var(--shadow-lg);padding:28px;border:1px solid var(--border-light);">
                    <h4 style="margin-bottom:4px;font-size:1.1rem;"><?= $_en?'Send Us a Message':'መልዕክት ይላኩልን' ?></h4>
                    <p style="color:var(--text-muted);margin-bottom:18px;font-size:.85rem;">
                        <?= $_en?'Fill out the form below and we\'ll get back to you promptly.'
                                 :'ከታቸውን ቅጽ ይሙሉ እናም ቶሎ ምላሽ እንሰጣለን።' ?>
                    </p>

                    <?php if (!empty($errors)): ?>
                    <div style="background:#fdf3f3;border:1px solid #f5c6cb;border-radius:8px;padding:10px 14px;margin-bottom:14px;">
                        <?php foreach ($errors as $e): ?>
                        <div style="color:#c0392b;font-size:.82rem;"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <form method="POST" id="contactForm" class="contact-form">
                        <?= csrf_field() ?>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label" style="font-size:.82rem;margin-bottom:3px;"><?= $_en?'Full Name':'ሙሉ ስም' ?> <span style="color:#e74c3c">*</span></label>
                                <input type="text" name="full_name" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                                       placeholder="<?= $_en?'Your full name':'ሙሉ ስምዎ' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="font-size:.82rem;margin-bottom:3px;"><?= $_en?'Phone Number':'ስልክ ቁጥር' ?></label>
                                <input type="tel" name="phone" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                                       placeholder="+251 91X XXX XXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="font-size:.82rem;margin-bottom:3px;"><?= $_en?'Email Address':'ኢሜይል ዝርዝር' ?></label>
                                <input type="email" name="email" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                       placeholder="example@email.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" style="font-size:.82rem;margin-bottom:3px;"><?= $_en?'Company / Organization':'ድርጅት' ?></label>
                                <input type="text" name="company" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($_POST['company'] ?? '') ?>"
                                       placeholder="<?= $_en?'Your company name':'ድርጅትዎ ስም' ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="font-size:.82rem;margin-bottom:3px;"><?= $_en?'Project Type / Service Needed':'የፕሮጀክት አይነት' ?></label>
                                <select name="project_type" class="form-select form-select-sm">
                                    <option value=""><?= $_en?'Select a service...':'አገልግሎት ይምረጡ...' ?></option>
                                    <option value="Road Construction" <?= ($pre_type==='tender' || ($_POST['project_type']??'')==='Road Construction') ? 'selected':'' ?>><?= $_en?'Road Construction':'የመንገድ ግንባታ' ?></option>
                                    <option value="Building Construction" <?= ($_POST['project_type']??'')==='Building Construction'?'selected':'' ?>><?= $_en?'Building Construction':'ህንፃ ግንባታ' ?></option>
                                    <option value="Earthworks" <?= ($_POST['project_type']??'')==='Earthworks'?'selected':'' ?>><?= $_en?'Earthworks':'የምድር ሥራ' ?></option>
                                    <option value="Machinery Rental" <?= ($_POST['project_type']??'')==='Machinery Rental'?'selected':'' ?>><?= $_en?'Machinery Rental':'ማሽነሪ ኪራይ' ?></option>
                                    <option value="Drainage Works" <?= ($_POST['project_type']??'')==='Drainage Works'?'selected':'' ?>><?= $_en?'Drainage Works':'ፍሳሽ ሥራ' ?></option>
                                    <option value="Tender Inquiry" <?= $pre_type==='tender'?'selected':'' ?>><?= $_en?'Tender Inquiry':'ጨረታ ጥያቄ' ?></option>
                                    <option value="Other" <?= ($_POST['project_type']??'')==='Other'?'selected':'' ?>><?= $_en?'Other':'ሌላ' ?></option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label" style="font-size:.82rem;margin-bottom:3px;"><?= $_en?'Message':'መልዕክት' ?> <span style="color:#e74c3c">*</span></label>
                                <textarea name="message" class="form-control form-control-sm" rows="3" required
                                          placeholder="<?= $_en?'Describe your project or inquiry...'
                                                               :'ፕሮጀክትዎን ወይም ጥያቄዎን ይግለጹ...' ?>"><?= htmlspecialchars($_POST['message'] ?? ($pre_title ? "Re: $pre_title\n\n" : '')) ?></textarea>
                            </div>
                            <div class="col-12 mt-1">
                                <button type="submit" class="btn-mk btn-mk-primary" style="width:100%;justify-content:center;padding:11px;">
                                    <i class="fas fa-paper-plane"></i>
                                    <?= $_en?'Send Message':'መልዕክት ላክ' ?>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Map -->
        <div class="mt-5" data-aos="fade-up">
            <div class="d-flex justify-content-between align-items-center mb-3" style="flex-wrap:wrap;gap:10px;">
                <h3 style="margin:0;"><?= $_en?'Find Our Office':'ቢሯችንን ያግኙ' ?></h3>
                <a href="https://www.google.com/maps?q=<?= urlencode($map_lat) ?>,<?= urlencode($map_lng) ?>"
                   target="_blank" rel="noopener"
                   class="btn-mk btn-mk-outline-dark" style="padding:7px 14px;font-size:.8rem;">
                    <i class="fas fa-external-link-alt me-1"></i>
                    <?= $_en ? 'Open in Google Maps' : 'በጎግል ካርታ ይክፈቱ' ?>
                </a>
            </div>
        <div style="position:relative;border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow);">
                <div id="contactMap" style="height:400px;"></div>
                <!-- Clickable overlay to open Google Maps -->
                <a href="https://www.google.com/maps?q=<?= $map_lat ?>,<?= $map_lng ?>"
                   target="_blank" rel="noopener"
                   style="position:absolute;bottom:12px;left:12px;background:#fff;border-radius:8px;
                          padding:8px 14px;font-size:.82rem;font-weight:700;color:var(--navy);
                          box-shadow:0 2px 8px rgba(0,0,0,.2);text-decoration:none;
                          display:flex;align-items:center;gap:6px;z-index:1000;">
                    <img src="https://maps.google.com/mapfiles/ms/icons/red-dot.png" style="width:16px;height:16px;">
                    <?= $_en ? 'View on Google Maps' : 'በጎግል ካርታ ይመልከቱ' ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php
$lat = (float)$map_lat;
$lng = (float)$map_lng;

// ── Project Process Steps ──
$_contact_stats = [];
$_cs_res = $conn->query("SELECT * FROM stats ORDER BY sort_order,id");
while ($_cs_r = $_cs_res->fetch_assoc()) $_contact_stats[] = $_cs_r;
?>

<!-- ── Stats Bar ── -->
<?php if (!empty($_contact_stats)): ?>
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($_contact_stats as $_st): ?>
            <div class="stat-item" data-aos="fade-up">
                <div class="stat-icon"><i class="<?= htmlspecialchars($_st['icon']) ?>"></i></div>
                <?php $_raw = preg_replace('/[^0-9]/','',$_st['value']); $_suffix = preg_replace('/[0-9]/','',$_st['value']); ?>
                <div class="stat-value" data-target="<?= $_raw ?>" data-suffix="<?= htmlspecialchars($_suffix) ?>"><?= htmlspecialchars($_st['value']) ?></div>
                <div class="stat-label"><?= htmlspecialchars($LANG==='am' ? $_st['label_am'] : $_st['label_en']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ── Project Process ── -->
<section class="section section-dark overlay-pattern">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'How We Work':'እንዴት እንሠራለን' ?></span>
            <h2 class="section-title"><?= $_en?'Our Project Process':'የፕሮጀክት ሂደታችን' ?></h2>
            <div class="divider-line"></div>
        </div>
        <div class="row g-4">
            <?php
            $steps = $_en
                ? [['01','fas fa-comments','Consultation','Initial site visit and requirement assessment'],
                   ['02','fas fa-drafting-compass','Design & Planning','Detailed engineering design and project planning'],
                   ['03','fas fa-file-signature','Contract & Mobilization','Agreement signing and equipment mobilization'],
                   ['04','fas fa-hard-hat','Construction','Expert execution with regular progress updates'],
                   ['05','fas fa-check-double','Quality Inspection','Rigorous quality checks at every milestone'],
                   ['06','fas fa-handshake','Handover','Final inspection, documentation, and project delivery']]
                : [['01','fas fa-comments','ምክክር','የቦታ ጉብኝት እና መስፈርት ምዘና'],
                   ['02','fas fa-drafting-compass','ዲዛይን','ዝርዝር የምህንድስና ዲዛይን'],
                   ['03','fas fa-file-signature','ውል','ስምምነት ፊርማ እና ማሽነሪ ዝግጅት'],
                   ['04','fas fa-hard-hat','ግንባታ','ባለሙያ አፈፃፀም ከሪፖርት ጋር'],
                   ['05','fas fa-check-double','ጥራት ቁጥጥር','በእያንዳንዱ ደረጃ ጥብቅ ጥራት ምርመራ'],
                   ['06','fas fa-handshake','ማስረከብ','የመጨረሻ ምርመራ እና ሰነዶች']];
            foreach ($steps as $i => $st): ?>
            <div class="col-lg-2 col-md-4 col-6" data-aos="fade-up" style="animation-delay:<?= $i*0.08 ?>s">
                <div style="text-align:center;padding:20px 10px;">
                    <div style="width:60px;height:60px;border-radius:50%;background:rgba(245,166,35,.12);border:2px solid rgba(245,166,35,.3);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;color:var(--gold);font-size:1.2rem;">
                        <i class="<?= $st[1] ?>"></i>
                    </div>
                    <div style="font-size:.7rem;font-weight:800;color:var(--gold);letter-spacing:1.5px;margin-bottom:6px;font-family:'Barlow Condensed',sans-serif;">STEP <?= $st[0] ?></div>
                    <div style="font-weight:700;color:#fff;font-size:.9rem;margin-bottom:6px;"><?= $st[2] ?></div>
                    <div style="color:rgba(255,255,255,.5);font-size:.78rem;"><?= $st[3] ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$extra_scripts = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">'
    . '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>'
    . '<script>'
    . 'var map = L.map("contactMap").setView([' . $lat . ',' . $lng . '], 15);'
    . 'L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(map);'
    . 'var icon = L.divIcon({'
    . '  html: \'<div style="width:40px;height:40px;background:#F5A623;border-radius:50% 50% 50% 0;transform:rotate(-45deg);border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);"></div>\','
    . '  iconSize:[40,40], iconAnchor:[20,40], popupAnchor:[0,-44], className:""'
    . '});'
    . 'L.marker([' . $lat . ',' . $lng . '],{icon:icon}).addTo(map)'
    . '.bindPopup("<strong>Menkorer Construction</strong><br>Debre Markos, East Gojjam<br>Amhara Region, Ethiopia").openPopup();'
    . '</script>';

require_once 'includes/footer.php';
?>
