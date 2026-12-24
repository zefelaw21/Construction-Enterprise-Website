<?php // Public Footer ?>

<footer class="mk-footer">
    <div class="container">
        <div class="row g-5">

            <!-- Brand -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <?php
                    $f_src = media_url($_s['logo_path']['en'] ?? '');
                    if ($f_src) {
                        echo '<img src="' . e($f_src) . '"
                             alt="' . e($site_name) . '"
                             style="height:60px;width:60px;border-radius:50%;object-fit:cover;
                                    margin-bottom:16px;border:2px solid var(--gold);
                                    box-shadow:0 0 0 3px rgba(232,150,17,.22);">';
                    } else {
                        echo '<div style="width:56px;height:56px;background:var(--gold);border-radius:50%;
                                         display:flex;align-items:center;justify-content:center;
                                         font-size:1.5rem;color:var(--navy-deep);font-weight:800;margin-bottom:16px;">M</div>';
                    }
                    ?>
                    <h5 style="color:#fff;font-size:1.1rem;margin-bottom:10px;">
                        <?= e($site_name) ?>
                    </h5>
                    <p style="color:rgba(255,255,255,.72);font-size:.9rem;line-height:1.7;">
                        <?= e(ls($_s, 'tagline_en')) ?>
                    </p>
                    <div class="footer-social">
                        <?php
                        $fb  = ls($_s, 'facebook_url');
                        $li  = ls($_s, 'linkedin_url');
                        $yt  = ls($_s, 'youtube_url');
                        $tg  = ls($_s, 'telegram_url');
                        $tk  = ls($_s, 'tiktok_url');
                        $ig  = ls($_s, 'instagram_url');
                        $tw  = ls($_s, 'twitter_url');
                        $wa  = ls($_s, 'whatsapp_number');
                        $socials = [
                            [$fb, 'fab fa-facebook-f',  'Facebook'],
                            [$tg, 'fab fa-telegram',    'Telegram'],
                            [$ig, 'fab fa-instagram',   'Instagram'],
                            [$tk, 'fab fa-tiktok',      'TikTok'],
                            [$tw, 'fab fa-twitter',     'Twitter'],
                            [$li, 'fab fa-linkedin-in', 'LinkedIn'],
                            [$yt, 'fab fa-youtube',     'YouTube'],
                        ];
                        foreach ($socials as [$url, $icon, $label]) {
                            $safe = safe_url($url, '');
                            if ($safe !== '') {
                                echo '<a href="' . e($safe) . '" target="_blank" rel="noopener" aria-label="' . e($label) . '"><i class="' . e($icon) . '"></i></a>';
                            }
                        }
                        if ($wa && $wa !== '#') {
                            $wa_clean = preg_replace('/[^0-9+]/', '', $wa);
                            echo '<a href="https://wa.me/'.$wa_clean.'" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>';
                        }
                        ?>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <p class="footer-heading"><?= $_en ? 'Quick Links' : 'ፈጣን ማገናኛ' ?></p>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/"><i class="fas fa-chevron-right"></i><?= $_en ? 'Home' : 'መነሻ' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/about.php"><i class="fas fa-chevron-right"></i><?= $_en ? 'About Us' : 'ስለ እኛ' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-chevron-right"></i><?= $_en ? 'Services' : 'አገልግሎቶች' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/projects.php"><i class="fas fa-chevron-right"></i><?= $_en ? 'Projects' : 'ፕሮጀክቶች' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/gallery.php"><i class="fas fa-chevron-right"></i><?= $_en ? 'Gallery' : 'ጋለሪ' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/tenders.php"><i class="fas fa-chevron-right"></i><?= $_en ? 'Tenders' : 'ጨረታዎች' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php"><i class="fas fa-chevron-right"></i><?= $_en ? 'Contact' : 'ያናጋኑን' ?></a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="col-lg-2 col-md-6 col-6">
                <p class="footer-heading"><?= $_en ? 'Our Services' : 'አገልግሎቶቻችን' ?></p>
                <ul class="footer-links">
                    <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-road"></i><?= $_en ? 'Road Construction' : 'የመንገድ ግንባታ' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-building"></i><?= $_en ? 'Building Works' : 'ህንፃ ግንባታ' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-mountain"></i><?= $_en ? 'Earthworks' : 'የምድር ሥራ' ?></a></li>
                    <li><a href="<?= SITE_URL ?>/services.php"><i class="fas fa-truck-monster"></i><?= $_en ? 'Machinery Rental' : 'ማሽነሪ ኪራይ' ?></a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-4 col-md-6">
                <p class="footer-heading"><?= $_en ? 'Contact Us' : 'ያናጋኑን' ?></p>
                <?php
                $addr  = ls($_s, 'address_en');
                $ph1   = ls($_s, 'phone1');
                $ph2   = ls($_s, 'phone2');
                $email = ls($_s, 'email');
                if ($addr): ?>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?= htmlspecialchars($addr) ?></span>
                </div>
                <?php endif; if ($ph1): ?>
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <a href="tel:<?= htmlspecialchars($ph1) ?>" style="color:inherit"><?= htmlspecialchars($ph1) ?></a>
                </div>
                <?php endif; if ($ph2): ?>
                <div class="footer-contact-item">
                    <i class="fas fa-phone"></i>
                    <a href="tel:<?= htmlspecialchars($ph2) ?>" style="color:inherit"><?= htmlspecialchars($ph2) ?></a>
                </div>
                <?php endif; if ($email): ?>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:<?= htmlspecialchars($email) ?>" style="color:inherit"><?= htmlspecialchars($email) ?></a>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">

            <!-- Copyright -->
            <div>
                <?= e(ls($_s, 'footer_text_en')) ?>
                &nbsp;|&nbsp;
                <a href="<?= SITE_URL ?>/admin/" class="footer-admin-link">Admin</a>
            </div>

            <!-- Developer Card -->
            <a href="https://t.me/Z_dev_techs" target="_blank" rel="noopener" class="footer-dev-badge">
                <div class="footer-dev-avatar">Z</div>
                <span>Dev: <strong>@Z_dev_techs</strong></span>
            </a>

        </div>
    </div>
</footer>

<!-- Scroll to Top -->
<button id="scrollTop" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightbox">
    <button class="lightbox-close" id="lightboxClose">&times;</button>
    <img src="" id="lightboxImg" alt="Preview">
    <div class="lightbox-caption" id="lightboxCaption"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php $_js_ver = @filemtime(SITE_ROOT . '/asset/js/main.js') ?: time(); ?>
<script src="<?= SITE_URL ?>/asset/js/main.js?v=<?= $_js_ver ?>"></script>

<?php if (isset($extra_scripts)) echo $extra_scripts; ?>
</body>
</html>
