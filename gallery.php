<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';
$page_title = $_en ? 'Gallery' : 'ጋለሪ';

$extra_head = '<style>
.gallery-item:hover img { transform: scale(1.06); }
.gallery-item:hover .gallery-hover-overlay { background: rgba(0,0,0,.42) !important; }
.gallery-item:hover .gallery-zoom-icon { opacity: 1 !important; }
.gallery-item img { transition: transform .4s ease; }
</style>';

// Images only — video removed
$filter_cat = $_GET['cat'] ?? 'all';
$where = ["file_type='image'"];
if ($filter_cat !== 'all') $where[] = "category='" . $conn->real_escape_string($filter_cat) . "'";
$where_sql = 'WHERE ' . implode(' AND ', $where);

// Pagination
$total  = (int)$conn->query("SELECT COUNT(*) FROM media $where_sql")->fetch_row()[0];
$page   = max(1, (int)($_GET['p'] ?? 1));
$pp     = 18;
$offset = ($page - 1) * $pp;
$qs     = ($filter_cat !== 'all' ? "&cat=".urlencode($filter_cat) : '');
$pag    = paginate($total, $pp, $page, "gallery.php?p=%d$qs");

$items = [];
$res = $conn->query("SELECT * FROM media $where_sql ORDER BY uploaded_at DESC LIMIT $pp OFFSET $offset");
while ($r = $res->fetch_assoc()) $items[] = $r;

// Distinct categories
$cats = [];
$rc = $conn->query("SELECT DISTINCT category FROM media WHERE category != '' AND file_type='image' ORDER BY category");
while ($r = $rc->fetch_row()) $cats[] = $r[0];

require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en ? 'Our Work in Pictures' : 'በምስሎቻችን ሥራዎቻችን' ?></span>
        <h1><?= $_en ? 'Photo Gallery' : 'የፎቶ ጋለሪ' ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en ? 'Home' : 'መነሻ' ?></a></li>
                <li class="breadcrumb-item active"><?= $_en ? 'Gallery' : 'ጋለሪ' ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">

        <!-- Filter Tabs — categories only, no type filter needed -->
        <?php if (!empty($cats)): ?>
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-5" data-aos="fade-up">
            <a href="gallery.php?cat=all"
               class="btn" style="padding:9px 22px;border:2px solid;font-weight:700;font-size:.875rem;border-radius:var(--radius-sm);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;
               <?= $filter_cat==='all' ? 'background:var(--gold);color:var(--navy-deep);border-color:var(--gold)' : 'border-color:var(--border-warm);color:var(--text-muted);background:var(--bg-card)' ?>">
               <i class="fas fa-th me-1"></i><?= $_en ? 'All' : 'ሁሉም' ?>
            </a>
            <?php foreach ($cats as $cat): ?>
            <a href="gallery.php?cat=<?= urlencode($cat) ?>"
               class="btn" style="padding:9px 22px;border:2px solid;font-weight:700;font-size:.875rem;border-radius:var(--radius-sm);font-family:'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.5px;
               <?= $filter_cat===$cat ? 'background:var(--navy);color:#fff;border-color:var(--navy)' : 'border-color:var(--border-warm);color:var(--text-muted);background:var(--bg-card)' ?>">
               <?= htmlspecialchars(ucfirst($cat)) ?>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Count -->
        <p class="text-muted text-center mb-4" style="font-size:.9rem;">
            <?= $_en ? "Showing $total photo(s)" : "ጠቅላላ $total ፎቶዎች" ?>
        </p>

        <!-- Gallery Grid -->
        <?php if (!empty($items)): ?>
        <div style="columns:3 240px;column-gap:12px;" id="galleryGrid">
            <?php foreach ($items as $m):
                $src   = media_url($m['file_path'] ?? '');
                $title = $m['title_en'] ?? $m['file_name'] ?? '';
            ?>
            <div style="break-inside:avoid;margin-bottom:12px;" data-aos="zoom-in">
                <div class="gallery-item" style="border-radius:var(--radius);overflow:hidden;position:relative;cursor:pointer;background:var(--bg-alt);"
                     data-lightbox="<?= e($src) ?>"
                     data-caption-title="<?= e($title) ?>"
                     data-caption-desc=""
                     title="<?= e($title) ?>">
                    <img src="<?= htmlspecialchars($src) ?>"
                         alt="<?= htmlspecialchars($title) ?>"
                         loading="lazy"
                         style="width:100%;display:block;transition:transform .4s ease;">
                    <div class="gallery-hover-overlay"
                         style="position:absolute;inset:0;background:rgba(0,0,0,0);
                                transition:background .3s;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-search-plus gallery-zoom-icon"
                           style="color:#fff;font-size:1.8rem;opacity:0;transition:opacity .3s;pointer-events:none;"></i>
                    </div>
                    <?php if ($title): ?>
                    <div style="position:absolute;bottom:0;left:0;right:0;padding:8px 12px;
                                background:linear-gradient(transparent,rgba(0,0,0,.6));
                                color:#fff;font-size:.78rem;font-weight:500;">
                        <?= htmlspecialchars($title) ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($m['category']) && $m['category'] !== 'general'): ?>
                    <span style="position:absolute;top:8px;left:8px;background:var(--gold);color:var(--navy-deep);
                                 font-size:.65rem;font-weight:800;padding:3px 8px;border-radius:var(--radius-sm);
                                 text-transform:uppercase;letter-spacing:.5px;font-family:'Barlow Condensed',sans-serif;">
                        <?= htmlspecialchars($m['category']) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-5"><?= render_pagination($pag) ?></div>

        <?php else: ?>
        <div class="text-center py-5" data-aos="fade-up">
            <i class="fas fa-images fa-4x text-muted mb-4 d-block opacity-25"></i>
            <h4 class="text-muted mb-2"><?= $_en ? 'No photos found' : 'ምንም ፎቶዎች አልተገኙም' ?></h4>
            <p class="text-muted">
                <?= $_en ? 'Gallery photos will appear here once the admin uploads images.'
                         : 'አስተዳዳሪው ፎቶዎች ከጫኑ በኋላ ይታያሉ።' ?>
            </p>
            <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-primary mt-3">
                <i class="fas fa-envelope"></i><?= $_en ? 'Contact Us' : 'ያናጋኑን' ?>
            </a>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
