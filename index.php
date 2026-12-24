<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slides = [];
$res = $conn->query("SELECT * FROM slides WHERE is_active=1 ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $slides[] = $r;

$stats = [];
$res = $conn->query("SELECT * FROM stats ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $stats[] = $r;

$services = [];
$res = $conn->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order,id LIMIT 6");
while ($r = $res->fetch_assoc()) $services[] = $r;

$projects = [];
$res = $conn->query("SELECT * FROM projects ORDER BY is_featured DESC, created_at DESC LIMIT 6");
while ($r = $res->fetch_assoc()) $projects[] = $r;

$testimonials = [];
$res = $conn->query("SELECT * FROM testimonials WHERE is_active=1 ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $testimonials[] = $r;

$_en = $LANG === 'en';
require_once 'includes/header.php';
?>

<!-- ═══════════════════ HERO ═══════════════════ -->
<section class="hero-section">
    <?php if (empty($slides)): ?>
    <div class="hero-slide active">
        <div style="position:absolute;inset:0;background:linear-gradient(135deg,var(--navy-deep),var(--navy));"></div>
    </div>
    <?php else: ?>
    <?php foreach ($slides as $sl):
        $slide_src   = media_url($sl['image_path'] ?? '');
        $sl_title    = $LANG==='am' ? ($sl['title_am'] ?: $sl['title_en']) : ($sl['title_en'] ?? '');
        $sl_sub      = $LANG==='am' ? ($sl['subtitle_am'] ?: $sl['subtitle_en']) : ($sl['subtitle_en'] ?? '');
        $sl_btn_txt  = $LANG==='am' ? ($sl['btn_text_am'] ?: $sl['btn_text_en']) : ($sl['btn_text_en'] ?? '');
        $sl_btn_url  = safe_url($sl['btn_url'] ?? '/projects.php', SITE_URL . '/projects.php');
    ?>
    <div class="hero-slide"
         data-title="<?= e($sl_title) ?>"
         data-subtitle="<?= e($sl_sub) ?>"
         data-btn-text="<?= e($sl_btn_txt) ?>"
         data-btn-url="<?= e($sl_btn_url) ?>">
        <img src="<?= e($slide_src) ?>" alt="<?= e($sl_title) ?>">
    </div>
    <?php endforeach; ?>
    <?php endif; ?>

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div class="container">
            <?php
            $active_slide = !empty($slides) ? $slides[0] : null;
            $hero_title = $active_slide ? ($LANG==='am' ? ($active_slide['title_am'] ?: $active_slide['title_en']) : $active_slide['title_en']) : ($_en ? 'Building the Future of Ethiopia' : 'የኢትዮጵያን ወደፊት እየገነባን');
            $hero_sub   = $active_slide ? ($LANG==='am' ? ($active_slide['subtitle_am'] ?: $active_slide['subtitle_en']) : $active_slide['subtitle_en']) : ($_en ? 'Expert road, building & infrastructure construction across Amhara Region' : 'በአማራ ክልል ሁሉ የሙያ መንገድ፣ ህንፃ እና መሠረተ ልማት ግንባታ');
            $btn_text   = $active_slide ? ($LANG==='am' ? ($active_slide['btn_text_am'] ?: $active_slide['btn_text_en']) : $active_slide['btn_text_en']) : ($_en ? 'View Our Projects' : 'ፕሮጀክቶቻችንን ይመልከቱ');
            $btn_url    = $active_slide ? safe_url($active_slide['btn_url'], SITE_URL.'/projects.php') : SITE_URL.'/projects.php';
            ?>
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="hero-title" id="heroTitle"><?= e($hero_title) ?></h1>
                    <p class="hero-subtitle" id="heroSubtitle"><?= e($hero_sub) ?></p>
                    <div class="hero-btns" id="heroBtns">
                        <a href="<?= e($btn_url) ?>" class="btn-mk btn-mk-primary">
                            <i class="fas fa-folder-open"></i><span><?= e($btn_text) ?></span>
                        </a>
                        <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-outline">
                            <i class="fas fa-phone"></i><span><?= $_en ? 'Get a Quote' : 'ዋጋ ያግኙ' ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (count($slides) > 1): ?>
    <div class="hero-indicators" id="heroIndicators">
        <?php foreach ($slides as $i => $sl): ?>
        <button data-index="<?= $i ?>" aria-label="Slide <?= $i+1 ?>"></button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="hero-scroll-hint"><?= $_en ? 'Scroll' : 'ወደ ታች' ?></div>
</section>

<!-- ═══════════════════ STATS BAR ═══════════════════ -->
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($stats as $st): ?>
            <div class="stat-item" data-aos="fade-up">
                <div class="stat-icon"><i class="<?= htmlspecialchars($st['icon']) ?>"></i></div>
                <?php $raw = preg_replace('/[^0-9]/','',$st['value']); $suffix = preg_replace('/[0-9]/','',$st['value']); ?>
                <div class="stat-value" data-target="<?= $raw ?>" data-suffix="<?= htmlspecialchars($suffix) ?>"><?= htmlspecialchars($st['value']) ?></div>
                <div class="stat-label"><?= htmlspecialchars($LANG==='am' ? $st['label_am'] : $st['label_en']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ═══════════════════ SERVICES ═══════════════════ -->
<section class="section">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-label"><?= $_en ? 'What We Do' : 'ምን እናደርጋለን' ?></span>
            <h2 class="section-title"><?= $_en ? 'Our Core Services' : 'ዋና አገልግሎቶቻችን' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3"><?= $_en ? 'From road construction to heavy machinery rental, we deliver quality results on every project.' : 'ከመንገድ ግንባታ እስከ ከባድ ማሽነሪ ኪራይ፣ በእያንዳንዱ ፕሮጀክት ጥራት ያለው ውጤት እናቀርባለን።' ?></p>
        </div>

        <!-- Cards only — modals rendered OUTSIDE this section below -->
        <div class="services-grid">
            <?php foreach ($services as $i => $sv):
                $svc_title = $LANG==='am' ? $sv['title_am'] : $sv['title_en'];
                $svc_desc  = $LANG==='am' ? ($sv['description_am']??$sv['description_en']) : $sv['description_en'];
                $svc_src   = '';
                if (!empty($sv['image_path'])) $svc_src = (strpos($sv['image_path'],'http')===0) ? $sv['image_path'] : SITE_URL.'/'.$sv['image_path'];
                $modal_id  = 'svcModal'.$sv['id'];
            ?>
            <div class="svc-hover-card" data-aos="fade-up" style="animation-delay:<?= $i*0.1 ?>s;cursor:pointer;"
                 onclick="openDetailModal('<?= $modal_id ?>')">
                <?php if ($svc_src): ?>
                <img src="<?= htmlspecialchars($svc_src) ?>" alt="<?= htmlspecialchars($svc_title) ?>" class="svc-bg">
                <?php else: ?>
                <div class="svc-bg svc-no-img"><i class="<?= htmlspecialchars($sv['icon']) ?>"></i></div>
                <?php endif; ?>
                <div class="svc-strip">
                    <div class="svc-icon-sm"><i class="<?= htmlspecialchars($sv['icon']) ?>"></i></div>
                    <span class="svc-name"><?= htmlspecialchars($svc_title) ?></span>
                </div>
                <div class="svc-overlay">
                    <div class="svc-icon-lg"><i class="<?= htmlspecialchars($sv['icon']) ?>"></i></div>
                    <h3 class="svc-overlay-title"><?= htmlspecialchars($svc_title) ?></h3>
                    <p class="svc-overlay-desc"><?= htmlspecialchars($svc_desc) ?></p>
                    <span class="svc-overlay-link"><?= $_en?'Click to View':'ጠቅ ያድርጉ' ?> <i class="fas fa-expand ms-1"></i></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/services.php" class="btn-mk btn-mk-outline-dark">
                <i class="fas fa-th-large"></i><?= $_en ? 'View All Services' : 'ሁሉንም አገልግሎቶች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>

<!-- ══ SERVICE MODALS — outside all sections/transforms ══ -->
<?php foreach ($services as $sv):
    $svc_title = $LANG==='am' ? $sv['title_am'] : $sv['title_en'];
    $svc_desc  = $LANG==='am' ? ($sv['description_am']??$sv['description_en']) : $sv['description_en'];
    $svc_src   = '';
    if (!empty($sv['image_path'])) $svc_src = (strpos($sv['image_path'],'http')===0) ? $sv['image_path'] : SITE_URL.'/'.$sv['image_path'];
    $modal_id  = 'svcModal'.$sv['id'];
?>
<div id="<?= $modal_id ?>" class="detail-modal" onclick="if(event.target===this)closeDetailModal('<?= $modal_id ?>')">
    <div class="detail-modal-box">
        <button class="detail-modal-close" onclick="closeDetailModal('<?= $modal_id ?>')">&times;</button>
        <?php if ($svc_src): ?>
        <div class="detail-modal-img-wrap"><img src="<?= htmlspecialchars($svc_src) ?>" alt="<?= htmlspecialchars($svc_title) ?>" class="detail-modal-img"></div>
        <?php else: ?>
        <div class="detail-modal-no-img"><i class="<?= htmlspecialchars($sv['icon']) ?>"></i></div>
        <?php endif; ?>
        <div class="detail-modal-body">
            <div class="detail-modal-icon"><i class="<?= htmlspecialchars($sv['icon']) ?>"></i></div>
            <h2 class="detail-modal-title"><?= htmlspecialchars($svc_title) ?></h2>
            <p class="detail-modal-desc"><?= nl2br(htmlspecialchars($svc_desc)) ?></p>
            <div class="detail-modal-actions">
                <a href="<?= SITE_URL ?>/services.php?id=<?= $sv['id'] ?>" class="detail-modal-btn"><i class="fas fa-th-large"></i><?= $_en?'View Full Details':'ሙሉ ዝርዝር' ?></a>
                <a href="<?= SITE_URL ?>/contact.php" class="detail-modal-btn detail-modal-btn-outline"><i class="fas fa-phone"></i><?= $_en?'Get a Quote':'ዋጋ ያግኙ' ?></a>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<!-- ═══════════════════ WHY US ═══════════════════ -->
<section class="section section-dark overlay-pattern">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-label"><?= $_en ? 'Why Choose Us' : 'ለምን እኛን ይምረጡ' ?></span>
                <h2 class="section-title"><?= $_en ? 'Trusted by Government & Private Clients' : 'በመንግስትና በግል ደንበኞች የሚታመን' ?></h2>
                <p style="color:rgba(255,255,255,.7);margin-bottom:32px;"><?= $_en ? 'With over 15 years of construction experience in Ethiopia, Menkorer Construction has built a reputation for delivering quality infrastructure on time and within budget.' : 'ከ15 ዓመት በላይ የግንባታ ልምድ ካለን ጋር፣ ወቅቱን ጠብቆ እና በጀቱን ሳይዘጋ ጥራት ያለው መሠረተ ልማት ለማቅረብ ዝናን አትርፏል።' ?></p>
                <div class="row g-3 why-choose-boxes">
                    <?php
                    $features = $_en ? [
                        ['fas fa-shield-alt','ISO Quality Standards','All works comply with Ethiopian & international quality standards.'],
                        ['fas fa-clock','On-Time Delivery','Proven track record of completing projects on schedule.'],
                        ['fas fa-hard-hat','Experienced Team','60+ certified engineers and skilled construction professionals.'],
                        ['fas fa-truck-monster','Modern Equipment','Fleet of 45+ heavy machinery units for any project scale.'],
                    ] : [
                        ['fas fa-shield-alt','ISO ጥራት ደረጃዎች','ሁሉም ሥራዎች የኢትዮጵያ እና ዓለም አቀፍ ጥራት ደረጃዎችን ያሟላሉ።'],
                        ['fas fa-clock','ወቅቱን ጠብቆ አቅርቦት','ፕሮጀክቶችን በዕቅድ ጊዜ ለማጠናቀቅ የተረጋገጠ ታሪክ።'],
                        ['fas fa-hard-hat','ልምድ ያለው ቡድን','60+ የምስክር ወረቀት ያላቸው መሐንዲሶች እና ብቁ ሠራተኞች።'],
                        ['fas fa-truck-monster','ዘመናዊ ማሽነሪ','ለማናቸውም ፕሮጀክት ሚዛን 45+ ከባድ ማሽነሪ ፍሎሪ።'],
                    ];
                    foreach ($features as $f): ?>
                    <div class="col-sm-6">
                        <div style="display:flex;gap:14px;align-items:flex-start;">
                            <div style="width:42px;height:42px;background:rgba(245,166,35,.15);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:var(--gold);flex-shrink:0;"><i class="<?= $f[0] ?>"></i></div>
                            <div>
                                <div style="color:#fff;font-weight:700;font-size:.9rem;margin-bottom:4px;"><?= $f[1] ?></div>
                                <div style="color:rgba(255,255,255,.55);font-size:.82rem;"><?= $f[2] ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="why-choose-stats-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="background:rgba(255,255,255,.06);border-radius:var(--radius-md);padding:28px;text-align:center;border:1px solid rgba(255,255,255,.08);">
                        <i class="fas fa-road fa-2x" style="color:var(--gold);margin-bottom:12px;"></i>
                        <div style="font-size:1.8rem;font-weight:800;color:#fff;font-family:'Barlow Condensed',sans-serif;">500+</div>
                        <div style="color:rgba(255,255,255,.55);font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= $_en?'KM Roads Built':'ኪሜ የተሠሩ መንገዶች' ?></div>
                    </div>
                    <div style="background:rgba(245,166,35,.12);border-radius:var(--radius-md);padding:28px;text-align:center;border:1px solid rgba(245,166,35,.2);">
                        <i class="fas fa-building fa-2x" style="color:var(--gold);margin-bottom:12px;"></i>
                        <div style="font-size:1.8rem;font-weight:800;color:#fff;font-family:'Barlow Condensed',sans-serif;">80+</div>
                        <div style="color:rgba(255,255,255,.55);font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= $_en?'Buildings Constructed':'የተሠሩ ህንፃዎች' ?></div>
                    </div>
                    <div style="background:rgba(245,166,35,.12);border-radius:var(--radius-md);padding:28px;text-align:center;border:1px solid rgba(245,166,35,.2);">
                        <i class="fas fa-users fa-2x" style="color:var(--gold);margin-bottom:12px;"></i>
                        <div style="font-size:1.8rem;font-weight:800;color:#fff;font-family:'Barlow Condensed',sans-serif;">200+</div>
                        <div style="color:rgba(255,255,255,.55);font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= $_en?'Employees':'ሠራተኞች' ?></div>
                    </div>
                    <div style="background:rgba(255,255,255,.06);border-radius:var(--radius-md);padding:28px;text-align:center;border:1px solid rgba(255,255,255,.08);">
                        <i class="fas fa-award fa-2x" style="color:var(--gold);margin-bottom:12px;"></i>
                        <div style="font-size:1.8rem;font-weight:800;color:#fff;font-family:'Barlow Condensed',sans-serif;">15+</div>
                        <div style="color:rgba(255,255,255,.55);font-size:.78rem;text-transform:uppercase;letter-spacing:.8px;"><?= $_en?'Years Experience':'ዓመት ልምድ' ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ RECENT PROJECTS ═══════════════════ -->
<section class="section section-alt">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-label"><?= $_en ? 'Our Work' : 'ሥራዎቻችን' ?></span>
            <h2 class="section-title"><?= $_en ? 'Recent Projects' : 'የቅርብ ጊዜ ፕሮጀክቶች' ?></h2>
            <div class="divider-line"></div>
        </div>

        <!-- Cards only — modals rendered OUTSIDE below -->
        <div class="projects-grid mt-5">
            <?php foreach ($projects as $i => $p):
                $img      = media_url($p['cover_image'] ?? '');
                $p_title  = $LANG==='am' ? ($p['title_am']??$p['title_en']) : $p['title_en'];
                $p_desc   = $LANG==='am' ? ($p['description_am']??$p['description_en']) : ($p['description_en']??'');
                $p_loc    = $LANG==='am' ? ($p['location_am']??$p['location_en']) : ($p['location_en']??'');
                $modal_id = 'projModal'.$p['id'];
            ?>
            <div class="proj-hover-card mk-card" data-aos="zoom-in"
                 style="animation-delay:<?= $i*0.15 ?>s;cursor:pointer;"
                 onclick="openDetailModal('<?= $modal_id ?>')">
                <?php if ($img): ?>
                <img class="proj-bg" src="<?= e($img) ?>" alt="<?= e($p_title) ?>">
                <?php else: ?>
                <div class="proj-bg" style="height:260px;background:linear-gradient(135deg,var(--navy),var(--navy-light));display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-project-diagram" style="font-size:3rem;color:rgba(245,166,35,.25);"></i>
                </div>
                <?php endif; ?>
                <div class="proj-strip">
                    <span class="card-badge"><?= ucfirst($p['category']) ?></span>
                    <span class="card-status status-<?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span>
                    <h3 class="proj-strip-title"><?= htmlspecialchars($p_title) ?></h3>
                    <?php if ($p_loc): ?><div class="card-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($p_loc) ?></div><?php endif; ?>
                </div>
                <div class="proj-overlay">
                    <h3 class="proj-overlay-title"><?= htmlspecialchars($p_title) ?></h3>
                    <?php if ($p_desc): ?><p class="proj-overlay-desc"><?= htmlspecialchars($p_desc) ?></p><?php endif; ?>
                    <span class="proj-overlay-link"><?= $_en?'Click to View':'ጠቅ ያድርጉ' ?> <i class="fas fa-expand ms-1"></i></span>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($projects)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                <p class="text-muted"><?= $_en ? 'Projects coming soon.' : 'ፕሮጀክቶች ቅርቡኑ ይመጣሉ።' ?></p>
            </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/projects.php" class="btn-mk btn-mk-primary">
                <i class="fas fa-folder-open"></i><?= $_en ? 'View All Projects' : 'ሁሉንም ፕሮጀክቶች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>

<!-- ══ PROJECT MODALS — outside all sections/transforms ══ -->
<?php foreach ($projects as $p):
    $img      = media_url($p['cover_image'] ?? '');
    $p_title  = $LANG==='am' ? ($p['title_am']??$p['title_en']) : $p['title_en'];
    $p_desc   = $LANG==='am' ? ($p['description_am']??$p['description_en']) : ($p['description_en']??'');
    $p_loc    = $LANG==='am' ? ($p['location_am']??$p['location_en']) : ($p['location_en']??'');
    $modal_id = 'projModal'.$p['id'];
?>
<div id="<?= $modal_id ?>" class="detail-modal" onclick="if(event.target===this)closeDetailModal('<?= $modal_id ?>')">
    <div class="detail-modal-box">
        <button class="detail-modal-close" onclick="closeDetailModal('<?= $modal_id ?>')">&times;</button>
        <?php if ($img): ?>
        <div class="detail-modal-img-wrap"><img src="<?= e($img) ?>" alt="<?= e($p_title) ?>" class="detail-modal-img"></div>
        <?php else: ?>
        <div class="detail-modal-no-img"><i class="fas fa-project-diagram"></i></div>
        <?php endif; ?>
        <div class="detail-modal-body">
            <div class="detail-modal-icon"><i class="fas fa-project-diagram"></i></div>
            <h2 class="detail-modal-title"><?= htmlspecialchars($p_title) ?></h2>
            <div class="detail-modal-meta">
                <span><?= ucfirst($p['category']) ?></span>
                <span><?= ucfirst($p['status']) ?></span>
                <?php if ($p_loc): ?><span><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($p_loc) ?></span><?php endif; ?>
            </div>
            <?php if ($p_desc): ?><p class="detail-modal-desc"><?= nl2br(htmlspecialchars($p_desc)) ?></p><?php endif; ?>
            <div class="detail-modal-actions">
                <a href="<?= SITE_URL ?>/projects.php?id=<?= $p['id'] ?>" class="detail-modal-btn"><i class="fas fa-folder-open"></i><?= $_en?'Full Details':'ሙሉ ዝርዝር' ?></a>
                <a href="<?= SITE_URL ?>/projects.php" class="detail-modal-btn detail-modal-btn-outline"><?= $_en?'All Projects':'ሁሉም ፕሮጀክቶች' ?></a>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<!-- ═══════════════════ TESTIMONIALS ═══════════════════ -->
<?php if (!empty($testimonials)): ?>
<section class="section">
    <div class="container">
        <div class="text-center" data-aos="fade-up">
            <span class="section-label"><?= $_en ? 'Client Feedback' : 'የደንበኞች አስተያየት' ?></span>
            <h2 class="section-title"><?= $_en ? 'What Our Clients Say' : 'ደንበኞቻችን ምን ይላሉ' ?></h2>
            <div class="divider-line"></div>
        </div>
        <div class="row g-4 mt-3">
            <?php foreach ($testimonials as $i => $t): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" style="animation-delay:<?= ($i%3)*0.1 ?>s">
                <div class="testimonial-card h-100">
                    <div class="stars"><?= str_repeat('★',$t['rating']) ?><?= str_repeat('☆',5-$t['rating']) ?></div>
                    <p class="content">"<?= htmlspecialchars($LANG==='am' ? ($t['content_am']??$t['content_en']) : $t['content_en']) ?>"</p>
                    <div class="author">
                        <img src="<?= $t['photo_path'] ? SITE_URL.'/'.$t['photo_path'] : 'https://ui-avatars.com/api/?name='.urlencode($t['author_en']).'&background=F5A623&color=1B2A4A&size=48' ?>" alt="<?= htmlspecialchars($t['author_en']) ?>">
                        <div>
                            <div class="name"><?= htmlspecialchars($LANG==='am' ? ($t['author_am']??$t['author_en']) : $t['author_en']) ?></div>
                            <div class="pos"><?= htmlspecialchars($LANG==='am' ? ($t['position_am']??$t['position_en']) : ($t['position_en']??'')) ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ═══════════════════ PARTNERS ═══════════════════ -->
<?php $partners_dark = false; require_once 'includes/partners_section.php'; ?>

<!-- ═══════════════════ VISION / MISSION / VALUES ═══════════════════ -->
<?php
$_vision  = ls($_s, 'about_vision_en');
$_mission = ls($_s, 'about_mission_en');
if ($_vision || $_mission):
?>
<section class="section section-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en ? 'Who We Are' : 'እኛ ማን ነን' ?></span>
            <h2 class="section-title"><?= $_en ? 'Vision, Mission & Values' : 'ራዕይ፣ ተልዕኮ እና እሴቶች' ?></h2>
            <div class="divider-line"></div>
        </div>
        <div class="row g-4">
            <?php if ($_vision): ?>
            <div class="col-md-4" data-aos="fade-up">
                <div style="background:var(--bg-card);border-radius:var(--radius);padding:36px 28px;height:100%;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);text-align:center;">
                    <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.8rem;color:var(--navy-deep);"><i class="fas fa-eye"></i></div>
                    <h3 style="font-size:1.15rem;margin-bottom:14px;color:var(--navy);"><?= $_en?'Our Vision':'ራዕያችን' ?></h3>
                    <p style="color:var(--text-muted);font-size:.9rem;line-height:1.75;"><?= htmlspecialchars($_vision) ?></p>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($_mission): ?>
            <div class="col-md-4" data-aos="fade-up" style="animation-delay:.1s">
                <div style="background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:var(--radius);padding:36px 28px;height:100%;box-shadow:var(--shadow-sm);text-align:center;">
                    <div style="width:70px;height:70px;background:rgba(255,255,255,.2);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.8rem;color:var(--navy-deep);"><i class="fas fa-bullseye"></i></div>
                    <h3 style="font-size:1.15rem;margin-bottom:14px;color:var(--navy-deep);"><?= $_en?'Our Mission':'ተልዕኮአችን' ?></h3>
                    <p style="color:rgba(15,27,48,.85);font-size:.9rem;line-height:1.75;"><?= htmlspecialchars($_mission) ?></p>
                </div>
            </div>
            <?php endif; ?>
            <div class="col-md-4" data-aos="fade-up" style="animation-delay:.2s">
                <div style="background:var(--bg-card);border-radius:var(--radius);padding:36px 28px;height:100%;box-shadow:var(--shadow-sm);border:1px solid var(--border-light);text-align:center;">
                    <div style="width:70px;height:70px;background:linear-gradient(135deg,var(--gold),var(--gold-dark));border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:1.8rem;color:var(--navy-deep);"><i class="fas fa-star"></i></div>
                    <h3 style="font-size:1.15rem;margin-bottom:14px;color:var(--navy);"><?= $_en?'Our Core Values':'መሠረታዊ እሴቶቻችን' ?></h3>
                    <ul style="list-style:none;padding:0;text-align:left;color:var(--text-muted);font-size:.88rem;">
                        <?php $vals=$_en?['Quality & Excellence','Integrity & Transparency','Safety First','Community Impact','Innovation']:['ጥራት እና ብቃት','ታማኝነት እና ግልፅነት','ደህንነት ቅድሚያ','ማህበረሰብ ውጤት','ፈጠራ']; foreach($vals as $v): ?>
                        <li style="padding:6px 0;display:flex;align-items:center;gap:8px;border-bottom:1px solid var(--border-light);"><i class="fas fa-check-circle" style="color:var(--gold);flex-shrink:0;"></i> <?= $v ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/about.php" class="btn-mk btn-mk-outline-dark"><i class="fas fa-info-circle"></i><?= $_en?'Learn More About Us':'ስለ እኛ የበለጠ ይወቁ' ?></a>
        </div>
    </div>
</section>
<?php endif; ?>



<!-- ═══════════════════ TEAM (Featured) ═══════════════════ -->
<?php
$home_team = [];
$res_ht = $conn->query("SELECT * FROM team WHERE is_active=1 ORDER BY sort_order,id LIMIT 8");
while ($r = $res_ht->fetch_assoc()) $home_team[] = $r;
?>
<?php if (!empty($home_team)): ?>
<section class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en ? 'Our People' : 'ሰዎቻችን' ?></span>
            <h2 class="section-title"><?= $_en ? 'Meet Our Team' : 'ቡድናችንን ይተዋወቁ' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en ? 'The experienced professionals behind every successful project.'
                          : 'በእያንዳንዱ ስኬታማ ፕሮጀክት ጀርባ ያሉ ልምድ ያላቸው ባለሙያዎች።' ?>
            </p>
        </div>
        <div class="team-grid">
            <?php foreach ($home_team as $i => $m):
                $m_name = $LANG==='am' ? ($m['name_am']??$m['name_en']) : $m['name_en'];
                $m_pos  = $LANG==='am' ? ($m['position_am']??$m['position_en']) : $m['position_en'];
                $m_img  = media_url($m['photo_path'] ?? '', 'https://ui-avatars.com/api/?name='.urlencode($m['name_en']).'&background=E89611&color=0E1729&size=200');
            ?>
            <div class="team-card" data-aos="zoom-in" style="animation-delay:<?= $i*0.08 ?>s;cursor:pointer;"
                 onclick="openTeamModal(<?= $m['id'] ?>)">
                <img class="avatar" src="<?= htmlspecialchars($m_img) ?>" alt="<?= htmlspecialchars($m_name) ?>">
                <h4><?= htmlspecialchars($m_name) ?></h4>
                <div class="position"><?= htmlspecialchars($m_pos) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/about.php#team" class="btn-mk btn-mk-outline-dark">
                <i class="fas fa-users"></i><?= $_en ? 'View Full Team' : 'ሙሉ ቡድን ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>

<!-- ══ TEAM MODALS (home page) — same as about.php ══ -->
<?php foreach ($home_team as $m):
    $m_name = $LANG==='am' ? ($m['name_am']??$m['name_en']) : $m['name_en'];
    $m_pos  = $LANG==='am' ? ($m['position_am']??$m['position_en']) : $m['position_en'];
    $m_bio  = $LANG==='am' ? ($m['bio_am']??$m['bio_en']) : $m['bio_en'];
    $m_img  = media_url($m['photo_path'] ?? '', 'https://ui-avatars.com/api/?name='.urlencode($m['name_en']).'&background=E89611&color=0E1729&size=200');
?>
<div id="teamModal<?= $m['id'] ?>" class="team-modal-backdrop">
    <div class="team-modal-box">
        <button class="detail-modal-close" onclick="closeTeamModal(<?= $m['id'] ?>)">&times;</button>
        <!-- Header -->
        <div style="background:linear-gradient(135deg,var(--navy-deep),var(--navy));padding:36px 28px;text-align:center;">
            <img src="<?= htmlspecialchars($m_img) ?>"
                 style="width:110px;height:110px;border-radius:50%;object-fit:cover;
                        border:4px solid var(--gold);box-shadow:0 4px 16px rgba(0,0,0,.3);margin-bottom:14px;">
            <h3 style="color:#fff;margin:0 0 6px;font-size:1.2rem;"><?= htmlspecialchars($m_name) ?></h3>
            <span style="color:var(--gold);font-weight:700;font-size:.9rem;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;">
                <?= htmlspecialchars($m_pos) ?>
            </span>
        </div>
        <!-- Body -->
        <div style="background:var(--bg-card);padding:28px;">
            <?php if (!empty($m_bio)): ?>
            <div style="margin-bottom:20px;">
                <h5 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:8px;">
                    <i class="fas fa-user me-1"></i><?= $_en ? 'About' : 'ስለ' ?>
                </h5>
                <p style="color:var(--text);line-height:1.7;font-size:.9rem;margin:0;">
                    <?= nl2br(htmlspecialchars($m_bio)) ?>
                </p>
            </div>
            <?php endif; ?>
            <?php
            $contacts = [];
            if (!empty($m['phone']))        $contacts[] = ['fas fa-phone',   '#27ae60', 'tel:'.$m['phone'],    $m['phone']];
            if (!empty($m['email']))        $contacts[] = ['fas fa-envelope','#B86E00', 'mailto:'.$m['email'], $m['email']];
            if ($u = safe_url($m['linkedin_url'] ?? '', '')) $contacts[] = ['fab fa-linkedin','#0077b5', $u, 'LinkedIn'];
            if ($u = safe_url($m['facebook_url'] ?? '', '')) $contacts[] = ['fab fa-facebook','#1877f2', $u, 'Facebook'];
            if ($u = safe_url($m['telegram_url'] ?? '', '')) $contacts[] = ['fab fa-telegram','#0088cc', $u, 'Telegram'];
            if (!empty($contacts)):
            ?>
            <div>
                <h5 style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);margin-bottom:12px;">
                    <i class="fas fa-address-card me-1"></i><?= $_en ? 'Contact' : 'ያናጋሩ' ?>
                </h5>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <?php foreach ($contacts as $ct): ?>
                    <a href="<?= htmlspecialchars($ct[2]) ?>"
                       target="<?= strpos($ct[2],'http')===0?'_blank':'_self' ?>" rel="noopener"
                       style="display:flex;align-items:center;gap:12px;padding:10px 14px;
                              background:var(--bg-alt);border-radius:var(--radius-sm);text-decoration:none;
                              color:var(--text);border:1px solid var(--border-light);">
                        <div style="width:34px;height:34px;border-radius:50%;background:<?= $ct[1] ?>;
                                    color:#fff;display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;">
                            <i class="<?= $ct[0] ?>"></i>
                        </div>
                        <span style="font-size:.875rem;font-weight:500;"><?= htmlspecialchars($ct[3]) ?></span>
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

<!-- ═══════════════════ CTA ═══════════════════ -->
<section style="background:linear-gradient(135deg,var(--gold-dark),var(--gold));padding:60px 0;">
    <div class="container text-center" data-aos="zoom-in">
        <h2 style="color:var(--navy-deep);margin-bottom:12px;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;"><?= $_en ? 'Ready to Start Your Project?' : 'ፕሮጀክትዎን ለመጀመር ዝግጁ ነዎት?' ?></h2>
        <p style="color:rgba(15,27,48,.8);max-width:560px;margin:0 auto 32px;font-size:1.05rem;"><?= $_en ? 'Contact us today for a free consultation and project quote. We serve Amhara Region and all of Ethiopia.' : 'ዛሬ ለነፃ ምክር ቤት እና የፕሮጀክት ዋጋ ያነጋግሩን።' ?></p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-outline-dark"><i class="fas fa-envelope"></i><?= $_en ? 'Send Inquiry' : 'ጥያቄ ይላኩ' ?></a>
            <?php if (ls($_s,'phone1')): ?>
            <a href="tel:<?= htmlspecialchars(ls($_s,'phone1')) ?>" class="btn-mk" style="background:var(--navy);color:var(--gold);border:2px solid var(--navy);">
                <i class="fas fa-phone"></i><?= htmlspecialchars(ls($_s,'phone1')) ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>

