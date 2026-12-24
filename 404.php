<?php
http_response_code(404);
require_once 'includes/lang.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
$_en = $LANG === 'en';
$page_title = '404 — Page Not Found';
require_once 'includes/header.php';
?>
<section class="page-hero" style="min-height:70vh;display:flex;align-items:center;">
    <div class="container text-center position-relative">
        <div style="font-size:8rem;font-weight:900;color:var(--gold);opacity:.15;line-height:1;margin-bottom:-20px;font-family:'Barlow Condensed',sans-serif;">404</div>
        <h1 style="font-size:2.5rem;color:#fff;margin-bottom:12px;">
            <?= $_en ? 'Page Not Found' : 'ገፁ አልተገኘም' ?>
        </h1>
        <p style="color:rgba(255,255,255,.65);font-size:1.05rem;margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto;">
            <?= $_en
                ? 'Sorry, the page you are looking for does not exist or has been moved.'
                : 'ይቅርታ፣ እየፈለጉት ያለው ገጽ አልተገኘም ወይም ተዛውሯል።' ?>
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= SITE_URL ?>/" class="btn-mk btn-mk-primary">
                <i class="fas fa-home"></i><?= $_en ? 'Back to Home' : 'ወደ መነሻ' ?>
            </a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn-mk btn-mk-outline">
                <i class="fas fa-envelope"></i><?= $_en ? 'Contact Us' : 'ያናጋኑን' ?>
            </a>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>
