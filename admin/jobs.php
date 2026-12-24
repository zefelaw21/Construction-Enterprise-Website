<?php
$page_title = 'Job Openings';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('jobs.php');
    $action   = $_POST['action'] ?? 'add';
    $id       = (int)($_POST['id'] ?? 0);
    $title_en = $conn->real_escape_string(clean($_POST['title_en'] ?? ''));
    $title_am = $conn->real_escape_string(clean($_POST['title_am'] ?? ''));
    $desc_en  = $conn->real_escape_string($_POST['description_en'] ?? '');
    $desc_am  = $conn->real_escape_string($_POST['description_am'] ?? '');
    $req_en   = $conn->real_escape_string($_POST['requirements_en'] ?? '');
    $req_am   = $conn->real_escape_string($_POST['requirements_am'] ?? '');
    $jtype    = $conn->real_escape_string($_POST['job_type'] ?? 'full-time');
    $loc_en   = $conn->real_escape_string(clean($_POST['location_en'] ?? 'Debre Markos'));
    $loc_am   = $conn->real_escape_string(clean($_POST['location_am'] ?? 'ደብረ ማርቆስ'));
    $deadline = !empty($_POST['deadline']) ? "'".$conn->real_escape_string($_POST['deadline'])."'" : 'NULL';
    $cont_en  = $conn->real_escape_string(clean($_POST['contact_en'] ?? ''));
    $cont_am  = $conn->real_escape_string(clean($_POST['contact_am'] ?? ''));
    $active   = isset($_POST['is_active']) ? 1 : 0;

    // Image upload
    $img_sql = '';
    if (!empty($_FILES['job_image']['name'])) {
        $res = upload_file($_FILES['job_image'], SITE_ROOT.'/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT image_path FROM jobs WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $vi = $conn->real_escape_string('uploads/media/'.$res['filename']);
            $img_sql = $action==='add' ? "'$vi'" : ", image_path='$vi'";
        } else {
            set_flash('error', 'Image upload failed: ' . $res['error']);
            header('Location: jobs.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }

    if ($action === 'add') {
        $fi = $img_sql ?: "''";
        $conn->query("INSERT INTO jobs (title_en,title_am,description_en,description_am,requirements_en,requirements_am,job_type,location_en,location_am,deadline,contact_en,contact_am,image_path,is_active)
                      VALUES ('$title_en','$title_am','$desc_en','$desc_am','$req_en','$req_am','$jtype','$loc_en','$loc_am',$deadline,'$cont_en','$cont_am',$fi,$active)");
        set_flash('success','Job opening added.');
    } else {
        $conn->query("UPDATE jobs SET title_en='$title_en',title_am='$title_am',
                      description_en='$desc_en',description_am='$desc_am',
                      requirements_en='$req_en',requirements_am='$req_am',
                      job_type='$jtype',location_en='$loc_en',location_am='$loc_am',
                      deadline=$deadline,contact_en='$cont_en',contact_am='$cont_am',
                      is_active=$active $img_sql WHERE id=$id");
        set_flash('success','Job updated.');
    }
    header('Location: jobs.php'); exit;
}

if (isset($_GET['delete'])) {
    require_csrf('jobs.php');
    $id = (int)$_GET['delete'];
    $old = $conn->query("SELECT image_path FROM jobs WHERE id=$id")->fetch_row()[0] ?? '';
    if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
    $conn->query("DELETE FROM jobs WHERE id=$id");
    set_flash('success','Job deleted.'); header('Location: jobs.php'); exit;
}

$jobs = [];
$res = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC");
while ($r = $res->fetch_assoc()) $jobs[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($jobs as $j) if ($j['id'] == $eid) { $edit = $j; break; }
}
require_once 'includes/header.php';
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-briefcase me-2 text-success"></i><?= $edit?'Edit Job':'Add Job Opening' ?></h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit?'edit':'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Job Title (English) *</label>
                        <input type="text" name="title_en" class="form-control" value="<?= htmlspecialchars($edit['title_en'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Job Title (አማርኛ)</label>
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
                    <div class="mb-3">
                        <label class="form-label">Requirements (English)</label>
                        <textarea name="requirements_en" class="form-control" rows="3" placeholder="• BSc in Civil Engineering&#10;• 3+ years experience"><?= htmlspecialchars($edit['requirements_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Requirements (አማርኛ)</label>
                        <textarea name="requirements_am" class="form-control" rows="3"><?= htmlspecialchars($edit['requirements_am'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Job Type</label>
                            <select name="job_type" class="form-select">
                                <?php foreach(['full-time'=>'Full Time','part-time'=>'Part Time','contract'=>'Contract','daily'=>'Daily Labor'] as $v=>$l): ?>
                                <option value="<?= $v ?>" <?= ($edit['job_type'] ?? 'full-time')===$v?'selected':'' ?>><?= $l ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Deadline</label>
                            <input type="date" name="deadline" class="form-control" value="<?= $edit['deadline'] ?? '' ?>">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Location (EN)</label>
                            <input type="text" name="location_en" class="form-control" value="<?= htmlspecialchars($edit['location_en'] ?? 'Debre Markos') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Location (AM)</label>
                            <input type="text" name="location_am" class="form-control" value="<?= htmlspecialchars($edit['location_am'] ?? 'ደብረ ማርቆስ') ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Info (English)</label>
                        <input type="text" name="contact_en" class="form-control" value="<?= htmlspecialchars($edit['contact_en'] ?? '') ?>" placeholder="Phone, Email or Office Address">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact Info (አማርኛ)</label>
                        <input type="text" name="contact_am" class="form-control" value="<?= htmlspecialchars($edit['contact_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cover Image <small class="text-muted">(optional — shown in popup view)</small></label>
                        <input type="file" name="job_image" class="form-control" accept="image/*" data-preview="jobImgPreview">
                        <?php if ($edit && !empty($edit['image_path'])): ?>
                        <img src="<?= SITE_URL.'/'.htmlspecialchars($edit['image_path']) ?>" id="jobImgPreview"
                             class="img-preview mt-2" style="display:block;max-height:100px;">
                        <?php else: ?>
                        <img id="jobImgPreview" src="" class="img-preview mt-2" style="display:none;">
                        <?php endif; ?>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1)?'checked':'' ?>>
                        <label class="form-check-label">Active (visible on site)</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-save me-2"></i><?= $edit?'Update':'Add Job' ?></button>
                        <?php if ($edit): ?><a href="jobs.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">Job Openings (<?= count($jobs) ?>)</h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>Title</th><th>Type</th><th>Location</th><th>Deadline</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($jobs as $j): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold" style="font-size:.875rem"><?= htmlspecialchars($j['title_en']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($j['title_am']) ?></small>
                        </td>
                        <td><span class="badge bg-info text-dark"><?= ucfirst(str_replace('-',' ',$j['job_type'])) ?></span></td>
                        <td style="font-size:.8rem"><?= htmlspecialchars($j['location_en']) ?></td>
                        <td style="font-size:.8rem;white-space:nowrap">
                            <?= $j['deadline'] ? date('M j, Y',strtotime($j['deadline'])) : '—' ?>
                        </td>
                        <td><span class="badge <?= $j['is_active']?'bg-success':'bg-secondary' ?>"><?= $j['is_active']?'Open':'Closed' ?></span></td>
                        <td>
                            <a href="jobs.php?edit=<?= $j['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <a href="jobs.php?delete=<?= $j['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($jobs)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No job openings yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

