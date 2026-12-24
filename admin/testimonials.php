<?php
$page_title = 'Testimonials';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('testimonials.php');
    $action    = $_POST['action'] ?? 'add';
    $id        = (int)($_POST['id'] ?? 0);
    $auth_en   = $conn->real_escape_string(clean($_POST['author_en'] ?? ''));
    $auth_am   = $conn->real_escape_string(clean($_POST['author_am'] ?? ''));
    $pos_en    = $conn->real_escape_string(clean($_POST['position_en'] ?? ''));
    $pos_am    = $conn->real_escape_string(clean($_POST['position_am'] ?? ''));
    $cont_en   = $conn->real_escape_string($_POST['content_en'] ?? '');
    $cont_am   = $conn->real_escape_string($_POST['content_am'] ?? '');
    $rating    = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $sort      = (int)($_POST['sort_order'] ?? 0);
    $active    = isset($_POST['is_active']) ? 1 : 0;

    $photo_sql = '';
    if (!empty($_FILES['photo']['name'])) {
        $res = upload_file($_FILES['photo'], SITE_ROOT.'/uploads/team/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT photo_path FROM testimonials WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $v = $conn->real_escape_string('uploads/team/'.$res['filename']);
            $photo_sql = $action==='add' ? "'$v'" : ", photo_path='$v'";
        } else {
            set_flash('error', 'Photo upload failed: ' . $res['error']);
            header('Location: testimonials.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    if ($action === 'add') {
        $ph = $photo_sql ?: "''";
        $conn->query("INSERT INTO testimonials (author_en,author_am,position_en,position_am,content_en,content_am,photo_path,rating,sort_order,is_active)
                      VALUES ('$auth_en','$auth_am','$pos_en','$pos_am','$cont_en','$cont_am',$ph,$rating,$sort,$active)");
        set_flash('success','Testimonial added.');
    } else {
        $conn->query("UPDATE testimonials SET author_en='$auth_en',author_am='$auth_am',
                      position_en='$pos_en',position_am='$pos_am',
                      content_en='$cont_en',content_am='$cont_am',
                      rating=$rating,sort_order=$sort,is_active=$active $photo_sql WHERE id=$id");
        set_flash('success','Testimonial updated.');
    }
    header('Location: testimonials.php'); exit;
}

if (isset($_GET['delete'])) {
    require_csrf('testimonials.php');
    $id = (int)$_GET['delete'];
    $old = $conn->query("SELECT photo_path FROM testimonials WHERE id=$id")->fetch_row()[0] ?? '';
    if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
    $conn->query("DELETE FROM testimonials WHERE id=$id");
    set_flash('success','Deleted.'); header('Location: testimonials.php'); exit;
}

$tests = [];
$res = $conn->query("SELECT * FROM testimonials ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $tests[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($tests as $t) if ($t['id'] == $eid) { $edit = $t; break; }
}
require_once 'includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-quote-left me-2 text-info"></i><?= $edit?'Edit Testimonial':'Add Testimonial' ?></h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit?'edit':'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Author Name (English) *</label>
                        <input type="text" name="author_en" class="form-control" value="<?= htmlspecialchars($edit['author_en'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author Name (አማርኛ)</label>
                        <input type="text" name="author_am" class="form-control" value="<?= htmlspecialchars($edit['author_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position/Company (English)</label>
                        <input type="text" name="position_en" class="form-control" value="<?= htmlspecialchars($edit['position_en'] ?? '') ?>" placeholder="e.g. Project Manager, Amhara Water Bureau">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position/Company (አማርኛ)</label>
                        <input type="text" name="position_am" class="form-control" value="<?= htmlspecialchars($edit['position_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Testimonial (English) *</label>
                        <textarea name="content_en" class="form-control" rows="4" required><?= htmlspecialchars($edit['content_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Testimonial (አማርኛ)</label>
                        <textarea name="content_am" class="form-control" rows="4"><?= htmlspecialchars($edit['content_am'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo (optional)</label>
                        <input type="file" name="photo" class="form-control" accept="image/*" data-preview="testPhotoPreview">
                        <?php if ($edit && $edit['photo_path']): ?>
                        <img id="testPhotoPreview" src="<?= SITE_URL.'/'.$edit['photo_path'] ?>" class="img-preview mt-2 rounded-circle" style="width:60px;height:60px;object-fit:cover;display:block;">
                        <?php else: ?>
                        <img id="testPhotoPreview" src="" class="img-preview mt-2 rounded-circle" style="display:none;width:60px;height:60px;object-fit:cover;">
                        <?php endif; ?>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small">Rating</label>
                            <select name="rating" class="form-select form-select-sm">
                                <?php for ($i=5;$i>=1;$i--): ?>
                                <option value="<?= $i ?>" <?= ($edit['rating'] ?? 5)==$i?'selected':'' ?>><?= $i ?> ★</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label small">Order</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="<?= $edit['sort_order'] ?? 0 ?>">
                        </div>
                        <div class="col-4 d-flex align-items-end pb-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1)?'checked':'' ?>>
                                <label class="form-check-label small">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-save me-2"></i><?= $edit?'Update':'Add' ?></button>
                        <?php if ($edit): ?><a href="testimonials.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">Testimonials (<?= count($tests) ?>)</h6></div>
            <?php foreach ($tests as $t): ?>
            <div class="p-3 border-bottom">
                <div class="d-flex align-items-start gap-3">
                    <img src="<?= $t['photo_path'] ? SITE_URL.'/'.$t['photo_path'] : 'https://ui-avatars.com/api/?name='.urlencode($t['author_en']).'&background=F5A623&color=1B2A4A&size=50' ?>"
                         style="width:48px;height:48px;object-fit:cover;border-radius:50%;flex-shrink:0;">
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($t['author_en']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($t['position_en']) ?></small>
                                <div><?= str_repeat('★', $t['rating']) ?><span class="text-muted"><?= str_repeat('★', 5-$t['rating']) ?></span></div>
                            </div>
                            <span class="badge <?= $t['is_active']?'bg-success':'bg-secondary' ?>"><?= $t['is_active']?'Active':'Hidden' ?></span>
                        </div>
                        <p class="text-muted mt-1 mb-0" style="font-size:.85rem;">"<?= htmlspecialchars(truncate($t['content_en'], 100)) ?>"</p>
                    </div>
                    <div class="d-flex flex-column gap-1 ms-2">
                        <a href="testimonials.php?edit=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <a href="testimonials.php?delete=<?= $t['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($tests)): ?>
            <div class="text-center py-5 text-muted"><i class="fas fa-quote-left fa-3x mb-3 opacity-25 d-block"></i>No testimonials yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

