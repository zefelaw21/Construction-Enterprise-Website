<?php
$page_title = 'Tenders & Bids';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('tenders.php');
    $action   = $_POST['action'] ?? 'add';
    $id       = (int)($_POST['id'] ?? 0);
    $title_en = $conn->real_escape_string(clean($_POST['title_en'] ?? ''));
    $title_am = $conn->real_escape_string(clean($_POST['title_am'] ?? ''));
    $desc_en  = $conn->real_escape_string($_POST['description_en'] ?? '');
    $desc_am  = $conn->real_escape_string($_POST['description_am'] ?? '');
    $cat      = $conn->real_escape_string($_POST['category'] ?? 'other');
    $deadline = !empty($_POST['deadline']) ? "'".$conn->real_escape_string($_POST['deadline'])."'" : 'NULL';
    $cont_en  = $conn->real_escape_string(clean($_POST['contact_en'] ?? ''));
    $cont_am  = $conn->real_escape_string(clean($_POST['contact_am'] ?? ''));
    $active   = isset($_POST['is_active']) ? 1 : 0;

    $file_sql   = '';
    $img_sql    = '';

    // PDF/DOCX document upload
    if (!empty($_FILES['tender_file']['name'])) {
        $res = upload_file($_FILES['tender_file'], SITE_ROOT.'/uploads/tenders/', ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT file_path FROM tenders WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $v = $conn->real_escape_string('uploads/tenders/'.$res['filename']);
            $file_sql = $action==='add' ? "'$v'" : ", file_path='$v'";
        } else {
            set_flash('error', 'Document upload failed: ' . $res['error']);
            header('Location: tenders.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    // Image upload
    if (!empty($_FILES['tender_image']['name'])) {
        $res = upload_file($_FILES['tender_image'], SITE_ROOT.'/uploads/tenders/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT image_path FROM tenders WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $vi = $conn->real_escape_string('uploads/tenders/'.$res['filename']);
            $img_sql = $action==='add' ? "'$vi'" : ", image_path='$vi'";
        } else {
            set_flash('error', 'Image upload failed: ' . $res['error']);
            header('Location: tenders.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    if ($action === 'add') {
        $f  = $file_sql ?: "''";
        $fi = $img_sql  ?: "''";
        $conn->query("INSERT INTO tenders (title_en,title_am,description_en,description_am,category,deadline,file_path,image_path,contact_en,contact_am,is_active)
                      VALUES ('$title_en','$title_am','$desc_en','$desc_am','$cat',$deadline,$f,$fi,'$cont_en','$cont_am',$active)");
        set_flash('success','Tender added.');
    } else {
        $conn->query("UPDATE tenders SET title_en='$title_en',title_am='$title_am',
                      description_en='$desc_en',description_am='$desc_am',
                      category='$cat',deadline=$deadline,
                      contact_en='$cont_en',contact_am='$cont_am',
                      is_active=$active $file_sql $img_sql WHERE id=$id");
        set_flash('success','Tender updated.');
    }
    header('Location: tenders.php'); exit;
}

if (isset($_GET['delete'])) {
    require_csrf('tenders.php');
    $id = (int)$_GET['delete'];
    $res_del = $conn->query("SELECT file_path, image_path FROM tenders WHERE id=$id");
    $r = $res_del ? $res_del->fetch_assoc() : null;
    if ($r) {
        if (!empty($r['file_path']))  safe_delete_file(SITE_ROOT.'/'.$r['file_path']);
        if (!empty($r['image_path'])) safe_delete_file(SITE_ROOT.'/'.$r['image_path']);
        $conn->query("DELETE FROM tenders WHERE id=$id");
        set_flash('success','Tender deleted.');
    }
    header('Location: tenders.php'); exit;
}

$tenders = [];
$res = $conn->query("SELECT * FROM tenders ORDER BY created_at DESC");
while ($r = $res->fetch_assoc()) $tenders[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($tenders as $t) if ($t['id'] == $eid) { $edit = $t; break; }
}
require_once 'includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-file-contract me-2 text-danger"></i><?= $edit?'Edit Tender':'Add Tender' ?></h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit?'edit':'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Title (English) *</label>
                        <input type="text" name="title_en" class="form-control" value="<?= htmlspecialchars($edit['title_en'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (አማርኛ)</label>
                        <input type="text" name="title_am" class="form-control" value="<?= htmlspecialchars($edit['title_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (English)</label>
                        <textarea name="description_en" class="form-control" rows="3"><?= htmlspecialchars($edit['description_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (አማርኛ)</label>
                        <textarea name="description_am" class="form-control" rows="3"><?= htmlspecialchars($edit['description_am'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <?php foreach(['procurement'=>'Procurement','supplier'=>'Supplier','subcontractor'=>'Sub-Contractor','other'=>'Other'] as $v=>$l): ?>
                                <option value="<?= $v ?>" <?= ($edit['category'] ?? '')===  $v?'selected':'' ?>><?= $l ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Deadline</label>
                            <input type="date" name="deadline" class="form-control" value="<?= $edit['deadline'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Info (English)</label>
                        <input type="text" name="contact_en" class="form-control" value="<?= htmlspecialchars($edit['contact_en'] ?? '') ?>" placeholder="Phone/Email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Info (አማርኛ)</label>
                        <input type="text" name="contact_am" class="form-control" value="<?= htmlspecialchars($edit['contact_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cover Image <small class="text-muted">(optional — shown in popup view)</small></label>
                        <input type="file" name="tender_image" class="form-control" accept="image/*" data-preview="tenderImgPreview">
                        <?php if ($edit && !empty($edit['image_path'])): ?>
                        <img src="<?= SITE_URL.'/'.htmlspecialchars($edit['image_path']) ?>" id="tenderImgPreview"
                             class="img-preview mt-2" style="display:block;max-height:100px;">
                        <?php else: ?>
                        <img id="tenderImgPreview" src="" class="img-preview mt-2" style="display:none;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attach Document (PDF/DOCX)</label>
                        <input type="file" name="tender_file" class="form-control" accept=".pdf,.doc,.docx">
                        <?php if ($edit && $edit['file_path']): ?><small class="text-success"><i class="fas fa-paperclip me-1"></i>File attached. Upload new to replace.</small><?php endif; ?>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1)?'checked':'' ?>>
                        <label class="form-check-label">Active (visible on site)</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-save me-2"></i><?= $edit?'Update':'Add Tender' ?></button>
                        <?php if ($edit): ?><a href="tenders.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">Tenders (<?= count($tenders) ?>)</h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Title</th><th>Category</th><th>Deadline</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($tenders as $t): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.875rem"><?= htmlspecialchars($t['title_en']) ?></div>
                            <?php if ($t['file_path']): ?><small class="text-primary"><i class="fas fa-paperclip me-1"></i>Document</small><?php endif; ?>
                        </td>
                        <td><span class="badge bg-secondary"><?= ucfirst($t['category']) ?></span></td>
                        <td style="font-size:.8rem;white-space:nowrap">
                            <?= $t['deadline'] ? date('M j, Y',strtotime($t['deadline'])) : '—' ?>
                            <?php if ($t['deadline'] && strtotime($t['deadline']) < time()): ?>
                            <br><small class="text-danger">Expired</small>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge <?= $t['is_active']?'bg-success':'bg-secondary' ?>"><?= $t['is_active']?'Active':'Closed' ?></span></td>
                        <td>
                            <a href="tenders.php?edit=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <a href="tenders.php?delete=<?= $t['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($tenders)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No tenders yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

