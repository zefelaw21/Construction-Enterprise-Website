<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';

// ── Single service view ──────────────────────────────────────
$single = null;
$svc_gallery = [];
if (isset($_GET['id'])) {
    $sid    = (int)$_GET['id'];
    $single = $conn->query("SELECT * FROM services WHERE id=$sid AND is_active=1")->fetch_assoc();
    if ($single) {
        $sgr = $conn->query("SELECT * FROM media WHERE category='service_{$sid}' ORDER BY uploaded_at ASC");
        while ($sgr && $sgrw = $sgr->fetch_assoc()) $svc_gallery[] = $sgrw;
    }
}

$services = [];
$res = $conn->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $services[] = $r;

$page_title = $single
    ? ($LANG==='am' ? ($single['title_am']??$single['title_en']) : $single['title_en'])
    : ($_en ? 'Services' : 'አገልግሎቶች');

require_once 'includes/header.php';

if ($single):
    $svc_title = $LANG==='am' ? ($single['title_am']??$single['title_en']) : $single['title_en'];
    $svc_desc  = $LANG==='am' ? ($single['description_am']??$single['description_en']) : $single['description_en'];
    $svc_src   = '';
    if ($single['image_path']) {
        $svc_src = (strpos($single['image_path'],'http')===0)
            ? $single['image_path']
            : SITE_URL.'/'.$single['image_path'];
    }
?>
<!-- ── SINGLE SERVICE VIEW ── -->
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en?'Service Detail':'የአገልግሎት ዝርዝር' ?></span>
        <h1><?= htmlspecialchars($svc_title) ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/services.php"><?= $_en?'Services':'አገልግሎቶች' ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars(truncate($svc_title,40)) ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Back Button -->
        <div class="mb-4">
            <a href="<?= SITE_URL ?>/services.php" class="btn-mk btn-mk-outline-dark" style="display:inline-flex;">
                <i class="fas fa-arrow-left"></i><?= $_en?'Back to Services':'ወደ አገልግሎቶች ተመለስ' ?>
            </a>
        </div>

        <div class="row g-5">
            <!-- Main content -->
            <div class="col-lg-8">
                <?php if ($svc_src): ?>
                <div style="border-radius:var(--radius);overflow:hidden;margin-bottom:28px;">
                    <img src="<?= htmlspecialchars($svc_src) ?>"
                         alt="<?= htmlspecialchars($svc_title) ?>"
                         style="width:100%;max-height:460px;object-fit:cover;display:block;">
                </div>
                <?php endif; ?>

                <?php if ($svc_desc): ?>
                <h3 style="margin-bottom:16px;"><?= $_en?'Service Description':'የአገልግሎት መግለጫ' ?></h3>
                <div style="color:var(--text-muted);line-height:1.85;font-size:.97rem;">
                    <?= nl2br(htmlspecialchars($svc_desc)) ?>
                </div>
                <?php endif; ?>

                <?php if (!empty($svc_gallery)): ?>
                <h4 style="margin:32px 0 16px;"><?= $_en?'Gallery':'ምስሎች' ?></h4>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px;">
                    <?php foreach ($svc_gallery as $sgi):
                        $sgi_src   = media_url($sgi['file_path'] ?? '');
                        $sgi_title = e($sgi['title_en'] ?? '');
                    ?>
                    <div style="overflow:hidden;cursor:pointer;aspect-ratio:4/3;"
                         data-lightbox="<?= htmlspecialchars($sgi_src) ?>"
                         data-caption-title="<?= $sgi_title ?>">
                        <img src="<?= htmlspecialchars($sgi_src) ?>"
                             alt="<?= $sgi_title ?>"
                             style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease;"
                             onmouseover="this.style.transform='scale(1.05)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div style="background:var(--bg-alt);border-radius:var(--radius);padding:28px;position:sticky;top:100px;border:1px solid var(--border-light);">
                    <div style="width:56px;height:56px;background:var(--gold);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;color:var(--navy-deep);font-size:1.4rem;margin-bottom:18px;">
                        <i class="<?= htmlspecialchars($single['icon']) ?>"></i>
                    </div>
                    <h4 style="margin-bottom:8px;font-size:1.05rem;color:var(--navy);"><?= htmlspecialchars($svc_title) ?></h4>
                    <p style="color:var(--text-muted);font-size:.85rem;line-height:1.7;margin-bottom:24px;">
                        <?= htmlspecialchars(truncate($svc_desc, 160)) ?>
                    </p>
                    <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-primary w-100 mt-2" style="justify-content:center;">
                        <i class="fas fa-phone"></i><?= $_en?'Get a Quote':'ዋጋ ያግኙ' ?>
                    </a>
                    <a href="<?= SITE_URL ?>/services.php" class="btn-mk btn-mk-outline-dark w-100 mt-2" style="justify-content:center;">
                        <i class="fas fa-arrow-left"></i><?= $_en?'All Services':'ሁሉም አገልግሎቶች' ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── Other Services ── -->
<?php
$_other_svcs = [];
if ($single):
$_os_res = $conn->query("SELECT * FROM services WHERE is_active=1 AND id != {$single['id']} ORDER BY sort_order,id");
while ($_os_r = $_os_res->fetch_assoc()) $_other_svcs[] = $_os_r;
endif;
if (!empty($_other_svcs)):
?>
<section class="section section-alt">
    <div class="container">
        <div class="mb-4">
            <span class="section-label"><?= $_en?'More Services':'ሌሎች አገልግሎቶች' ?></span>
            <h3 class="section-title" style="font-size:1.6rem;"><?= $_en?'Other Services':'ሌሎች አገልግሎቶች' ?></h3>
            <div class="divider-line" style="margin:8px 0 0;"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($_other_svcs as $_os):
                $_os_title = $LANG==='am' ? ($_os['title_am']??$_os['title_en']) : $_os['title_en'];
                $_os_desc  = $LANG==='am' ? ($_os['description_am']??$_os['description_en']) : $_os['description_en'];
                $_os_src   = '';
                if (!empty($_os['image_path'])) $_os_src = (strpos($_os['image_path'],'http')===0) ? $_os['image_path'] : SITE_URL.'/'.$_os['image_path'];
            ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= SITE_URL ?>/services.php?id=<?= $_os['id'] ?>"
                   class="svc-hover-card" style="min-height:220px;cursor:pointer;text-decoration:none;display:flex;flex-direction:column;">
                    <?php if ($_os_src): ?>
                    <img src="<?= htmlspecialchars($_os_src) ?>" alt="<?= htmlspecialchars($_os_title) ?>" class="svc-bg">
                    <?php else: ?>
                    <div class="svc-bg svc-no-img"><i class="<?= htmlspecialchars($_os['icon']) ?>"></i></div>
                    <?php endif; ?>
                    <div class="svc-strip">
                        <div class="svc-icon-sm"><i class="<?= htmlspecialchars($_os['icon']) ?>"></i></div>
                        <span class="svc-name"><?= htmlspecialchars($_os_title) ?></span>
                    </div>
                    <div class="svc-overlay">
                        <div class="svc-icon-lg"><i class="<?= htmlspecialchars($_os['icon']) ?>"></i></div>
                        <h3 class="svc-overlay-title"><?= htmlspecialchars($_os_title) ?></h3>
                        <p class="svc-overlay-desc"><?= htmlspecialchars(truncate($_os_desc,120)) ?></p>
                        <span class="svc-overlay-link"><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?> <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= SITE_URL ?>/services.php" class="btn-mk btn-mk-outline-dark">
                <i class="fas fa-th-large"></i><?= $_en?'View All Services':'ሁሉንም አገልግሎቶች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php else: // ── SERVICE LIST VIEW ── ?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en?'What We Offer':'ምን እናቀርባለን' ?></span>
        <h1><?= $_en?'Our Construction Services':'የግንባታ አገልግሎቶቻችን' ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item active"><?= $_en?'Services':'አገልግሎቶች' ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Intro -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-label"><?= $_en?'Full Service':'ሙሉ አገልግሎት' ?></span>
                <h2 class="section-title"><?= $_en?'End-to-End Construction Solutions':'ከጅምሩ እስከ ፍፃሜ የግንባታ መፍትሄዎች' ?></h2>
                <div class="divider-line" style="margin:12px 0 24px;"></div>
                <p style="color:var(--text-muted);line-height:1.8;">
                    <?= $_en
                        ? 'Menkorer Construction provides comprehensive engineering and construction services for government agencies, private developers, and NGOs across Ethiopia. With our experienced team and modern equipment fleet, we handle projects of any scale and complexity.'
                        : 'መንቆረር ኮንስትራክሽን በኢትዮጵያ ለመንግሥት ኤጀንሲዎች፣ ለግል ልማቶች እና ለኤንጂኦዎች ሁሉን አቀፍ የምህንድስና እና የግንባታ አገልግሎቶችን ያቀርባል።' ?>
                </p>
                <div class="d-flex gap-3 mt-4 flex-wrap">
                    <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-primary">
                        <i class="fas fa-phone"></i><?= $_en?'Get a Quote':'ዋጋ ያግኙ' ?>
                    </a>
                    <a href="<?= SITE_URL ?>/projects.php" class="btn-mk btn-mk-outline-dark">
                        <i class="fas fa-folder-open"></i><?= $_en?'View Projects':'ፕሮጀክቶችን ይመልከቱ' ?>
                    </a>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="row g-3">
                    <?php
                    $highlights = $_en
                        ? [['fas fa-certificate','Licensed & Certified','Grade-A contractor registration'],
                           ['fas fa-clock','On-Time Delivery','Proven project delivery track record'],
                           ['fas fa-tools','Modern Equipment','45+ heavy machinery units available'],
                           ['fas fa-users','Expert Team','60+ certified engineers on staff']]
                        : [['fas fa-certificate','ፈቃድ ያለው','ደረጃ-ሀ ስምምነት ምዝገባ'],
                           ['fas fa-clock','ወቅቱን ጠብቆ','የተረጋገጠ የፕሮጀክት አቅርቦት'],
                           ['fas fa-tools','ዘመናዊ ማሽነሪ','45+ ከባድ ማሽነሪ ዝግጁ'],
                           ['fas fa-users','ልምድ ያለው ቡድን','60+ የምስክር ወረቀት ያላቸው መሐንዲሶች']];
                    foreach ($highlights as $h): ?>
                    <div class="col-6">
                        <div style="background:var(--bg-alt);border-radius:var(--radius);padding:20px;height:100%;">
                            <i class="<?= $h[0] ?>" style="color:var(--gold);font-size:1.5rem;margin-bottom:10px;display:block;"></i>
                            <div style="font-weight:700;font-size:.9rem;margin-bottom:4px;color:var(--navy);"><?= $h[1] ?></div>
                            <div style="color:var(--text-muted);font-size:.8rem;"><?= $h[2] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Services Cards — link directly to detail page, no popup -->
        <div class="row g-4">
            <?php foreach ($services as $i => $sv):
                $svc_title = $LANG==='am' ? ($sv['title_am']??$sv['title_en']) : $sv['title_en'];
                $svc_desc  = $LANG==='am' ? ($sv['description_am']??$sv['description_en']) : $sv['description_en'];
                $svc_src   = '';
                if ($sv['image_path']) {
                    $svc_src = (strpos($sv['image_path'], 'http') === 0)
                        ? $sv['image_path']
                        : SITE_URL . '/' . $sv['image_path'];
                }
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" style="animation-delay:<?= $i*0.08 ?>s">
                <a href="<?= SITE_URL ?>/services.php?id=<?= $sv['id'] ?>"
                   class="svc-hover-card" style="min-height:280px;cursor:pointer;text-decoration:none;display:flex;flex-direction:column;">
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
                        <span class="svc-overlay-link"><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?> <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Process Steps -->
<section class="section section-dark">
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

<!-- CTA -->
<section style="background:linear-gradient(135deg,var(--gold-dark),var(--gold));padding:60px 0;">
    <div class="container text-center" data-aos="zoom-in">
        <h2 style="color:var(--navy-deep);margin-bottom:12px;font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;"><?= $_en?'Need a Construction Service?':'የግንባታ አገልግሎት ያስፈልጋል?' ?></h2>
        <p style="color:rgba(15,27,48,.8);margin-bottom:28px;">
            <?= $_en?'Contact our team today for a free consultation and detailed quote.'
                     :'ዛሬ ለነፃ ምክርና ዝርዝር ዋጋ ቡድናችንን ያናጋሩ።' ?>
        </p>
        <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-outline-dark">
            <i class="fas fa-envelope"></i><?= $_en?'Request a Quote':'ዋጋ ይጠይቁ' ?>
        </a>
    </div>
</section>

<!-- ── Projects Section at end of Services list ── -->
<?php
$_end_projects = [];
$_ep_res = $conn->query("SELECT * FROM projects ORDER BY is_featured DESC, created_at DESC");
while ($_ep_r = $_ep_res->fetch_assoc()) $_end_projects[] = $_ep_r;
if (!empty($_end_projects)):
?>
<section class="section section-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'Our Work':'ሥራዎቻችን' ?></span>
            <h2 class="section-title"><?= $_en?'Our Projects':'ፕሮጀክቶቻችን' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en?'See our construction projects across Ethiopia.'
                         :'በኢትዮጵያ ያለ የግንባታ ፕሮጀክቶቻችንን ይመልከቱ።' ?>
            </p>
        </div>
        <div class="projects-grid">
            <?php foreach ($_end_projects as $i => $_ep):
                $_ep_img   = media_url($_ep['cover_image'] ?? '');
                $_ep_title = $LANG==='am' ? ($_ep['title_am']??$_ep['title_en']) : $_ep['title_en'];
                $_ep_loc   = $LANG==='am' ? ($_ep['location_am']??$_ep['location_en']) : ($_ep['location_en']??'');
            ?>
            <a href="<?= SITE_URL ?>/projects.php?id=<?= $_ep['id'] ?>" class="proj-hover-card mk-card" data-aos="zoom-in"
               style="animation-delay:<?= ($i%3)*0.08 ?>s;text-decoration:none;cursor:pointer;">
                <?php if ($_ep_img): ?>
                <img class="proj-bg" src="<?= htmlspecialchars($_ep_img) ?>" alt="<?= htmlspecialchars($_ep_title) ?>">
                <?php else: ?>
                <div class="proj-bg" style="height:260px;background:linear-gradient(135deg,var(--navy),var(--navy-light));display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-project-diagram" style="font-size:3rem;color:rgba(245,166,35,.25);"></i>
                </div>
                <?php endif; ?>
                <div class="proj-strip">
                    <span class="card-badge"><?= ucfirst($_ep['category']) ?></span>
                    <span class="card-status status-<?= $_ep['status'] ?>"><?= ucfirst($_ep['status']) ?></span>
                    <h3 class="proj-strip-title"><?= htmlspecialchars($_ep_title) ?></h3>
                    <?php if ($_ep_loc): ?><div class="card-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($_ep_loc) ?></div><?php endif; ?>
                </div>
                <div class="proj-overlay">
                    <h3 class="proj-overlay-title"><?= htmlspecialchars($_ep_title) ?></h3>
                    <span class="proj-overlay-link"><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?> <i class="fas fa-arrow-right ms-1"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/projects.php" class="btn-mk btn-mk-primary">
                <i class="fas fa-folder-open"></i><?= $_en?'View All Projects':'ሁሉንም ፕሮጀክቶች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

