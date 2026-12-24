<?php
$page_title = 'Partners';
require_once 'includes/auth.php';

// ── Save ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('partners.php');
    $action   = $_POST['action'] ?? 'add';
    $id       = (int)($_POST['id'] ?? 0);
    $name_en  = $conn->real_escape_string(clean($_POST['name_en'] ?? ''));
    $name_am  = $conn->real_escape_string(clean($_POST['name_am'] ?? ''));
    $web      = $conn->real_escape_string(clean($_POST['website_url'] ?? ''));
    $fb       = $conn->real_escape_string(clean($_POST['facebook_url'] ?? ''));
    $tg       = $conn->real_escape_string(clean($_POST['telegram_url'] ?? ''));
    $li       = $conn->real_escape_string(clean($_POST['linkedin_url'] ?? ''));
    $desc_en  = $conn->real_escape_string($_POST['description_en'] ?? '');
    $desc_am  = $conn->real_escape_string($_POST['description_am'] ?? '');
    $sort     = (int)($_POST['sort_order'] ?? 0);
    $active   = isset($_POST['is_active']) ? 1 : 0;

    // Logo upload
    $logo_sql  = '';
    if (!empty($_FILES['logo']['name'])) {
        $res = upload_file($_FILES['logo'], SITE_ROOT.'/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT logo_path FROM partners WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old && strpos($old,'http')===false) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $lp = $conn->real_escape_string('uploads/media/'.$res['filename']);
            $logo_sql = $action==='add' ? "'$lp'" : ", logo_path='$lp'";
        } else {
            set_flash('error', 'Logo upload failed: ' . $res['error']);
            header('Location: partners.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    // Cover image upload
    $cover_sql = '';
    if (!empty($_FILES['cover_image']['name'])) {
        $res = upload_file($_FILES['cover_image'], SITE_ROOT.'/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT cover_image FROM partners WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old && strpos($old,'http')===false) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $cp = $conn->real_escape_string('uploads/media/'.$res['filename']);
            $cover_sql = $action==='add' ? "'$cp'" : ", cover_image='$cp'";
        } else {
            set_flash('error', 'Cover upload failed: ' . $res['error']);
            header('Location: partners.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    if ($action === 'add') {
        $lv = $logo_sql  ?: "''";
        $cv = $cover_sql ?: "''";
        $conn->query("INSERT INTO partners
            (name_en,name_am,logo_path,cover_image,website_url,facebook_url,telegram_url,linkedin_url,
             description_en,description_am,sort_order,is_active)
            VALUES
            ('$name_en','$name_am',$lv,$cv,'$web','$fb','$tg','$li',
             '$desc_en','$desc_am',$sort,$active)");
        set_flash('success','Partner added.');
    } else {
        $conn->query("UPDATE partners SET
            name_en='$name_en', name_am='$name_am',
            website_url='$web', facebook_url='$fb',
            telegram_url='$tg', linkedin_url='$li',
            description_en='$desc_en', description_am='$desc_am',
            sort_order=$sort, is_active=$active
            $logo_sql $cover_sql WHERE id=$id");
        set_flash('success','Partner updated.');
    }
    header('Location: partners.php'); exit;
}

// ── Delete ────────────────────────────────────────────────────
if (isset($_GET['delete'])) {
    require_csrf('partners.php');
    $id  = (int)$_GET['delete'];
    $res_del = $conn->query("SELECT logo_path, cover_image FROM partners WHERE id=$id");
    $r = $res_del ? $res_del->fetch_assoc() : null;
    if ($r) {
        if (!empty($r['logo_path'])   && strpos($r['logo_path'],'http')===false)   safe_delete_file(SITE_ROOT.'/'.$r['logo_path']);
        if (!empty($r['cover_image']) && strpos($r['cover_image'],'http')===false) safe_delete_file(SITE_ROOT.'/'.$r['cover_image']);
        $conn->query("DELETE FROM partners WHERE id=$id");
        set_flash('success','Partner deleted.');
    }
    header('Location: partners.php'); exit;
}

// ── Load ──────────────────────────────────────────────────────
$partners = [];
$res = $conn->query("SELECT * FROM partners ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $partners[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($partners as $p) if ($p['id'] == $eid) { $edit = $p; break; }
}

require_once 'includes/header.php';
?>

<div class="row g-4">

    <!-- ── FORM ── -->
    <div class="col-lg-5">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-handshake me-2" style="color:var(--gold);"></i>
                    <?= $edit ? 'Edit Partner' : 'Add Partner' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>

                    <!-- Cover Image -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Cover Photo <small class="text-muted">(wide banner shown on card)</small></label>
                        <?php
                        $cover = $edit['cover_image'] ?? '';
                        $cover_src = $cover ? ((strpos($cover,'http')===0) ? $cover : SITE_URL.'/'.$cover) : '';
                        ?>
                        <?php if ($cover_src): ?>
                        <img id="coverPreview" src="<?= htmlspecialchars($cover_src) ?>"
                             style="width:100%;height:120px;object-fit:cover;border-radius:4px;border:2px solid var(--gold);margin-bottom:8px;display:block;">
                        <?php else: ?>
                        <div id="coverPlaceholder" style="width:100%;height:80px;background:var(--bg-alt);border:2px dashed var(--border);border-radius:4px;display:flex;align-items:center;justify-content:center;margin-bottom:8px;">
                            <span style="color:var(--text-muted);font-size:.8rem;">No cover photo yet</span>
                        </div>
                        <img id="coverPreview" src="" style="display:none;width:100%;height:120px;object-fit:cover;border-radius:4px;border:2px solid var(--gold);margin-bottom:8px;">
                        <?php endif; ?>
                        <input type="file" name="cover_image" class="form-control" accept="image/*"
                               onchange="
                                 var f=this.files[0]; if(!f) return;
                                 var r=new FileReader(); r.onload=function(e){
                                   var img=document.getElementById('coverPreview');
                                   var ph=document.getElementById('coverPlaceholder');
                                   img.src=e.target.result; img.style.display='block';
                                   if(ph) ph.style.display='none';
                                 }; r.readAsDataURL(f);">
                    </div>

                    <!-- Circular Logo -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Partner Logo <small class="text-muted">(circular, shown on card)</small></label>
                        <div class="d-flex align-items-center gap-3">
                            <?php
                            $logo = $edit['logo_path'] ?? '';
                            $logo_src = $logo ? ((strpos($logo,'http')===0) ? $logo : SITE_URL.'/'.$logo) : '';
                            ?>
                            <div style="width:80px;height:80px;border-radius:50%;border:3px solid var(--gold);
                                        background:var(--bg-alt);display:flex;align-items:center;justify-content:center;
                                        overflow:hidden;flex-shrink:0;">
                                <?php if ($logo_src): ?>
                                <img id="logoPreview" src="<?= htmlspecialchars($logo_src) ?>"
                                     style="width:100%;height:100%;object-fit:cover;">
                                <?php else: ?>
                                <img id="logoPreview" src="" style="display:none;width:100%;height:100%;object-fit:cover;">
                                <i class="fas fa-handshake fa-xl" style="color:var(--gold);opacity:.5;" id="logoIcon"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label class="btn btn-sm btn-outline-secondary mb-1">
                                    <i class="fas fa-upload me-1"></i>Upload Logo
                                    <input type="file" name="logo" accept="image/*" style="display:none;"
                                           onchange="
                                             var f=this.files[0]; if(!f) return;
                                             var r=new FileReader(); r.onload=function(e){
                                               var img=document.getElementById('logoPreview');
                                               var ico=document.getElementById('logoIcon');
                                               img.src=e.target.result;img.style.display='block';
                                               if(ico)ico.style.display='none';
                                             }; r.readAsDataURL(f);">
                                </label>
                                <small class="text-muted d-block" style="font-size:.72rem;">Recommended: square image</small>
                                <?php if ($logo): ?><small class="text-muted d-block" style="font-size:.72rem;">Upload new to replace</small><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="mb-3">
                        <label class="form-label">Partner Name (English) <span class="text-danger">*</span></label>
                        <input type="text" name="name_en" class="form-control"
                               value="<?= htmlspecialchars($edit['name_en'] ?? '') ?>"
                               placeholder="e.g. Amhara Roads Authority" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Partner Name (አማርኛ)</label>
                        <input type="text" name="name_am" class="form-control"
                               value="<?= htmlspecialchars($edit['name_am'] ?? '') ?>"
                               placeholder="ለምሳሌ የአማራ መንገዶች ባለሥልጣን">
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Partnership Description (English)</label>
                        <textarea name="description_en" class="form-control" rows="3"
                                  placeholder="Describe the nature of this partnership..."><?= htmlspecialchars($edit['description_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Partnership Description (አማርኛ)</label>
                        <textarea name="description_am" class="form-control" rows="3"
                                  placeholder="ስለ አጋርነቱ ተፈጥሮ ይግለጹ..."><?= htmlspecialchars($edit['description_am'] ?? '') ?></textarea>
                    </div>

                    <!-- Links -->
                    <hr>
                    <p class="fw-semibold mb-3" style="font-size:.82rem;text-transform:uppercase;letter-spacing:.5px;color:var(--text-muted);">
                        <i class="fas fa-link me-1"></i> Links & Social Media
                    </p>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-globe me-1" style="color:var(--gold);"></i>Website URL</label>
                        <input type="text" name="website_url" class="form-control"
                               value="<?= htmlspecialchars($edit['website_url'] ?? '') ?>"
                               placeholder="https://www.partner.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-facebook me-1" style="color:#1877f2;"></i>Facebook URL</label>
                        <input type="text" name="facebook_url" class="form-control"
                               value="<?= htmlspecialchars($edit['facebook_url'] ?? '') ?>"
                               placeholder="https://facebook.com/partner">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-telegram me-1" style="color:#0088cc;"></i>Telegram URL</label>
                        <input type="text" name="telegram_url" class="form-control"
                               value="<?= htmlspecialchars($edit['telegram_url'] ?? '') ?>"
                               placeholder="https://t.me/partner">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-linkedin me-1" style="color:#0077b5;"></i>LinkedIn URL</label>
                        <input type="text" name="linkedin_url" class="form-control"
                               value="<?= htmlspecialchars($edit['linkedin_url'] ?? '') ?>"
                               placeholder="https://linkedin.com/company/partner">
                    </div>

                    <!-- Options -->
                    <hr>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control"
                                   value="<?= $edit['sort_order'] ?? 0 ?>">
                        </div>
                        <div class="col-6 d-flex align-items-end pb-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active"
                                       <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label small">Active (visible on site)</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-save me-2"></i><?= $edit ? 'Update Partner' : 'Add Partner' ?>
                        </button>
                        <?php if ($edit): ?>
                        <a href="partners.php" class="btn btn-outline-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ── LIST ── -->
    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-handshake me-2" style="color:var(--gold);"></i>
                    Partners (<?= count($partners) ?>)
                </h6>
            </div>
            <?php foreach ($partners as $p):
                $p_logo  = $p['logo_path']   ?? '';
                $p_cover = $p['cover_image']  ?? '';
                $p_logo_src  = $p_logo  ? ((strpos($p_logo,'http')===0)  ? $p_logo  : SITE_URL.'/'.$p_logo)  : '';
                $p_cover_src = $p_cover ? ((strpos($p_cover,'http')===0) ? $p_cover : SITE_URL.'/'.$p_cover) : '';
            ?>
            <div class="p-3 border-bottom">
                <div class="d-flex align-items-center gap-3">

                    <!-- Cover + Logo stacked -->
                    <div style="position:relative;width:80px;flex-shrink:0;">
                        <!-- Cover thumbnail -->
                        <div style="width:80px;height:56px;border-radius:4px;overflow:hidden;
                                    background:var(--bg-alt);border:1px solid var(--border);">
                            <?php if ($p_cover_src): ?>
                            <img src="<?= htmlspecialchars($p_cover_src) ?>"
                                 style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-image" style="color:var(--text-muted);opacity:.3;font-size:1.2rem;"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <!-- Circular logo overlay -->
                        <div style="position:absolute;bottom:-12px;left:50%;transform:translateX(-50%);
                                    width:32px;height:32px;border-radius:50%;
                                    background:var(--bg-card);border:2px solid var(--gold);
                                    display:flex;align-items:center;justify-content:center;overflow:hidden;">
                            <?php if ($p_logo_src): ?>
                            <img src="<?= htmlspecialchars($p_logo_src) ?>"
                                 style="width:100%;height:100%;object-fit:cover;">
                            <?php else: ?>
                            <i class="fas fa-handshake" style="color:var(--gold);font-size:.6rem;"></i>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Info — with padding top so logo circle fits -->
                    <div class="flex-grow-1 min-w-0" style="padding-top:12px;">
                        <div class="fw-semibold" style="font-size:.9rem;">
                            <?= htmlspecialchars($p['name_en']) ?>
                        </div>
                        <small class="text-muted d-block"
                               style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:220px;">
                            <?= htmlspecialchars(truncate($p['description_en'] ?? '', 60)) ?>
                        </small>
                        <div class="d-flex gap-1 mt-1 flex-wrap">
                            <span class="badge <?= $p['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $p['is_active'] ? 'Active' : 'Hidden' ?>
                            </span>
                            <?php if (!empty($p['website_url'])): ?><span class="badge bg-info text-dark"><i class="fas fa-globe"></i></span><?php endif; ?>
                            <?php if (!empty($p['facebook_url'])): ?><span class="badge" style="background:#1877f2;"><i class="fab fa-facebook-f"></i></span><?php endif; ?>
                            <?php if (!empty($p['telegram_url'])): ?><span class="badge" style="background:#0088cc;"><i class="fab fa-telegram"></i></span><?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions — always visible, fixed width -->
                    <div style="display:flex;flex-direction:column;gap:6px;flex-shrink:0;">
                        <a href="partners.php?edit=<?= $p['id'] ?>"
                           class="btn btn-sm btn-primary"
                           style="min-width:72px;text-align:center;">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="partners.php?delete=<?= $p['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>"
                           class="btn btn-sm btn-danger btn-delete-confirm"
                           style="min-width:72px;text-align:center;">
                            <i class="fas fa-trash me-1"></i>Del
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($partners)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-handshake fa-3x mb-3 opacity-25 d-block"></i>
                No partners yet. Add your first partner.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
