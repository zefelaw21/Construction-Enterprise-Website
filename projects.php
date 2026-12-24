<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';

// Single project view
$single = null;
$single_images = [];
if (isset($_GET['id'])) {
    $pid = (int)$_GET['id'];
    $r_single = $conn->query("SELECT * FROM projects WHERE id=$pid");
    $single = $r_single ? $r_single->fetch_assoc() : null;
    if ($single) {
        $r_imgs = $conn->query("SELECT * FROM project_images WHERE project_id=$pid ORDER BY sort_order,id");
        while ($r_imgs && $r = $r_imgs->fetch_assoc()) $single_images[] = $r;
    }
}

$page_title = $single
    ? ($LANG==='am' ? ($single['title_am']??$single['title_en']) : $single['title_en'])
    : ($_en ? 'Project Portfolio' : 'የፕሮጀክት ፖርትፎሊዮ');

// All projects (list view)
$filter_status = $_GET['status'] ?? 'all';
$filter_cat    = $_GET['cat'] ?? 'all';

$where = [];
if ($filter_status !== 'all') $where[] = "status='".$conn->real_escape_string($filter_status)."'";
if ($filter_cat !== 'all')    $where[] = "category='".$conn->real_escape_string($filter_cat)."'";
$where_sql = $where ? 'WHERE '.implode(' AND ', $where) : '';

$total  = (int)$conn->query("SELECT COUNT(*) FROM projects $where_sql")->fetch_row()[0];
$page   = max(1,(int)($_GET['p'] ?? 1));
$pp     = 9;
$offset = ($page-1)*$pp;
$pag    = paginate($total,$pp,$page,"projects.php?p=%d".($filter_status!=='all'?"&status=".urlencode($filter_status):'').($filter_cat!=='all'?"&cat=".urlencode($filter_cat):''));

$projects = [];
$res = $conn->query("SELECT * FROM projects $where_sql ORDER BY is_featured DESC, created_at DESC LIMIT $pp OFFSET $offset");
while ($r = $res->fetch_assoc()) $projects[] = $r;

require_once 'includes/header.php';

if ($single): // ── SINGLE PROJECT ──
?>
<section class="page-hero">
    <div class="container position-relative">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="badge" style="background:var(--gold);color:var(--navy-deep);font-family:'Barlow Condensed',sans-serif;font-weight:800;"><?= ucfirst($single['category']) ?></span>
            <span class="badge status-<?= $single['status'] ?>"><?= ucfirst($single['status']) ?></span>
        </div>
        <h1 style="max-width:800px;"><?= htmlspecialchars($LANG==='am' ? ($single['title_am']??$single['title_en']) : $single['title_en']) ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/projects.php"><?= $_en?'Projects':'ፕሮጀክቶች' ?></a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars(truncate($LANG==='am' ? ($single['title_am']??$single['title_en']) : $single['title_en'],40)) ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Back Button -->
        <div class="mb-4">
            <a href="<?= SITE_URL ?>/projects.php" class="btn-mk btn-mk-outline-dark" style="display:inline-flex;">
                <i class="fas fa-arrow-left"></i><?= $_en?'Back to Projects':'ወደ ፕሮጀክቶች ተመለስ' ?>
            </a>
        </div>
        <div class="row g-5">
            <!-- Images -->
            <div class="col-lg-8">
                <!-- Cover image -->
                <?php
                $cover_src = '';
                if (!empty($single['cover_image'])) {
                    $cover_src = (strpos($single['cover_image'], 'http') === 0)
                        ? $single['cover_image']
                        : SITE_URL . '/' . ltrim($single['cover_image'], '/');
                }
                ?>
                <?php if ($cover_src): ?>
                <div style="overflow:hidden;margin-bottom:20px;cursor:pointer;position:relative;"
                     data-lightbox="<?= htmlspecialchars($cover_src) ?>"
                     data-caption-title="<?= htmlspecialchars($LANG==='am' ? ($single['title_am']??$single['title_en']) : $single['title_en']) ?>">
                    <img src="<?= htmlspecialchars($cover_src) ?>"
                         alt="<?= htmlspecialchars($single['title_en']) ?>"
                         style="width:100%;max-height:480px;object-fit:cover;display:block;transition:transform .4s ease;">
                    <div style="position:absolute;bottom:14px;right:14px;background:rgba(15,27,48,.7);
                                color:var(--gold);border:1px solid rgba(245,166,35,.4);
                                padding:6px 12px;font-size:.78rem;font-weight:700;
                                font-family:'Barlow Condensed',sans-serif;letter-spacing:.5px;text-transform:uppercase;">
                        <i class="fas fa-search-plus me-1"></i><?= $_en?'Click to Enlarge':'ለማስፋት ጠቅ ያድርጉ' ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Gallery thumbnails — each clickable -->
                <?php if (!empty($single_images)): ?>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:10px;margin-bottom:20px;">
                    <?php foreach ($single_images as $img):
                        $img_src = media_url($img['image_path'] ?? '');
                        $cap_title = e($LANG==='am' ? ($img['caption_am']??$img['caption_en']??'') : ($img['caption_en']??''));
                    ?>
                    <div style="border-radius:var(--radius-sm);overflow:hidden;cursor:pointer;position:relative;aspect-ratio:4/3;"
                         data-lightbox="<?= htmlspecialchars($img_src) ?>"
                         data-caption-title="<?= $cap_title ?>"
                         data-caption-desc="">
                        <img src="<?= htmlspecialchars($img_src) ?>"
                             alt="<?= $cap_title ?>"
                             style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease;">
                        <div style="position:absolute;inset:0;background:rgba(245,166,35,0);transition:background .3s;"
                             onmouseover="this.style.background='rgba(245,166,35,.15)'"
                             onmouseout="this.style.background='rgba(245,166,35,0)'"></div>
                        <?php if ($cap_title): ?>
                        <div style="position:absolute;bottom:0;left:0;right:0;padding:4px 8px;
                                    background:linear-gradient(transparent,rgba(0,0,0,.7));
                                    color:#fff;font-size:.7rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            <?= $cap_title ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Description -->
                <?php if ($single['description_en']): ?>
                <div class="mt-5">
                    <h3 style="margin-bottom:16px;"><?= $_en?'Project Description':'የፕሮጀክት መግለጫ' ?></h3>
                    <div style="color:var(--text-muted);line-height:1.8;">
                        <?= nl2br(htmlspecialchars($LANG==='am' ? ($single['description_am']??$single['description_en']) : $single['description_en'])) ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Testimonial -->
                <?php if ($single['testimonial_en']): ?>
                <div class="testimonial-card mt-5">
                    <div class="stars">★★★★★</div>
                    <p class="content">"<?= htmlspecialchars($LANG==='am' ? ($single['testimonial_am']??$single['testimonial_en']) : $single['testimonial_en']) ?>"</p>
                    <div class="author">
                        <div style="width:44px;height:44px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;color:var(--navy-deep);font-weight:800;font-family:'Barlow Condensed',sans-serif;">
                            <?= strtoupper(substr($single['testimonial_author_en'] ?? 'C', 0, 1)) ?>
                        </div>
                        <div>
                            <div class="name"><?= htmlspecialchars($LANG==='am' ? ($single['testimonial_author_am']??$single['testimonial_author_en']) : $single['testimonial_author_en']) ?></div>
                            <div class="pos"><?= $_en?'Client':'ደንበኛ' ?></div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Details Sidebar -->
            <div class="col-lg-4">
                <div style="background:var(--bg-alt);border-radius:var(--radius);padding:28px;position:sticky;top:100px;border:1px solid var(--border-light);">
                    <h4 style="margin-bottom:20px;font-size:1.05rem;color:var(--navy);"><?= $_en?'Project Details':'የፕሮጀክት ዝርዝር' ?></h4>
                    <?php
                    $details = [];
                    if ($single['status'])     $details[] = ['fas fa-circle', $_en?'Status':'ሁኔታ', ucfirst($single['status'])];
                    if ($single['category'])   $details[] = ['fas fa-tag', $_en?'Category':'ምድብ', ucfirst($single['category'])];
                    if ($single['client_en'])  $details[] = ['fas fa-user-tie', $_en?'Client':'ደንበኛ', $LANG==='am' ? ($single['client_am']??$single['client_en']) : $single['client_en']];
                    if ($single['location_en'])$details[] = ['fas fa-map-marker-alt', $_en?'Location':'ቦታ', $LANG==='am' ? ($single['location_am']??$single['location_en']) : $single['location_en']];
                    if ($single['start_date']) $details[] = ['fas fa-calendar-alt', $_en?'Start Date':'የጀማሪ ቀን', format_date($single['start_date'], $LANG)];
                    if ($single['end_date'])   $details[] = ['fas fa-calendar-check', $_en?'End Date':'የማብቂያ ቀን', format_date($single['end_date'], $LANG)];
                    foreach ($details as $d): ?>
                    <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid var(--border-light);">
                        <i class="<?= $d[0] ?>" style="color:var(--gold);width:16px;margin-top:3px;"></i>
                        <div>
                            <div style="font-size:.78rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;"><?= $d[1] ?></div>
                            <div style="font-weight:600;font-size:.9rem;"><?= htmlspecialchars($d[2]) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <!-- GPS Map -->
                    <?php if ($single['gps_lat'] && $single['gps_lng']): ?>
                    <div class="mt-4">
                        <div style="font-size:.78rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px;">
                            <i class="fas fa-map me-1"></i><?= $_en?'Project Location':'የፕሮጀክት ቦታ' ?>
                        </div>
                        <div id="projectMap" style="height:200px;border-radius:var(--radius-sm);overflow:hidden;"></div>
                    </div>
                    <?php endif; ?>

                    <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-primary w-100 mt-4" style="justify-content:center;">
                        <i class="fas fa-envelope"></i><?= $_en?'Request Similar Project':'ተመሳሳይ ፕሮጀክት ይጠይቁ' ?>
                    </a>
                    <a href="<?= SITE_URL ?>/projects.php" class="btn-mk btn-mk-outline-dark w-100 mt-2" style="justify-content:center;">
                        <i class="fas fa-arrow-left"></i><?= $_en?'All Projects':'ሁሉም ፕሮጀክቶች' ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── More Projects ── -->
<?php
$_more_projects = [];
if ($single):
$_mp_res = $conn->query("SELECT * FROM projects WHERE id != {$single['id']} ORDER BY is_featured DESC, created_at DESC");
while ($_mp_r = $_mp_res->fetch_assoc()) $_more_projects[] = $_mp_r;
endif;
if (!empty($_more_projects)):
?>
<section class="section section-alt">
    <div class="container">
        <div class="mb-4">
            <span class="section-label"><?= $_en?'More Projects':'ሌሎች ፕሮጀክቶች' ?></span>
            <h3 class="section-title" style="font-size:1.6rem;"><?= $_en?'Other Projects':'ሌሎች ፕሮጀክቶች' ?></h3>
            <div class="divider-line" style="margin:8px 0 0;"></div>
        </div>
        <div class="projects-grid">
            <?php foreach ($_more_projects as $_mp):
                $_mp_img   = media_url($_mp['cover_image'] ?? '');
                $_mp_title = $LANG==='am' ? ($_mp['title_am']??$_mp['title_en']) : $_mp['title_en'];
                $_mp_loc   = $LANG==='am' ? ($_mp['location_am']??$_mp['location_en']) : ($_mp['location_en']??'');
            ?>
            <a href="<?= SITE_URL ?>/projects.php?id=<?= $_mp['id'] ?>" class="proj-hover-card mk-card" style="text-decoration:none;cursor:pointer;">
                <?php if ($_mp_img): ?>
                <img class="proj-bg" src="<?= htmlspecialchars($_mp_img) ?>" alt="<?= htmlspecialchars($_mp_title) ?>">
                <?php else: ?>
                <div class="proj-bg" style="height:260px;background:linear-gradient(135deg,var(--navy),var(--navy-light));display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-project-diagram" style="font-size:3rem;color:rgba(245,166,35,.25);"></i>
                </div>
                <?php endif; ?>
                <div class="proj-strip">
                    <span class="card-badge"><?= ucfirst($_mp['category']) ?></span>
                    <span class="card-status status-<?= $_mp['status'] ?>"><?= ucfirst($_mp['status']) ?></span>
                    <h3 class="proj-strip-title"><?= htmlspecialchars($_mp_title) ?></h3>
                    <?php if ($_mp_loc): ?><div class="card-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($_mp_loc) ?></div><?php endif; ?>
                </div>
                <div class="proj-overlay">
                    <h3 class="proj-overlay-title"><?= htmlspecialchars($_mp_title) ?></h3>
                    <span class="proj-overlay-link"><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?> <i class="fas fa-arrow-right ms-1"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= SITE_URL ?>/projects.php" class="btn-mk btn-mk-outline-dark">
                <i class="fas fa-folder-open"></i><?= $_en?'View All Projects':'ሁሉንም ፕሮጀክቶች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
if ($single['gps_lat'] && $single['gps_lng']):
    $p_lat   = (float)$single['gps_lat'];
    $p_lng   = (float)$single['gps_lng'];
    $p_title_js = json_encode($single['title_en'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT);
    $extra_scripts = '<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">'
        . '<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>'
        . '<script>'
        . 'var map=L.map("projectMap").setView([' . $p_lat . ',' . $p_lng . '],13);'
        . 'L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",{attribution:"© OpenStreetMap"}).addTo(map);'
        . 'L.marker([' . $p_lat . ',' . $p_lng . ']).addTo(map).bindPopup(' . $p_title_js . ').openPopup();'
        . '</script>';
endif;

else: // ── PROJECT LIST ──
?>

<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en?'Our Work':'ሥራዎቻችን' ?></span>
        <h1><?= $_en?'Project Portfolio':'የፕሮጀክት ፖርትፎሊዮ' ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item active"><?= $_en?'Projects':'ፕሮጀክቶች' ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filters -->
        <div class="row g-3 mb-5" data-aos="fade-up">
            <div class="col-md-6">
                <div class="filter-tabs">
                    <a href="projects.php?status=all&amp;cat=<?= urlencode($filter_cat) ?>" class="btn <?= $filter_status==='all'?'active':'' ?>" style="padding:9px 22px;border:2px solid;font-weight:700;font-size:.875rem;border-radius:var(--radius-sm);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;<?= $filter_status==='all'?'background:var(--gold);color:var(--navy-deep);border-color:var(--gold)':'border-color:var(--border-warm);color:var(--text-muted);background:var(--bg-card)' ?>"><?= $_en?'All':'ሁሉም' ?></a>
                    <a href="projects.php?status=ongoing&amp;cat=<?= urlencode($filter_cat) ?>" class="btn" style="padding:9px 22px;border:2px solid;font-weight:700;font-size:.875rem;border-radius:var(--radius-sm);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;<?= $filter_status==='ongoing'?'background:var(--gold);color:var(--navy-deep);border-color:var(--gold)':'border-color:var(--border-warm);color:var(--text-muted);background:var(--bg-card)' ?>"><?= $_en?'Ongoing':'እንቅስቃሴ ላይ' ?></a>
                    <a href="projects.php?status=completed&amp;cat=<?= urlencode($filter_cat) ?>" class="btn" style="padding:9px 22px;border:2px solid;font-weight:700;font-size:.875rem;border-radius:var(--radius-sm);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;<?= $filter_status==='completed'?'background:var(--gold);color:var(--navy-deep);border-color:var(--gold)':'border-color:var(--border-warm);color:var(--text-muted);background:var(--bg-card)' ?>"><?= $_en?'Completed':'የተጠናቀቀ' ?></a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="filter-tabs justify-content-md-end">
                    <?php foreach(['all'=>($_en?'All Categories':'ሁሉም'),'road'=>$_en?'Road':'መንገድ','building'=>$_en?'Building':'ህንፃ','earthworks'=>$_en?'Earthworks':'የምድር ሥራ','drainage'=>$_en?'Drainage':'ፍሳሽ'] as $v=>$l): ?>
                    <a href="projects.php?cat=<?= urlencode($v) ?>&amp;status=<?= urlencode($filter_status) ?>" class="btn" style="padding:7px 16px;border:2px solid;font-weight:700;font-size:.8rem;border-radius:var(--radius-sm);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;<?= $filter_cat===$v?'background:var(--gold);color:var(--navy-deep);border-color:var(--gold)':'border-color:var(--border-warm);color:var(--text-muted);background:var(--bg-card)' ?>"><?= $l ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <p class="text-muted mb-4" style="font-size:.9rem;"><?= $_en ? "Showing $total project(s)" : "ጠቅላላ $total ፕሮጀክቶች" ?></p>

        <!-- Grid — link directly to detail page, no modal -->
        <div class="projects-grid">
            <?php foreach ($projects as $i => $p):
                $img      = media_url($p['cover_image'] ?? '');
                $p_title  = $LANG==='am' ? ($p['title_am']??$p['title_en']) : $p['title_en'];
                $p_desc   = $LANG==='am' ? ($p['description_am']??$p['description_en']) : ($p['description_en']??'');
                $p_loc    = $LANG==='am' ? ($p['location_am']??$p['location_en']) : ($p['location_en']??'');
            ?>
            <a href="<?= SITE_URL ?>/projects.php?id=<?= $p['id'] ?>" class="proj-hover-card mk-card" data-aos="zoom-in"
               style="animation-delay:<?= ($i%3)*0.1 ?>s;cursor:pointer;text-decoration:none;">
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
                    <?php if ($p['is_featured']): ?>
                    <span style="position:absolute;top:46px;right:10px;color:#f39c12;font-size:.8rem;"><i class="fas fa-star"></i></span>
                    <?php endif; ?>
                    <h3 class="proj-strip-title"><?= htmlspecialchars($p_title) ?></h3>
                    <?php if ($p_loc): ?>
                    <div class="card-location"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($p_loc) ?></div>
                    <?php endif; ?>
                </div>
                <div class="proj-overlay">
                    <h3 class="proj-overlay-title"><?= htmlspecialchars($p_title) ?></h3>
                    <?php if ($p_desc): ?>
                    <p class="proj-overlay-desc"><?= htmlspecialchars($p_desc) ?></p>
                    <?php endif; ?>
                    <span class="proj-overlay-link"><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?> <i class="fas fa-arrow-right ms-1"></i></span>
                </div>
            </a>
            <?php endforeach; ?>
            <?php if (empty($projects)): ?>
            <div style="grid-column:1/-1;text-align:center;padding:80px 20px;">
                <i class="fas fa-folder-open fa-4x text-muted mb-4 d-block opacity-25"></i>
                <p class="text-muted"><?= $_en?'No projects found in this category.':'በዚህ ምድብ ምንም ፕሮጀክቶች አልተገኙም።' ?></p>
                <a href="projects.php" style="color:var(--gold);font-weight:700;"><?= $_en?'View all projects':'ሁሉንም ፕሮጀክቶች ይመልከቱ' ?></a>
            </div>
            <?php endif; ?>
        </div>

        <div class="mt-5"><?= render_pagination($pag) ?></div>
    </div>
</section>

<!-- ══ No modals on list page — cards link directly to detail page ══ -->

<!-- ── Services Section at end of Projects list ── -->
<?php
$_end_services = [];
$_es_res = $conn->query("SELECT * FROM services WHERE is_active=1 ORDER BY sort_order,id");
while ($_es_r = $_es_res->fetch_assoc()) $_end_services[] = $_es_r;
if (!empty($_end_services)):
?>
<section class="section section-dark overlay-pattern">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'What We Do':'ምን እናደርጋለን' ?></span>
            <h2 class="section-title"><?= $_en?'Our Services':'አገልግሎቶቻችን' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3" style="color:rgba(255,255,255,.6);">
                <?= $_en?'Explore the full range of construction services we offer.'
                         :'የምናቀርባቸውን ሁሉንም የግንባታ አገልግሎቶች ያስሱ።' ?>
            </p>
        </div>
        <div class="row g-4">
            <?php foreach ($_end_services as $i => $_es):
                $_es_title = $LANG==='am' ? ($_es['title_am']??$_es['title_en']) : $_es['title_en'];
                $_es_desc  = $LANG==='am' ? ($_es['description_am']??$_es['description_en']) : $_es['description_en'];
                $_es_src   = '';
                if (!empty($_es['image_path'])) $_es_src = (strpos($_es['image_path'],'http')===0) ? $_es['image_path'] : SITE_URL.'/'.$_es['image_path'];
            ?>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" style="animation-delay:<?= $i*0.08 ?>s">
                <a href="<?= SITE_URL ?>/services.php?id=<?= $_es['id'] ?>"
                   class="svc-hover-card" style="min-height:240px;cursor:pointer;text-decoration:none;display:flex;flex-direction:column;">
                    <?php if ($_es_src): ?>
                    <img src="<?= htmlspecialchars($_es_src) ?>" alt="<?= htmlspecialchars($_es_title) ?>" class="svc-bg">
                    <?php else: ?>
                    <div class="svc-bg svc-no-img"><i class="<?= htmlspecialchars($_es['icon']) ?>"></i></div>
                    <?php endif; ?>
                    <div class="svc-strip">
                        <div class="svc-icon-sm"><i class="<?= htmlspecialchars($_es['icon']) ?>"></i></div>
                        <span class="svc-name"><?= htmlspecialchars($_es_title) ?></span>
                    </div>
                    <div class="svc-overlay">
                        <div class="svc-icon-lg"><i class="<?= htmlspecialchars($_es['icon']) ?>"></i></div>
                        <h3 class="svc-overlay-title"><?= htmlspecialchars($_es_title) ?></h3>
                        <p class="svc-overlay-desc"><?= htmlspecialchars(truncate($_es_desc,120)) ?></p>
                        <span class="svc-overlay-link"><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?> <i class="fas fa-arrow-right ms-1"></i></span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= SITE_URL ?>/services.php" class="btn-mk btn-mk-primary">
                <i class="fas fa-th-large"></i><?= $_en?'View All Services':'ሁሉንም አገልግሎቶች ይመልከቱ' ?>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
