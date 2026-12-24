<?php
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';
$page_title = $_en ? 'Tenders & Careers' : 'ጨረታዎች እና ስራ';

$tenders = [];
$res = $conn->query("SELECT * FROM tenders WHERE is_active=1 ORDER BY created_at DESC");
while ($r = $res->fetch_assoc()) $tenders[] = $r;

$jobs = [];
$res = $conn->query("SELECT * FROM jobs WHERE is_active=1 ORDER BY created_at DESC");
while ($r = $res->fetch_assoc()) $jobs[] = $r;

// Separate ongoing/expired tenders
$active_tenders  = array_filter($tenders, fn($t) => !$t['deadline'] || strtotime($t['deadline']) >= time());
$expired_tenders = array_filter($tenders, fn($t) => $t['deadline'] && strtotime($t['deadline']) < time());

require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container position-relative">
        <span class="section-label"><?= $_en?'Opportunities':'ዕድሎች' ?></span>
        <h1><?= $_en?'Tenders & Career Opportunities':'ጨረታዎች እና የሥራ ዕድሎች' ?></h1>
        <nav aria-label="breadcrumb" class="mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/"><?= $_en?'Home':'መነሻ' ?></a></li>
                <li class="breadcrumb-item active"><?= $_en?'Tenders & Careers':'ጨረታዎች እና ስራ' ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- ── TENDERS ── -->
<section class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'Procurement':'ግዢ' ?></span>
            <h2 class="section-title"><?= $_en?'Active Tenders & Bids':'ንቁ ጨረታዎች እና ዋጋ ጥሪዎች' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en?'We invite qualified suppliers, subcontractors, and service providers to participate in our open procurement processes.'
                         :'ብቁ አቅራቢዎችን፣ ንዑስ ተቋራጮችን እና አገልግሎት ሰጪዎችን ወደ ግልፅ ግዢ ሂደቶቻችን እንጋብዛለን።' ?>
            </p>
        </div>

        <?php if (!empty($active_tenders)): ?>
        <div class="row g-4">
            <?php foreach ($active_tenders as $i => $t):
                $t_modal = 'tenderModal'.$t['id'];
            ?>
            <div class="col-12" data-aos="fade-up" style="animation-delay:<?= $i*0.08 ?>s">
                <div class="tender-card">
                    <?php if (!empty($t['image_path'])): ?>
                    <img src="<?= SITE_URL.'/'.htmlspecialchars($t['image_path']) ?>"
                         style="width:80px;height:64px;object-fit:cover;border-radius:var(--radius-sm);flex-shrink:0;cursor:pointer;"
                         onclick="openDetailModal('<?= $t_modal ?>')"
                         alt="<?= htmlspecialchars($t['title_en']) ?>">
                    <?php else: ?>
                    <div class="tender-icon"><i class="fas fa-file-contract"></i></div>
                    <?php endif; ?>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <h4 style="font-size:1rem;margin:0;">
                                <?= htmlspecialchars($LANG==='am' ? ($t['title_am']??$t['title_en']) : $t['title_en']) ?>
                            </h4>
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <span class="badge bg-secondary"><?= ucfirst($t['category']) ?></span>
                                <?php if ($t['deadline']): ?>
                                <span class="deadline-badge">
                                    <i class="fas fa-clock"></i>
                                    <?= $_en?'Deadline:':'የምዝገባ ቀን:' ?> <?= date('M j, Y',strtotime($t['deadline'])) ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($t['description_en']): ?>
                        <p style="color:var(--text-muted);font-size:.875rem;margin-bottom:12px;line-height:1.6;">
                            <?= htmlspecialchars(truncate($LANG==='am' ? ($t['description_am']??$t['description_en']) : $t['description_en'], 200)) ?>
                        </p>
                        <?php endif; ?>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <!-- VIEW button — opens popup -->
                            <button onclick="openDetailModal('<?= $t_modal ?>')"
                                    class="btn-mk btn-mk-primary" style="padding:8px 18px;font-size:.82rem;">
                                <i class="fas fa-eye"></i><?= $_en?'View':'ይመልከቱ' ?>
                            </button>
                            <?php if ($t['file_path']): ?>
                            <a href="<?= SITE_URL.'/'.$t['file_path'] ?>" target="_blank"
                               class="btn-mk btn-mk-outline-dark" style="padding:8px 18px;font-size:.82rem;">
                                <i class="fas fa-download"></i><?= $_en?'Document':'ሰነድ' ?>
                            </a>
                            <?php endif; ?>
                            <a href="<?= SITE_URL ?>/contact.php?re=tender&title=<?= urlencode($t['title_en']) ?>"
                               class="btn-mk btn-mk-outline-dark" style="padding:8px 18px;font-size:.82rem;">
                                <i class="fas fa-envelope"></i><?= $_en?'Inquire':'ጥያቄ' ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5" data-aos="fade-up">
            <i class="fas fa-file-contract fa-4x text-muted mb-4 d-block opacity-25"></i>
            <h4 class="text-muted"><?= $_en?'No active tenders at this time.':'ለጊዜው ንቁ ጨረታዎች የሉም።' ?></h4>
            <p class="text-muted"><?= $_en?'Please check back regularly or subscribe to our updates.'
                                          :'እባክዎ በተደጋጋሚ ይፈትሹ ወይም ዝማኔዎቻችንን ይከተሉ።' ?></p>
        </div>
        <?php endif; ?>

        <!-- Expired/Closed tenders -->
        <?php if (!empty($expired_tenders)): ?>
        <div class="mt-5">
            <h4 style="font-size:1rem;color:var(--text-muted);margin-bottom:20px;border-bottom:1px solid var(--border-light);padding-bottom:10px;">
                <i class="fas fa-archive me-2"></i><?= $_en?'Closed Tenders':'የተዘጉ ጨረታዎች' ?>
            </h4>
            <?php foreach ($expired_tenders as $t):
                $t_modal = 'tenderModal'.$t['id'];
            ?>
            <div class="tender-card mb-3" style="opacity:.65;">
                <div class="tender-icon" style="background:rgba(108,117,125,.1);color:#6c757d;"><i class="fas fa-file-contract"></i></div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                        <div>
                            <h5 style="font-size:.9rem;margin:0;"><?= htmlspecialchars($LANG==='am' ? ($t['title_am']??$t['title_en']) : $t['title_en']) ?></h5>
                            <small class="text-muted"><?= ucfirst($t['category']) ?></small>
                        </div>
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            <span class="deadline-badge expired">
                                <i class="fas fa-times-circle"></i><?= $_en?'Closed':'ተዘጋ' ?> — <?= date('M j, Y',strtotime($t['deadline'])) ?>
                            </span>
                            <button onclick="openDetailModal('<?= $t_modal ?>')"
                                    class="btn-mk btn-mk-outline-dark" style="padding:5px 14px;font-size:.78rem;">
                                <i class="fas fa-eye"></i><?= $_en?'View':'ይመልከቱ' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ── JOBS ── -->
<section class="section section-alt">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en?'Join Our Team':'ቡድናችንን ይቀላቀሉ' ?></span>
            <h2 class="section-title"><?= $_en?'Current Job Openings':'አሁን ያሉ የሥራ ክፍቶች' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en?'We are always looking for talented engineers, operators, and construction professionals.'
                         :'ሁልጊዜ ብቁ መሐንዲሶችን፣ ኦፕሬተሮችን እና የግንባታ ባለሙያዎችን እንፈልጋለን።' ?>
            </p>
        </div>

        <?php if (!empty($jobs)): ?>
        <div class="row g-4">
            <?php foreach ($jobs as $i => $j):
                $j_modal = 'jobModal'.$j['id'];
            ?>
            <div class="col-lg-6" data-aos="fade-up" style="animation-delay:<?= $i*0.08 ?>s">
                <div style="background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-light);padding:28px;height:100%;transition:var(--transition);"
                     onmouseover="this.style.borderColor='var(--gold)';this.style.boxShadow='var(--shadow)'"
                     onmouseout="this.style.borderColor='var(--border-light)';this.style.boxShadow='none'">
                    <?php if (!empty($j['image_path'])): ?>
                    <img src="<?= SITE_URL.'/'.htmlspecialchars($j['image_path']) ?>"
                         style="width:100%;height:140px;object-fit:cover;border-radius:var(--radius-sm);margin-bottom:16px;cursor:pointer;"
                         onclick="openDetailModal('<?= $j_modal ?>')"
                         alt="<?= htmlspecialchars($j['title_en']) ?>">
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                        <div>
                            <h4 style="font-size:1.05rem;margin:0 0 4px;">
                                <?= htmlspecialchars($LANG==='am' ? ($j['title_am']??$j['title_en']) : $j['title_en']) ?>
                            </h4>
                            <div class="d-flex gap-2 flex-wrap mt-1">
                                <span class="badge badge-gold"><?= ucfirst(str_replace('-',' ',$j['job_type'])) ?></span>
                                <span class="badge badge-stone">
                                    <i class="fas fa-map-marker-alt me-1" style="color:var(--gold-dark);"></i>
                                    <?= e($LANG==='am' ? ($j['location_am']??$j['location_en']) : $j['location_en']) ?>
                                </span>
                            </div>
                        </div>
                        <?php if ($j['deadline']): ?>
                        <div class="deadline-badge <?= strtotime($j['deadline'])<time()?'expired':'' ?>">
                            <i class="fas fa-calendar"></i>
                            <?= date('M j, Y',strtotime($j['deadline'])) ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($j['description_en']): ?>
                    <p style="color:var(--text-muted);font-size:.875rem;line-height:1.6;margin-bottom:14px;">
                        <?= htmlspecialchars(truncate($LANG==='am' ? ($j['description_am']??$j['description_en']) : $j['description_en'], 120)) ?>
                    </p>
                    <?php endif; ?>

                    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;padding-top:12px;border-top:1px solid var(--border-light);">
                        <!-- VIEW button -->
                        <button onclick="openDetailModal('<?= $j_modal ?>')"
                                class="btn-mk btn-mk-primary" style="padding:8px 18px;font-size:.82rem;">
                            <i class="fas fa-eye"></i><?= $_en?'View Details':'ዝርዝር ይመልከቱ' ?>
                        </button>
                        <a href="<?= SITE_URL ?>/contact.php?re=job&title=<?= urlencode($j['title_en']) ?>"
                           class="btn-mk btn-mk-outline-dark" style="padding:8px 18px;font-size:.82rem;">
                            <i class="fas fa-paper-plane"></i><?= $_en?'Apply':'ያቅርቡ' ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5" data-aos="fade-up">
            <i class="fas fa-briefcase fa-4x text-muted mb-4 d-block opacity-25"></i>
            <h4 class="text-muted"><?= $_en?'No open positions at this time.':'ለጊዜው ክፍት ቦታዎች የሉም።' ?></h4>
            <p class="text-muted"><?= $_en?'Send your CV to our email to be considered for future openings.'
                                          :'ለወደፊት ክፍቶች ለማሰብ CV ያቅርቡ።' ?></p>
            <a href="mailto:<?= htmlspecialchars(ls($_s,'email')) ?>" class="btn-mk btn-mk-primary mt-3">
                <i class="fas fa-envelope"></i><?= $_en?'Send Your CV':'CV ይላኩ' ?>
            </a>
        </div>
        <?php endif; ?>

        <!-- Why work with us -->
        <div class="mt-6 pt-5 border-top" style="margin-top:60px;">
            <div class="text-center mb-4">
                <h3><?= $_en?'Why Work With Menkorer?':'ለምን ከመንቆረር ጋር ይሠሩ?' ?></h3>
            </div>
            <div class="row g-4">
                <?php
                $perks = $_en
                    ? [['fas fa-money-bill-wave','Competitive Pay','Salaries that match your skills and experience'],
                       ['fas fa-graduation-cap','Training & Growth','Continuous professional development programs'],
                       ['fas fa-users','Great Team','Work alongside Ethiopia\'s top construction engineers'],
                       ['fas fa-map-marker-alt','Local Impact','Build infrastructure that transforms your community']]
                    : [['fas fa-money-bill-wave','ተወዳዳሪ ደሞዝ','ለክህሎትዎ ተስማሚ ደሞዝ'],
                       ['fas fa-graduation-cap','ስልጠና እና ዕድገት','ቀጣይ የሙያ ልማት ፕሮግራሞች'],
                       ['fas fa-users','ጥሩ ቡድን','የኢትዮጵያ ቀዳሚ መሐንዲሶች ጋር ይሥሩ'],
                       ['fas fa-map-marker-alt','የአካባቢ ውጤት','ማህበረሰብዎን የሚለውጥ መሠረተ ልማት ይስሩ']];
                foreach ($perks as $pk): ?>
                <div class="col-md-3 col-6 text-center" data-aos="zoom-in">
                    <div style="width:56px;height:56px;background:rgba(245,166,35,.1);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;color:var(--gold-dark);font-size:1.3rem;">
                        <i class="<?= $pk[0] ?>"></i>
                    </div>
                    <h5 style="font-size:.9rem;"><?= $pk[1] ?></h5>
                    <p style="font-size:.82rem;color:var(--text-muted);"><?= $pk[2] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ══ TENDER MODALS — outside sections so position:fixed works ══ -->
<?php foreach ($tenders as $t):
    $t_modal = 'tenderModal'.$t['id'];
    $t_title = $LANG==='am' ? ($t['title_am']??$t['title_en']) : $t['title_en'];
    $t_desc  = $LANG==='am' ? ($t['description_am']??$t['description_en']) : ($t['description_en']??'');
    $t_cont  = $LANG==='am' ? ($t['contact_am']??$t['contact_en']) : ($t['contact_en']??'');
    $t_img   = !empty($t['image_path']) ? SITE_URL.'/'.$t['image_path'] : '';
?>
<div id="<?= $t_modal ?>" class="detail-modal" onclick="if(event.target===this)closeDetailModal('<?= $t_modal ?>')">
    <div class="detail-modal-box">
        <button class="detail-modal-close" onclick="closeDetailModal('<?= $t_modal ?>')">&times;</button>
        <?php if ($t_img): ?>
        <div class="detail-modal-img-wrap"><img src="<?= htmlspecialchars($t_img) ?>" alt="<?= htmlspecialchars($t_title) ?>" class="detail-modal-img"></div>
        <?php else: ?>
        <div class="detail-modal-no-img"><i class="fas fa-file-contract"></i></div>
        <?php endif; ?>
        <div class="detail-modal-body">
            <div class="detail-modal-icon"><i class="fas fa-file-contract"></i></div>
            <h2 class="detail-modal-title"><?= htmlspecialchars($t_title) ?></h2>
            <div class="detail-modal-meta">
                <span><?= ucfirst($t['category']) ?></span>
                <?php if ($t['deadline']): ?>
                <span style="<?= strtotime($t['deadline'])<time()?'color:var(--danger)':'' ?>">
                    <i class="fas fa-clock me-1"></i><?= date('M j, Y',strtotime($t['deadline'])) ?>
                </span>
                <?php endif; ?>
            </div>
            <?php if ($t_desc): ?>
            <p class="detail-modal-desc"><?= nl2br(htmlspecialchars($t_desc)) ?></p>
            <?php endif; ?>
            <?php if ($t_cont): ?>
            <div style="background:var(--bg-alt);border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:16px;font-size:.875rem;">
                <i class="fas fa-phone me-2" style="color:var(--gold);"></i>
                <strong><?= $_en?'Contact:':'ያናጋሩ:' ?></strong>
                <?= htmlspecialchars($t_cont) ?>
            </div>
            <?php endif; ?>
            <div class="detail-modal-actions">
                <?php if ($t['file_path']): ?>
                <a href="<?= SITE_URL.'/'.$t['file_path'] ?>" target="_blank" class="detail-modal-btn">
                    <i class="fas fa-download"></i><?= $_en?'Download Document':'ሰነድ አውርድ' ?>
                </a>
                <?php endif; ?>
                <a href="<?= SITE_URL ?>/contact.php?re=tender&title=<?= urlencode($t['title_en']) ?>"
                   class="detail-modal-btn detail-modal-btn-outline">
                    <i class="fas fa-envelope"></i><?= $_en?'Inquire':'ጥያቄ' ?>
                </a>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- ══ JOB MODALS ══ -->
<?php foreach ($jobs as $j):
    $j_modal = 'jobModal'.$j['id'];
    $j_title = $LANG==='am' ? ($j['title_am']??$j['title_en']) : $j['title_en'];
    $j_desc  = $LANG==='am' ? ($j['description_am']??$j['description_en']) : ($j['description_en']??'');
    $j_req   = $LANG==='am' ? ($j['requirements_am']??$j['requirements_en']) : ($j['requirements_en']??'');
    $j_cont  = $LANG==='am' ? ($j['contact_am']??$j['contact_en']) : ($j['contact_en']??'');
    $j_img   = !empty($j['image_path']) ? SITE_URL.'/'.$j['image_path'] : '';
?>
<div id="<?= $j_modal ?>" class="detail-modal" onclick="if(event.target===this)closeDetailModal('<?= $j_modal ?>')">
    <div class="detail-modal-box">
        <button class="detail-modal-close" onclick="closeDetailModal('<?= $j_modal ?>')">&times;</button>
        <?php if ($j_img): ?>
        <div class="detail-modal-img-wrap"><img src="<?= htmlspecialchars($j_img) ?>" alt="<?= htmlspecialchars($j_title) ?>" class="detail-modal-img"></div>
        <?php else: ?>
        <div class="detail-modal-no-img"><i class="fas fa-briefcase"></i></div>
        <?php endif; ?>
        <div class="detail-modal-body">
            <div class="detail-modal-icon"><i class="fas fa-briefcase"></i></div>
            <h2 class="detail-modal-title"><?= htmlspecialchars($j_title) ?></h2>
            <div class="detail-modal-meta">
                <span><?= ucfirst(str_replace('-',' ',$j['job_type'])) ?></span>
                <span><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($LANG==='am' ? ($j['location_am']??$j['location_en']) : $j['location_en']) ?></span>
                <?php if ($j['deadline']): ?>
                <span style="<?= strtotime($j['deadline'])<time()?'color:var(--danger)':'' ?>">
                    <i class="fas fa-calendar me-1"></i><?= date('M j, Y',strtotime($j['deadline'])) ?>
                </span>
                <?php endif; ?>
            </div>
            <?php if ($j_desc): ?>
            <p class="detail-modal-desc"><?= nl2br(htmlspecialchars($j_desc)) ?></p>
            <?php endif; ?>
            <?php if ($j_req): ?>
            <div style="background:var(--bg-alt);border-radius:var(--radius-sm);padding:14px;margin-bottom:16px;">
                <div style="font-size:.78rem;font-weight:800;text-transform:uppercase;color:var(--text-muted);margin-bottom:8px;font-family:'Barlow Condensed',sans-serif;letter-spacing:.8px;">
                    <?= $_en?'Requirements':'መስፈርቶች' ?>
                </div>
                <div style="font-size:.85rem;color:var(--text);white-space:pre-line;line-height:1.7;">
                    <?= htmlspecialchars($j_req) ?>
                </div>
            </div>
            <?php endif; ?>
            <?php if ($j_cont): ?>
            <div style="background:var(--bg-alt);border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:16px;font-size:.875rem;">
                <i class="fas fa-info-circle me-2" style="color:var(--gold);"></i>
                <strong><?= $_en?'How to Apply:':'እንዴት ማቅረብ:' ?></strong>
                <?= htmlspecialchars($j_cont) ?>
            </div>
            <?php endif; ?>
            <div class="detail-modal-actions">
                <a href="<?= SITE_URL ?>/contact.php?re=job&title=<?= urlencode($j['title_en']) ?>"
                   class="detail-modal-btn">
                    <i class="fas fa-paper-plane"></i><?= $_en?'Apply Now':'አሁን ያቅርቡ' ?>
                </a>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>
