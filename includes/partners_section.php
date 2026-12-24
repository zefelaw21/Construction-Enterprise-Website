<?php
/**
 * Shared Partners Section
 * Requires: $conn, $LANG, $_en, SITE_URL already defined.
 */
$_partners_dark = $partners_dark ?? false;
$_partners_link_page = $_partners_link_page ?? '';  // empty = popup mode (home), set = link mode (about)

$_partners = [];
$_pr = $conn->query("SELECT * FROM partners WHERE is_active=1 ORDER BY sort_order,id");
while ($_pr && $_row = $_pr->fetch_assoc()) $_partners[] = $_row;

if (empty($_partners)) return;
?>

<section class="section <?= $_partners_dark ? 'section-dark overlay-pattern' : 'section-alt' ?>">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-label"><?= $_en ? 'Our Partners' : 'አጋሮቻችን' ?></span>
            <h2 class="section-title"><?= $_en ? 'Trusted Partnerships' : 'የሚታመኑ አጋርነቶች' ?></h2>
            <div class="divider-line"></div>
            <p class="section-subtitle mt-3">
                <?= $_en
                    ? 'We work alongside leading government institutions and organizations to deliver quality infrastructure across Ethiopia.'
                    : 'ኢትዮጵያ ውስጥ ጥራት ያለው መሠረተ ልማት ለማቅረብ ከቀዳሚ የመንግሥት ተቋማት እና ድርጅቶች ጋር እንሠራለን።' ?>
            </p>
        </div>

        <div class="partners-grid">
            <?php foreach ($_partners as $_i => $_p):
                $_p_title    = $LANG==='am' ? ($_p['name_am']??$_p['name_en']) : $_p['name_en'];
                $_p_desc     = $LANG==='am' ? ($_p['description_am']??$_p['description_en']) : ($_p['description_en']??'');
                $_p_logo_src  = media_url($_p['logo_path'] ?? '');
                $_p_cover_src = media_url($_p['cover_image'] ?? '');
                $_modal_id   = 'partnerModal'.$_p['id'];
                $_use_link   = !empty($_partners_link_page);
                $_card_href  = $_use_link ? (SITE_URL.'/'.$_partners_link_page.'?partner='.$_p['id']) : '#';
            ?>
            <div class="partner-card" data-aos="fade-up"
                 style="animation-delay:<?= $_i*0.08 ?>s;cursor:pointer;padding:0;overflow:visible;position:relative;"
                 <?php if (!$_use_link): ?>
                 onclick="openDetailModal('<?= $_modal_id ?>')"
                 <?php endif; ?>>
                <?php if ($_use_link): ?>
                <a href="<?= e($_card_href) ?>" class="stretched-card-link" aria-label="<?= e($_p_title) ?>"></a>
                <?php endif; ?>

                <!-- Cover photo — full width top -->
                <div style="width:100%;height:130px;background:var(--navy-deep);position:relative;overflow:hidden;
                            border-radius:var(--radius) var(--radius) 0 0;">
                    <?php if ($_p_cover_src): ?>
                    <img src="<?= htmlspecialchars($_p_cover_src) ?>"
                         style="width:100%;height:100%;object-fit:cover;display:block;transition:transform .4s ease;"
                         class="partner-cover-img"
                         alt="<?= htmlspecialchars($_p_title) ?>">
                    <div style="position:absolute;inset:0;background:rgba(15,27,48,.25);"></div>
                    <?php else: ?>
                    <div style="position:absolute;inset:0;
                                background-image:linear-gradient(rgba(245,166,35,.05) 1px,transparent 1px),
                                                 linear-gradient(90deg,rgba(245,166,35,.05) 1px,transparent 1px);
                                background-size:24px 24px;">
                    </div>
                    <?php endif; ?>

                    <!-- Circular logo — perfectly centered using calc -->
                    <div style="position:absolute;
                                bottom:-26px;
                                left:calc(50% - 26px);
                                width:52px;height:52px;border-radius:50%;
                                background:#fff;border:3px solid var(--gold);
                                box-shadow:0 0 0 3px rgba(245,166,35,.2);
                                display:flex;align-items:center;justify-content:center;
                                overflow:hidden;z-index:2;">
                        <?php if ($_p_logo_src): ?>
                        <img src="<?= htmlspecialchars($_p_logo_src) ?>"
                             style="width:100%;height:100%;object-fit:cover;display:block;"
                             alt="<?= htmlspecialchars($_p_title) ?>">
                        <?php else: ?>
                        <i class="fas fa-handshake" style="color:var(--gold);font-size:1.1rem;"></i>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Text body — padded to clear the logo circle -->
                <div style="padding:36px 20px 22px;text-align:center;display:flex;flex-direction:column;align-items:center;
                            border-radius:0 0 var(--radius) var(--radius);background:var(--bg-card);">
                    <div class="partner-name"><?= htmlspecialchars($_p_title) ?></div>

                    <?php if ($_p_desc): ?>
                    <p class="partner-desc"><?= htmlspecialchars(truncate($_p_desc, 100)) ?></p>
                    <?php endif; ?>

                    <!-- Social links -->
                    <div class="partner-links" style="position:relative;z-index:2;">
                        <?php if ($u = safe_url($_p['website_url'] ?? '', '')): ?>
                        <a href="<?= e($u) ?>" target="_blank" rel="noopener"
                           class="partner-link website" onclick="event.stopPropagation();" title="Website">
                            <i class="fas fa-globe"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($u = safe_url($_p['facebook_url'] ?? '', '')): ?>
                        <a href="<?= e($u) ?>" target="_blank" rel="noopener"
                           class="partner-link" onclick="event.stopPropagation();" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($u = safe_url($_p['telegram_url'] ?? '', '')): ?>
                        <a href="<?= e($u) ?>" target="_blank" rel="noopener"
                           class="partner-link" onclick="event.stopPropagation();" title="Telegram">
                            <i class="fab fa-telegram"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($u = safe_url($_p['linkedin_url'] ?? '', '')): ?>
                        <a href="<?= e($u) ?>" target="_blank" rel="noopener"
                           class="partner-link" onclick="event.stopPropagation();" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══ PARTNER MODALS — outside section ══ -->
<?php foreach ($_partners as $_p):
    $_p_title    = $LANG==='am' ? ($_p['name_am']??$_p['name_en']) : $_p['name_en'];
    $_p_desc     = $LANG==='am' ? ($_p['description_am']??$_p['description_en']) : ($_p['description_en']??'');
    $_p_logo_src  = media_url($_p['logo_path'] ?? '');
    $_p_cover_src = media_url($_p['cover_image'] ?? '');
    $_modal_id   = 'partnerModal'.$_p['id'];
?>
<div id="<?= $_modal_id ?>" class="detail-modal"
     onclick="if(event.target===this)closeDetailModal('<?= $_modal_id ?>')">
    <div class="detail-modal-box">
        <button class="detail-modal-close" onclick="closeDetailModal('<?= $_modal_id ?>')">&times;</button>
        <div style="background:var(--navy-deep);position:relative;overflow:hidden;height:220px;
                    display:flex;flex-direction:column;align-items:center;justify-content:flex-end;padding-bottom:40px;">
            <?php if ($_p_cover_src): ?>
            <img src="<?= htmlspecialchars($_p_cover_src) ?>" alt="<?= htmlspecialchars($_p_title) ?>"
                 data-lightbox="<?= htmlspecialchars($_p_cover_src) ?>"
                 data-caption-title="<?= htmlspecialchars($_p_title) ?>"
                 style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;cursor:zoom-in;opacity:.8;transition:opacity .3s;"
                 onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='.8'">
            <div style="position:absolute;inset:0;background:linear-gradient(transparent 20%,rgba(15,27,48,.80) 100%);pointer-events:none;"></div>
            <?php else: ?>
            <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(245,166,35,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(245,166,35,.04) 1px,transparent 1px);background-size:36px 36px;"></div>
            <?php endif; ?>
            <div style="position:relative;z-index:2;margin-bottom:10px;width:90px;height:90px;border-radius:50%;
                        background:#fff;border:3px solid var(--gold);box-shadow:0 0 0 4px rgba(245,166,35,.2);
                        display:flex;align-items:center;justify-content:center;overflow:hidden;flex-shrink:0;">
                <?php if ($_p_logo_src): ?>
                <img src="<?= htmlspecialchars($_p_logo_src) ?>" alt="<?= htmlspecialchars($_p_title) ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                <?php else: ?>
                <i class="fas fa-handshake" style="font-size:2rem;color:var(--gold);"></i>
                <?php endif; ?>
            </div>
            <h2 style="position:relative;z-index:2;color:#fff;font-family:'Barlow Condensed',sans-serif;font-weight:900;
                       font-size:1.2rem;text-transform:uppercase;text-align:center;margin:0;padding:0 16px;width:100%;word-break:break-word;line-height:1.25;">
                <?= htmlspecialchars($_p_title) ?>
            </h2>
        </div>
        <div class="detail-modal-body">
            <?php if ($_p_desc): ?>
            <p class="detail-modal-desc"><?= nl2br(htmlspecialchars($_p_desc)) ?></p>
            <?php endif; ?>
            <?php
            $_links = [];
            if ($u = safe_url($_p['website_url'] ?? '', ''))  $_links[] = ['fas fa-globe',       '#B86E00', $u, $_en?'Visit Website':'ድረ-ገጽ ይጎብኙ'];
            if ($u = safe_url($_p['facebook_url'] ?? '', '')) $_links[] = ['fab fa-facebook-f',  '#1877f2', $u, 'Facebook'];
            if ($u = safe_url($_p['telegram_url'] ?? '', '')) $_links[] = ['fab fa-telegram',    '#0088cc', $u, 'Telegram'];
            if ($u = safe_url($_p['linkedin_url'] ?? '', '')) $_links[] = ['fab fa-linkedin-in', '#0077b5', $u, 'LinkedIn'];
            if (!empty($_links)):
            ?>
            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px;">
                <?php foreach ($_links as $_lk): ?>
                <a href="<?= htmlspecialchars($_lk[2]) ?>" target="_blank" rel="noopener"
                   style="display:flex;align-items:center;gap:12px;padding:10px 14px;background:var(--bg-alt);
                          border-radius:var(--radius-sm);text-decoration:none;color:var(--text);border:1px solid var(--border-light);">
                    <div style="width:34px;height:34px;border-radius:50%;background:<?= $_lk[1] ?>;color:#fff;
                                display:flex;align-items:center;justify-content:center;font-size:.9rem;flex-shrink:0;">
                        <i class="<?= $_lk[0] ?>"></i>
                    </div>
                    <span style="font-size:.875rem;font-weight:600;"><?= htmlspecialchars($_lk[3]) ?></span>
                    <i class="fas fa-external-link-alt ms-auto" style="color:var(--text-muted);font-size:.7rem;"></i>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
