<?php
$page_title = 'Certificates & Licenses';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('certificates.php');
    $action   = $_POST['action'] ?? 'add';
    $id       = (int)($_POST['id'] ?? 0);
    $title_en = $conn->real_escape_string(clean($_POST['title_en'] ?? ''));
    $title_am = $conn->real_escape_string(clean($_POST['title_am'] ?? ''));
    $iss_en   = $conn->real_escape_string(clean($_POST['issuer_en'] ?? ''));
    $iss_am   = $conn->real_escape_string(clean($_POST['issuer_am'] ?? ''));
    $iss_date = !empty($_POST['issue_date'])   ? "'".$conn->real_escape_string($_POST['issue_date'])."'"   : 'NULL';
    $exp_date = !empty($_POST['expiry_date'])  ? "'".$conn->real_escape_string($_POST['expiry_date'])."'"  : 'NULL';
    $sort     = (int)($_POST['sort_order'] ?? 0);
    $active   = isset($_POST['is_active']) ? 1 : 0;

    $img_sql = $file_sql = '';
    // Image
    if (!empty($_FILES['image']['name'])) {
        $res = upload_file($_FILES['image'], SITE_ROOT.'/uploads/certificates/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT image_path FROM certificates WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $v = $conn->real_escape_string('uploads/certificates/'.$res['filename']);
            $img_sql = $action==='add' ? "'$v'" : ", image_path='$v'";
        } else {
            set_flash('error', 'Image upload failed: ' . $res['error']);
            header('Location: certificates.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }
    // PDF file
    if (!empty($_FILES['cert_file']['name'])) {
        $res = upload_file($_FILES['cert_file'], SITE_ROOT.'/uploads/certificates/', ['application/pdf']);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT file_path FROM certificates WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $v = $conn->real_escape_string('uploads/certificates/'.$res['filename']);
            $file_sql = $action==='add' ? "'$v'" : ", file_path='$v'";
        } else {
            set_flash('error', 'PDF upload failed: ' . $res['error']);
            header('Location: certificates.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    if ($action === 'add') {
        $img  = $img_sql  ?: "''";
        $file = $file_sql ?: "''";
        $conn->query("INSERT INTO certificates (title_en,title_am,issuer_en,issuer_am,issue_date,expiry_date,image_path,file_path,sort_order,is_active)
                      VALUES ('$title_en','$title_am','$iss_en','$iss_am',$iss_date,$exp_date,$img,$file,$sort,$active)");
        set_flash('success','Certificate added.');
    } else {
        $conn->query("UPDATE certificates SET title_en='$title_en',title_am='$title_am',
                      issuer_en='$iss_en',issuer_am='$iss_am',
                      issue_date=$iss_date,expiry_date=$exp_date,
                      sort_order=$sort,is_active=$active
                      $img_sql $file_sql WHERE id=$id");
        set_flash('success','Certificate updated.');
    }
    header('Location: certificates.php'); exit;
}

if (isset($_GET['delete'])) {
    require_csrf('certificates.php');
    $id = (int)$_GET['delete'];
    $res_del = $conn->query("SELECT image_path,file_path FROM certificates WHERE id=$id");
    $r = $res_del ? $res_del->fetch_assoc() : null;
    if ($r) {
        if (!empty($r['image_path'])) safe_delete_file(SITE_ROOT.'/'.$r['image_path']);
        if (!empty($r['file_path']))  safe_delete_file(SITE_ROOT.'/'.$r['file_path']);
        $conn->query("DELETE FROM certificates WHERE id=$id");
        set_flash('success','Deleted.');
    }
    header('Location: certificates.php'); exit;
}

$certs = [];
$res = $conn->query("SELECT * FROM certificates ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $certs[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($certs as $c) if ($c['id'] == $eid) { $edit = $c; break; }
}
require_once 'includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-certificate me-2 text-warning"></i><?= $edit?'Edit Certificate':'Add Certificate' ?></h6>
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
                        <label class="form-label">Issuing Authority (English)</label>
                        <input type="text" name="issuer_en" class="form-control" value="<?= htmlspecialchars($edit['issuer_en'] ?? '') ?>" placeholder="e.g. Ministry of Construction">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Issuing Authority (አማርኛ)</label>
                        <input type="text" name="issuer_am" class="form-control" value="<?= htmlspecialchars($edit['issuer_am'] ?? '') ?>">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Issue Date</label>
                            <input type="date" name="issue_date" class="form-control" value="<?= $edit['issue_date'] ?? '' ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" name="expiry_date" class="form-control" value="<?= $edit['expiry_date'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Certificate Image <?= $edit && $edit['image_path'] ? '(replace)' : '' ?></label>
                        <input type="file" name="image" class="form-control" accept="image/*" data-preview="certImgPreview">
                        <?php if ($edit && $edit['image_path']): ?>
                        <img id="certImgPreview" src="<?= SITE_URL.'/'.$edit['image_path'] ?>" class="img-preview mt-2" style="display:block;">
                        <?php else: ?>
                        <img id="certImgPreview" src="" class="img-preview mt-2" style="display:none;">
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">PDF File (optional)</label>
                        <input type="file" name="cert_file" class="form-control" accept="application/pdf">
                        <?php if ($edit && $edit['file_path']): ?>
                        <small class="text-success"><i class="fas fa-file-pdf me-1"></i>PDF uploaded. Upload new to replace.</small>
                        <?php endif; ?>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="<?= $edit['sort_order'] ?? 0 ?>">
                        </div>
                        <div class="col-6 d-flex align-items-end pb-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1)?'checked':'' ?>>
                                <label class="form-check-label small">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-save me-2"></i><?= $edit?'Update':'Add' ?></button>
                        <?php if ($edit): ?><a href="certificates.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">Certificates (<?= count($certs) ?>)</h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Image</th><th>Title</th><th>Issuer</th><th>Dates</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($certs as $c): ?>
                    <tr>
                        <td>
                            <?php if ($c['image_path']): ?>
                            <img src="<?= SITE_URL.'/'.$c['image_path'] ?>" style="width:60px;height:45px;object-fit:cover;border-radius:4px;">
                            <?php else: ?>
                            <div style="width:60px;height:45px;background:#fff8e1;border-radius:4px;display:flex;align-items:center;justify-content:center;">
                                <i class="fas fa-certificate text-warning"></i>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-semibold" style="font-size:.875rem"><?= htmlspecialchars($c['title_en']) ?></div>
                            <?php if ($c['file_path']): ?><small class="text-success"><i class="fas fa-file-pdf me-1"></i>PDF</small><?php endif; ?>
                        </td>
                        <td style="font-size:.8rem"><?= htmlspecialchars($c['issuer_en']) ?></td>
                        <td style="font-size:.75rem;white-space:nowrap">
                            <?php if ($c['issue_date']): ?><span class="text-muted">Issued: <?= date('M Y',strtotime($c['issue_date'])) ?></span><?php endif; ?>
                            <?php if ($c['expiry_date']): ?><br><span class="text-muted">Exp: <?= date('M Y',strtotime($c['expiry_date'])) ?></span><?php endif; ?>
                        </td>
                        <td>
                            <a href="certificates.php?edit=<?= $c['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <a href="certificates.php?delete=<?= $c['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($certs)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No certificates yet. Add your first certificate.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

