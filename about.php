<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';
$page_title = $_en ? 'About Us' : 'ስለ እኛ';

// ── Single partner view ──────────────────────────────────────
$single_partner = null;
if (isset($_GET['partner'])) {
    $ppid = (int)$_GET['partner'];
    $single_partner = $conn->query("SELECT * FROM partners WHERE id=$ppid AND is_active=1")->fetch_assoc();
}

$team = [];
$res = $conn->query("SELECT * FROM team WHERE is_active=1 ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $team[] = $r;

$certs = [];
$res = $conn->query("SELECT * FROM certificates WHERE is_active=1 ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $certs[] = $r;

// Actual stats from DB
$years_exp    = (int)((date('Y') - 2009));  // founded year — adjust if needed
$proj_done    = (int)$conn->query("SELECT COUNT(*) FROM projects WHERE status='completed'")->fetch_row()[0];
$proj_total   = (int)$conn->query("SELECT COUNT(*) FROM projects")->fetch_row()[0];

require_once 'includes/header.php';

// ── If single partner view — show it and exit ────────────────
if ($single_partner):
    $_sp_title    = $LANG==='am' ? ($single_partner['name_am']??$single_partner['name_en']) : $single_partner['name_en'];
    $_sp_desc     = $LANG==='am' ? ($single_partner['description_am']??$single_partner['description_en']) : ($single_partner['description_en']??'');
    $_sp_logo_src = '';
    $_sp_cover_src = '';
    if ($single_partner['logo_path'])  $_sp_logo_src  = (strpos($single_partner['logo_path'],'http')===0)  ? $single_partner['logo_path']  : SITE_URL.'/'.$single_partner['logo_path'];
    if ($single_partner['cover_image']) $_sp_cover_src = (strpos($single_partner['cover_image'],'http')===0) ? $single_partner['cover_image'] : SITE_URL.'/'.$single_partner['cover_image'];
?>
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en?'Partnership':'አጋርነት' ?></span>
        <h1><?= htmlspecialchars($_sp_title) ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/about.php"><?= $_en?'About Us':'ስለ እኛ' ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars(truncate($_sp_title,40)) ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Back button -->
        <div class="mb-4">
            <a href="<?= SITE_URL ?>/about.php" class="btn-mk btn-mk-outline-dark" style="display:inline-flex;">
                <i class="fas fa-arrow-left"></i><?= $_en?'Back to About Us':'ወደ ስለ እኛ ተመለስ' ?>
            </a>
        </div>
        <div class="row g-5">
            <!-- Main content -->
            <div class="col-lg-8">
                <?php if ($_sp_cover_src): ?>
                <div style="overflow:hidden;margin-bottom:24px;"
                     data-lightbox="<?= htmlspecialchars($_sp_cover_src) ?>"
                     data-caption-title="<?= htmlspecialchars($_sp_title) ?>">
                    <img src="<?= htmlspecialchars($_sp_cover_src) ?>"
                         alt="<?= htmlspecialchars($_sp_title) ?>"
                         style="width:100%;max-height:420px;object-fit:cover;display:block;cursor:pointer;">
                </div>
                <?php endif; ?>
                <?php if ($_sp_desc): ?>
                <h3 style="margin-bottom:16px;"><?= $_en?'About This Partner':'ስለ አጋሩ' ?></h3>
                <div style="color:var(--text-muted);line-height:1.85;font-size:.97rem;">
                    <?= nl2br(htmlspecialchars($_sp_desc)) ?>
                </div>
                <?php endif; ?>
            </div>
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div style="background:var(--bg-alt);padding:28px;border:1px solid var(--border-light);position:sticky;top:100px;">
                    <?php if ($_sp_logo_src): ?>
                    <div style="width:90px;height:90px;border-radius:50%;background:#fff;border:3px solid var(--gold);
                                display:flex;align-items:center;justify-content:center;overflow:hidden;margin:0 auto 20px;">
                        <img src="<?= htmlspecialchars($_sp_logo_src) ?>" alt="<?= htmlspecialchars($_sp_title) ?>"
                             style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <?php endif; ?>
                    <h4 style="text-align:center;margin-bottom:20px;color:var(--navy);"><?= htmlspecialchars($_sp_title) ?></h4>
                    <?php
                    $_sp_links = [];
                    if ($u = safe_url($single_partner['website_url'] ?? '', ''))  $_sp_links[] = ['fas fa-globe',       '#B86E00', $u, $_en?'Visit Website':'ድረ-ገጽ ይጎብኙ'];
                    if ($u = safe_url($single_partner['facebook_url'] ?? '', '')) $_sp_links[] = ['fab fa-facebook-f',  '#1877f2', $u, 'Facebook'];
                    if ($u = safe_url($single_partner['telegram_url'] ?? '', '')) $_sp_links[] = ['fab fa-telegram',    '#0088cc', $u, 'Telegram'];
                    if ($u = safe_url($single_partner['linkedin_url'] ?? '', '')) $_sp_links[] = ['fab fa-linkedin-in', '#0077b5', $u, 'LinkedIn'];
                    foreach ($_sp_links as $_lk): ?>
                    <a href="<?= htmlspecialchars($_lk[2]) ?>" target="_blank" rel="noopener"
                       style="display:flex;align-items:center;gap:12px;padding:10px 14px;margin-bottom:8px;
                              background:var(--bg-card);border:1px solid var(--border-light);
                              text-decoration:none;color:var(--text);transition:all .2s;"
                       onmouseover="this.style.borderColor='<?= $_lk[1] ?>'"
                       onmouseout="this.style.borderColor='var(--border-light)'">
                        <div style="width:34px;height:34px;border-radius:50%;background:<?= $_lk[1] ?>;
                                    color:#fff;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;">
                            <i class="<?= $_lk[0] ?>"></i>
                        </div>
                        <span style="font-size:.875rem;font-weight:600;"><?= htmlspecialchars($_lk[3]) ?></span>
                        <i class="fas fa-external-link-alt ms-auto" style="color:var(--text-muted);font-size:.7rem;"></i>
                    </a>
                    <?php endforeach; ?>
                    <a href="<?= SITE_URL ?>/about.php" class="btn-mk btn-mk-outline-dark w-100 mt-3" style="justify-content:center;">
                        <i class="fas fa-arrow-left"></i><?= $_en?'All Partners':'ሁሉም አጋሮች' ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Other Partners ── -->
<?php
$_other_partners = [];
if ($single_partner):
$_op_res = $conn->query("SELECT * FROM partners WHERE is_active=1 AND id != {$single_partner['id']} ORDER BY sort_order,id");
while ($_op_r = $_op_res->fetch_assoc()) $_other_partners[] = $_op_r;
endif;
if (!empty($_other_partners)):
?>
<section class="section section-alt">
    <div class="container">
        <div class="mb-4">
            <span class="section-label"><?= $_en?'Other Partners':'ሌሎች አጋሮች' ?></span>
            <h3 class="section-title" style="font-size:1.6rem;"><?= $_en?'Other Partnerships':'ሌሎች አጋርነቶች' ?></h3>
            <div class="divider-line" style="margin:8px 0 0;"></div>
        </div>
        <div class="partners-grid">
            <?php foreach ($_other_partners as $_op):
                $_op_title    = $LANG==='am' ? ($_op['name_am']??$_op['name_en']) : $_op['name_en'];
                $_op_logo     = $_op['logo_path'] ?? '';
                $_op_cover    = $_op['cover_image'] ?? '';
                $_op_logo_src = $_op_logo  ? ((strpos($_op_logo,'http')===0)  ? $_op_logo  : SITE_URL.'/'.$_op_logo)  : '';
                $_op_cover_src= $_op_cover ? ((strpos($_op_cover,'http')===0) ? $_op_cover : SITE_URL.'/'.$_op_cover) : '';
            ?>
            <a href="<?= SITE_URL ?>/about.php?partner=<?= $_op['id'] ?>"
               class="partner-card" style="text-decoration:none;padding:0;overflow:visible;cursor:pointer;">
                <div style="width:100%;height:110px;background:var(--navy-deep);position:relative;overflow:hidden;">
                    <?php if ($_op_cover_src): ?>
                    <img src="<?= htmlspecialchars($_op_cover_src) ?>" style="width:100%;height:100%;object-fit:cover;display:block;" alt="<?= htmlspecialchars($_op_title) ?>">
                    <div style="position:absolute;inset:0;background:rgba(15,27,48,.25);"></div>
                    <?php endif; ?>
                    <div style="position:absolute;bottom:-22px;left:calc(50% - 22px);
                                width:44px;height:44px;border-radius:50%;background:#fff;
                                border:2px solid var(--gold);display:flex;align-items:center;justify-content:center;overflow:hidden;z-index:2;">
                        <?php if ($_op_logo_src): ?>
                        <img src="<?= htmlspecialchars($_op_logo_src) ?>" style="width:100%;height:100%;object-fit:cover;" alt="">
                        <?php else: ?>
                        <i class="fas fa-handshake" style="color:var(--gold);font-size:.9rem;"></i>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="padding:32px 16px 18px;text-align:center;">
                    <div class="partner-name"><?= htmlspecialchars($_op_title) ?></div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= SITE_URL ?>/about.php" class="btn-mk btn-mk-outline-dark">
                <i class="fas fa-handshake"></i><?= $_en?'View All Partners':'ሁሉንም አጋሮች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
    require_once 'includes/footer.php';
    exit;
endif;
// ── End single partner view ──────────────────────────────────
?>
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en ? 'Who We Are' : 'እኛ ማን ነን' ?></span>
        <h1><?= $_en ? 'About Menkorer Construction' : 'ስለ መንቆረር ኮንስትራክሽን' ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item active"><?= $_en?'About Us':'ስለ እኛ' ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- ── Company Profile ── -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-label"><?= $_en?'Our Story':'ታሪካችን' ?></span>
                <h2 class="section-title"><?= $_en?'Building Ethiopia Since Day One':'ከጅምሩ ጀምሮ ኢትዮጵያን እየገነባን' ?></h2>
                <div class="divider-line" style="margin:12px 0 24px;"></div>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:16px;">
                    <?= htmlspecialchars(ls($_s,'about_profile_en')) ?>
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div style="padding:20px;background:var(--gold-pale);border-radius:var(--radius);border-left:4px solid var(--gold);">
                            <div style="font-size:1.8rem;font-weight:800;color:var(--gold-dark);font-family:'Barlow Condensed',sans-serif;"><?= $years_exp ?>+</div>
                            <div style="font-size:.85rem;color:var(--text-muted);"><?= $_en?'Years in Business':'ዓመት ልምድ' ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="padding:20px;background:var(--gold-pale);border-radius:var(--radius);border-left:4px solid var(--gold);">
                            <div style="font-size:1.8rem;font-weight:800;color:var(--gold-dark);font-family:'Barlow Condensed',sans-serif;"><?= $proj_done ?>+</div>
                            <div style="font-size:.85rem;color:var(--text-muted);"><?= $_en?'Projects Completed':'የተጠናቀቁ ፕሮጀክቶች' ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <?php
                $about_img_raw = ls($_s, 'about_image');
                $about_img_src = $about_img_raw
                    ? ((strpos($about_img_raw, 'http') === 0) ? $about_img_raw : SITE_URL.'/'.$about_img_raw)
                    : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=700&q=80';
                ?>
                <div style="border-radius:var(--radius-md);overflow:hidden;box-shadow:var(--shadow-lg);position:relative;">
                    <img src="<?= htmlspecialchars($about_img_src) ?>"
                         alt="Menkorer Construction site"
                         style="width:100%;height:420px;object-fit:cover;">
                    <div style="position:absolute;bottom:24px;left:24px;background:var(--gold);color:var(--navy-deep);padding:16px 24px;border-radius:var(--radius-sm);">
                        <div style="font-size:1.5rem;font-weight:900;font-family:'Barlow Condensed',sans-serif;">Debre Markos</div>
                        <div style="font-size:.82rem;opacity:.85;">East Gojjam, Amhara, Ethiopia</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Vision & Mission ── -->
<section class="section section-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'Our Direction':'አቅጣጫችን' ?></span>
            <h2 class="section-title"><?= $_en?'Vision & Mission':'ራዕይ እና ተልዕኮ' ?></h2>
            <div class="divider-line"></div>
        </div>
        <div class="row g-4">
            <!-- Vision -->
            <div class="col-md-4" data-aos="fade-up">
                <div style="background:var(--bg-card);border-radius:var(--radius);padding:36px;height:100%;box-shadow:var(--shadow);text-align:center;border:1px solid var(--border-light);">
                    <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.8rem;color:var(--navy-deep);">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 style="font-size:1.2rem;margin-bottom:14px;color:var(--navy);"><?= $_en?'Our Vision':'ራዕያችን' ?></h3>
                    <p style="color:var(--text-muted);font-size:.9rem;line-height:1.7;">
                        <?= htmlspecialchars(ls($_s,'about_vision_en')) ?>
                    </p>
                </div>
            </div>
            <!-- Mission -->
            <div class="col-md-4" data-aos="fade-up" style="animation-delay:.1s">
                <div style="background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:var(--radius);padding:36px;height:100%;box-shadow:var(--shadow);text-align:center;">
                    <div style="width:70px;height:70px;background:rgba(255,255,255,.2);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.8rem;color:var(--navy-deep);">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 style="font-size:1.2rem;margin-bottom:14px;color:var(--navy-deep);"><?= $_en?'Our Mission':'ተልዕኮአችን' ?></h3>
                    <p style="color:rgba(15,27,48,.82);font-size:.9rem;line-height:1.7;">
                        <?= htmlspecialchars(ls($_s,'about_mission_en')) ?>
                    </p>
                </div>
            </div>
            <!-- Values -->
            <div class="col-md-4" data-aos="fade-up" style="animation-delay:.2s">
                <div style="background:var(--bg-card);border-radius:var(--radius);padding:36px;height:100%;box-shadow:var(--shadow);text-align:center;border:1px solid var(--border-light);">
                    <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.8rem;color:var(--navy-deep);">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 style="font-size:1.2rem;margin-bottom:14px;color:var(--navy);"><?= $_en?'Our Core Values':'መሠረታዊ እሴቶቻችን' ?></h3>
                    <ul style="list-style:none;padding:0;text-align:left;color:var(--text-muted);font-size:.875rem;">
                        <?php
                        $vals = $_en
                            ? ['Quality & Excellence','Integrity & Transparency','Safety First','Community Impact','Innovation']
                            : ['ጥራት እና ብቃት','ታማኝነት እና ግልፅነት','ደህንነት ቅድሚያ','ማህበረሰብ ውጤት','ፈጠራ'];
                        foreach ($vals as $v): ?>
                        <li style="padding:5px 0;display:flex;align-items:center;gap:8px;">
                            <i class="fas fa-check-circle" style="color:var(--gold);"></i> <?= $v ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Leadership Team ── -->
<?php if (!empty($team)): ?>
<section class="section" id="team">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'Our People':'ሰዎቻችን' ?></span>
            <h2 class="section-title"><?= $_en?'Leadership Team':'የአመራር ቡድን' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en?'Experienced professionals driving excellence in every project.'
                         :'በእያንዳንዱ ፕሮጀክት ብቃትን የሚመሩ ልምድ ያላቸው ባለሙያዎች።' ?>
            </p>
        </div>

        <div class="team-grid">
            <?php foreach ($team as $i => $m):
                $m_name = $LANG==='am' ? ($m['name_am']??$m['name_en']) : $m['name_en'];
                $m_pos  = $LANG==='am' ? ($m['position_am']??$m['position_en']) : $m['position_en'];
                $m_bio  = $LANG==='am' ? ($m['bio_am']??$m['bio_en']) : $m['bio_en'];
                $m_img  = media_url($m['photo_path'] ?? '', 'https://ui-avatars.com/api/?name='.urlencode($m['name_en']).'&background=E89611&color=0E1729&size=200');
            ?>
            <div class="team-card" data-aos="zoom-in" style="animation-delay:<?= $i*0.1 ?>s">
                <img class="avatar" src="<?= htmlspecialchars($m_img) ?>" alt="<?= htmlspecialchars($m_name) ?>">
                <h4><?= htmlspecialchars($m_name) ?></h4>
                <div class="position"><?= htmlspecialchars($m_pos) ?></div>

                <?php if (!empty($m_bio)): ?>
                <p style="color:var(--text-muted);font-size:.82rem;margin-top:10px;line-height:1.6;">
                    <?= htmlspecialchars(truncate($m_bio, 80)) ?>
                </p>
                <?php endif; ?>

                <!-- Social icons preview -->
                <?php
                $has_social = !empty($m['linkedin_url']) || !empty($m['facebook_url'])
                           || !empty($m['twitter_url'])  || !empty($m['telegram_url'])
                           || !empty($m['phone'])         || !empty($m['email']);
                if ($has_social): ?>
                <div style="display:flex;justify-content:center;gap:8px;margin-top:12px;">
                    <?php if (!empty($m['linkedin_url'])): ?>
                    <a href="<?= htmlspecialchars($m['linkedin_url']) ?>" target="_blank"
                       style="width:30px;height:30px;border-radius:50%;background:#0077b5;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;text-decoration:none;">
                        <i class="fab fa-linkedin-in"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($m['facebook_url'])): ?>
                    <a href="<?= htmlspecialchars($m['facebook_url']) ?>" target="_blank"
                       style="width:30px;height:30px;border-radius:50%;background:#1877f2;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;text-decoration:none;">
                        <i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($m['twitter_url'])): ?>
                    <a href="<?= htmlspecialchars($m['twitter_url']) ?>" target="_blank"
                       style="width:30px;height:30px;border-radius:50%;background:#1da1f2;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;text-decoration:none;">
                        <i class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($m['telegram_url'])): ?>
                    <a href="<?= htmlspecialchars($m['telegram_url']) ?>" target="_blank"
                       style="width:30px;height:30px;border-radius:50%;background:#0088cc;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;text-decoration:none;">
                        <i class="fab fa-telegram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($m['email'])): ?>
                    <a href="mailto:<?= htmlspecialchars($m['email']) ?>"
                       style="width:30px;height:30px;border-radius:50%;background:var(--gold);color:var(--navy-deep);display:flex;align-items:center;justify-content:center;font-size:.75rem;text-decoration:none;">
                        <i class="fas fa-envelope"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($m['phone'])): ?>
                    <a href="tel:<?= htmlspecialchars($m['phone']) ?>"
                       style="width:30px;height:30px;border-radius:50%;background:#27ae60;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.75rem;text-decoration:none;">
                        <i class="fas fa-phone"></i></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- View More Button -->
                <button onclick="openTeamModal(<?= $m['id'] ?>)"
                        style="margin-top:14px;width:100%;padding:8px;border:2px solid var(--gold);
                               background:transparent;border-radius:var(--radius-sm);color:var(--gold-dark);
                               font-weight:700;font-family:'Barlow Condensed',sans-serif;font-size:.82rem;cursor:pointer;transition:all .3s;text-transform:uppercase;letter-spacing:.5px;"
                        onmouseover="this.style.background='var(--gold)';this.style.color='var(--navy-deep)'"
                        onmouseout="this.style.background='transparent';this.style.color='var(--gold-dark)'">
                    <i class="fas fa-user me-1"></i><?= $_en ? 'View Full Profile' : 'ሙሉ መገለጫ ይመልከቱ' ?>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ── Team Profile Modals ── -->
<?php foreach ($team as $m):
    $m_name = $LANG==='am' ? ($m['name_am']??$m['name_en']) : $m['name_en'];
    $m_pos  = $LANG==='am' ? ($m['position_am']??$m['position_en']) : $m['position_en'];
    $m_bio  = $LANG==='am' ? ($m['bio_am']??$m['bio_en']) : $m['bio_en'];
    $m_img  = media_url($m['photo_path'] ?? '', 'https://ui-avatars.com/api/?name='.urlencode($m['name_en']).'&background=E89611&color=0E1729&size=200');
?>
<div id="teamModal<?= $m['id'] ?>" class="team-modal-backdrop">
    <div class="team-modal-box">
        <!-- Close -->
        <button class="detail-modal-close" onclick="closeTeamModal(<?= $m['id'] ?>)">&times;</button>

        <!-- Header with photo -->
        <div style="background:linear-gradient(135deg,var(--navy-deep),var(--navy));padding:36px 28px;text-align:center;">
            <img src="<?= htmlspecialchars($m_img) ?>"
                 style="width:110px;height:110px;border-radius:50%;object-fit:cover;
                        border:4px solid var(--gold);box-shadow:0 4px 16px rgba(0,0,0,.3);
                        margin-bottom:14px;">
            <h3 style="color:#fff;margin:0 0 6px;font-size:1.2rem;"><?= htmlspecialchars($m_name) ?></h3>
            <span style="color:var(--gold);font-weight:700;font-size:.9rem;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;">
                <?= htmlspecialchars($m_pos) ?>
            </span>
        </div>

        <div style="background:var(--bg-card);border-radius:0 0 var(--radius-md) var(--radius-md);padding:28px;">
            <!-- Bio -->
            <?php if (!empty($m_bio)): ?>
            <div style="margin-bottom:20px;">
                <h5 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;
                           color:var(--text-muted);margin-bottom:8px;">
                    <i class="fas fa-user me-1"></i><?= $_en ? 'About' : 'ስለ' ?>
                </h5>
                <p style="color:var(--text);line-height:1.7;font-size:.9rem;margin:0;">
                    <?= nl2br(htmlspecialchars($m_bio)) ?>
                </p>
            </div>
            <?php endif; ?>

            <!-- Contact & Social -->
            <?php
            $contacts = [];
            if (!empty($m['phone']))        $contacts[] = ['fas fa-phone',    '#27ae60', 'tel:'.$m['phone'],    $m['phone']];
            if (!empty($m['email']))        $contacts[] = ['fas fa-envelope',  '#D4891A', 'mailto:'.$m['email'], $m['email']];
            if (!empty($m['whatsapp_url'])): $wa_num = preg_replace('/[^0-9+]/','',$m['whatsapp_url']); $wa_href = strpos($m['whatsapp_url'],'http')===0 ? $m['whatsapp_url'] : 'https://wa.me/'.$wa_num; $contacts[] = ['fab fa-whatsapp', '#25d366', $wa_href, 'WhatsApp']; endif;
            if (!empty($m['linkedin_url'])) $contacts[] = ['fab fa-linkedin',  '#0077b5', $m['linkedin_url'],   'LinkedIn'];
            if (!empty($m['facebook_url'])) $contacts[] = ['fab fa-facebook',  '#1877f2', $m['facebook_url'],   'Facebook'];
            if (!empty($m['twitter_url']))  $contacts[] = ['fab fa-twitter',   '#1da1f2', $m['twitter_url'],    'Twitter / X'];
            if (!empty($m['telegram_url'])) $contacts[] = ['fab fa-telegram',  '#0088cc', $m['telegram_url'],   'Telegram'];
            if (!empty($contacts)):
            ?>
            <div>
                <h5 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;
                           color:var(--text-muted);margin-bottom:12px;">
                    <i class="fas fa-address-card me-1"></i><?= $_en ? 'Contact & Links' : 'ያናጋሩ እና አገናኞች' ?>
                </h5>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($contacts as $c): ?>
                    <a href="<?= htmlspecialchars($c[2]) ?>"
                       target="<?= strpos($c[2],'http')===0 ? '_blank' : '_self' ?>"
                       rel="noopener"
                       style="display:flex;align-items:center;gap:12px;padding:10px 14px;
                              background:var(--bg-alt);border-radius:var(--radius-sm);text-decoration:none;
                              color:var(--text);border:1px solid var(--border-light);transition:all .2s;"
                       onmouseover="this.style.borderColor='<?= $c[1] ?>';this.style.background='var(--bg-card)'"
                       onmouseout="this.style.borderColor='var(--border-light)';this.style.background='var(--bg-alt)'">
                        <div style="width:34px;height:34px;border-radius:50%;background:<?= $c[1] ?>;
                                    color:#fff;display:flex;align-items:center;justify-content:center;
                                    font-size:.9rem;flex-shrink:0;">
                            <i class="<?= $c[0] ?>"></i>
                        </div>
                        <span style="font-size:.875rem;font-weight:500;">
                            <?= htmlspecialchars($c[3]) ?>
                        </span>
                        <i class="fas fa-external-link-alt ms-auto" style="color:var(--text-muted);font-size:.7rem;"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>

<!-- ── Certificates ── -->
<section class="section section-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'Accreditation':'እውቅና' ?></span>
            <h2 class="section-title"><?= $_en?'Licenses & Certifications':'ፈቃዶች እና ሰርተፍኬቶች' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en?'Our certifications confirm our commitment to quality and industry standards.'
                         :'የምስክር ወረቀቶቻችን ለጥራት እና ለኢንዱስትሪ ደረጃዎች ያለንን ቁርጠኝነት ያረጋግጣሉ።' ?>
            </p>
        </div>

        <?php if (!empty($certs)): ?>
        <div class="certs-grid">
            <?php foreach ($certs as $i => $c): ?>
            <div class="cert-card" data-aos="zoom-in" style="animation-delay:<?= $i*0.08 ?>s"
                 <?php if ($c['image_path']): ?>data-lightbox="<?= SITE_URL.'/'.$c['image_path'] ?>"<?php endif; ?>>
                <?php if ($c['image_path']): ?>
                <img src="<?= SITE_URL.'/'.$c['image_path'] ?>" alt="<?= htmlspecialchars($c['title_en']) ?>">
                <?php else: ?>
                <div style="height:160px;display:flex;align-items:center;justify-content:center;background:var(--gold-pale);">
                    <i class="fas fa-certificate fa-4x" style="color:var(--gold);opacity:.4;"></i>
                </div>
                <?php endif; ?>
                <div class="cert-info">
                    <h5><?= htmlspecialchars($LANG==='am' ? ($c['title_am']??$c['title_en']) : $c['title_en']) ?></h5>
                    <?php if ($c['issuer_en']): ?>
                    <small><?= htmlspecialchars($LANG==='am' ? ($c['issuer_am']??$c['issuer_en']) : $c['issuer_en']) ?></small>
                    <?php endif; ?>
                    <?php if ($c['issue_date']): ?>
                    <div class="mt-1"><small class="text-muted"><i class="fas fa-calendar-alt me-1"></i><?= date('Y',strtotime($c['issue_date'])) ?></small></div>
                    <?php endif; ?>
                    <?php if ($c['file_path']): ?>
                    <a href="<?= e(media_url($c['file_path'])) ?>" target="_blank" rel="noopener" class="btn-mk btn-mk-outline-dark mt-2" style="padding:6px 14px;font-size:.75rem;" onclick="event.stopPropagation();">
                        <i class="fas fa-file-pdf me-1"></i><?= $_en?'View PDF':'ፒዲኤፍ ይመልከቱ' ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-certificate fa-4x text-muted mb-3 opacity-25"></i>
            <p class="text-muted"><?= $_en?'Certificates will be displayed here soon.':'ሰርተፍኬቶቹ ቅርቡኑ ይታያሉ።' ?></p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ── Partners ── -->
<?php $partners_dark = false; $_partners_link_page = 'about.php'; require_once 'includes/partners_section.php'; ?>

<!-- ── CTA ── -->
<section style="background:var(--navy);padding:60px 0;">
    <div class="container text-center" data-aos="zoom-in">
        <h2 style="color:#fff;margin-bottom:12px;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;"><?= $_en?'Partner With Us':'ከእኛ ጋር ይተባበሩ' ?></h2>
        <p style="color:rgba(255,255,255,.65);margin-bottom:28px;">
            <?= $_en?'Have a construction project in mind? We\'d love to hear from you.'
                     :'የግንባታ ፕሮጀክት አስቀምጠዋል? ከእርስዎ ለመስማት እንፈልጋለን።' ?>
        </p>
        <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-primary">
            <i class="fas fa-envelope"></i>
            <?= $_en?'Contact Us Today':'ዛሬ ያናጋኑን' ?>
        </a>
    </div>
</section>

<?php
require_once 'includes/footer.php';
