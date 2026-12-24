<?php
$page_title = 'Media Library';
require_once 'includes/auth.php';

// ── Handle Upload ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    require_csrf('media.php');
    $title_en = clean($_POST['title_en'] ?? '');
    $title_am = clean($_POST['title_am'] ?? '');
    $category = clean($_POST['category'] ?? 'general');
    $allowed  = ALLOWED_IMAGE_TYPES;

    $files     = $_FILES['media_file'];
    // Normalise to always be an array of individual file entries
    $is_multi  = is_array($files['name']);
    $count     = $is_multi ? count($files['name']) : 1;
    $uploaded  = 0;
    $errors    = [];

    for ($i = 0; $i < $count; $i++) {
        if ($is_multi) {
            $single = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
        } else {
            $single = $files;
        }
        if ($single['error'] !== UPLOAD_ERR_OK) continue;
        $result = upload_file($single, SITE_ROOT . '/uploads/media/', $allowed);
        if ($result['success']) {
            $fname = $conn->real_escape_string($result['filename']);
            $fpath = 'uploads/media/' . $fname;
            $fsize = (int)$single['size'];
            $ftype = 'image';
            $ten   = $conn->real_escape_string($title_en);
            $tam   = $conn->real_escape_string($title_am);
            $cat   = $conn->real_escape_string($category);
            $conn->query("INSERT INTO media (file_name,file_path,file_type,file_size,title_en,title_am,category)
                          VALUES ('$fname','$fpath','$ftype',$fsize,'$ten','$tam','$cat')");
            $uploaded++;
        } else {
            $errors[] = $result['error'];
        }
    }
    if ($uploaded) set_flash('success', "$uploaded file(s) uploaded successfully.");
    if ($errors)   set_flash('error', implode(' | ', $errors));
    header('Location: media.php'); exit;
}

// ── Handle Edit (update title/category) ─────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    require_csrf('media.php');
    $id       = (int)$_POST['edit_id'];
    $title_en = $conn->real_escape_string(clean($_POST['edit_title_en'] ?? ''));
    $title_am = $conn->real_escape_string(clean($_POST['edit_title_am'] ?? ''));
    $category = $conn->real_escape_string(clean($_POST['edit_category'] ?? 'general'));
    $conn->query("UPDATE media SET title_en='$title_en', title_am='$title_am', category='$category' WHERE id=$id");
    set_flash('success', 'Media updated.');
    header('Location: media.php?type=' . ($_GET['type'] ?? '') . '&p=' . ($_GET['p'] ?? 1));
    exit;
}

// ── Handle Delete ────────────────────────────────────────────
if (isset($_GET['delete'])) {
    require_csrf('media.php');
    $id = (int)$_GET['delete'];
    $r  = $conn->query("SELECT file_path FROM media WHERE id=$id");
    if ($r && $row = $r->fetch_assoc()) {
        safe_delete_file(SITE_ROOT . '/' . $row['file_path']);
        $conn->query("DELETE FROM media WHERE id=$id");
        set_flash('success', 'File deleted.');
    }
    header('Location: media.php');
    exit;
}

// ── Filter & Paginate ────────────────────────────────────────
$filter_type = $_GET['type'] ?? '';
$where  = $filter_type ? "WHERE file_type='" . $conn->real_escape_string($filter_type) . "'" : '';
$total  = (int)$conn->query("SELECT COUNT(*) FROM media $where")->fetch_row()[0];
$page   = max(1, (int)($_GET['p'] ?? 1));
$pp     = 20;
$offset = ($page - 1) * $pp;
$pag    = paginate($total, $pp, $page, 'media.php?p=%d' . ($filter_type ? '&type=' . $filter_type : ''));

$items = [];
$res = $conn->query("SELECT * FROM media $where ORDER BY uploaded_at DESC LIMIT $pp OFFSET $offset");
while ($row = $res->fetch_assoc()) $items[] = $row;

// Item being edited
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_item = null;
if ($edit_id) {
    $r = $conn->query("SELECT * FROM media WHERE id=$edit_id");
    $edit_item = $r ? $r->fetch_assoc() : null;
}

require_once 'includes/header.php';
?>

<div class="row g-4">

    <!-- Upload / Edit Form -->
    <div class="col-lg-4">

        <!-- Upload Form -->
        <?php if (!$edit_item): ?>
        <div class="card rounded-3 mb-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-upload me-2 text-primary"></i>Upload New File</h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Images <small class="text-muted">(max 10MB each — select multiple)</small></label>
                        <input type="file" name="media_file[]" class="form-control" accept="image/*" required multiple
                               id="mediaFileInput">
                        <div id="uploadPreviews" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (English)</label>
                        <input type="text" name="title_en" class="form-control" placeholder="Optional title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (አማርኛ)</label>
                        <input type="text" name="title_am" class="form-control" placeholder="አማርኛ ርዕስ">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="general">General</option>
                            <option value="projects">Projects</option>
                            <option value="team">Team</option>
                            <option value="certificates">Certificates</option>
                            <option value="equipment">Equipment</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Upload File
                    </button>
                </form>
            </div>
        </div>

        <?php else: ?>
        <!-- Edit Form -->
        <div class="card rounded-3 mb-3" style="border:2px solid var(--gold)!important;">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-edit me-2 text-primary"></i>Edit Media Info</h6>
            </div>
            <div class="card-body p-4">
                <!-- Preview -->
                <?php
                $esrc = (strpos($edit_item['file_path'], 'http') === 0)
                    ? $edit_item['file_path']
                    : SITE_URL . '/' . $edit_item['file_path'];
                ?>
                <?php if ($edit_item['file_type'] === 'image'): ?>
                <img src="<?= htmlspecialchars($esrc) ?>"
                     style="width:100%;height:140px;object-fit:cover;border-radius:3px;margin-bottom:14px;">
                <?php else: ?>
                <div style="background:var(--navy-deep);border-radius:3px;padding:20px;text-align:center;margin-bottom:14px;">
                    <i class="fas fa-video fa-2x text-white opacity-50"></i>
                    <p class="text-white mb-0 mt-2" style="font-size:.8rem;"><?= htmlspecialchars($edit_item['file_name']) ?></p>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="edit_id" value="<?= $edit_item['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Title (English)</label>
                        <input type="text" name="edit_title_en" class="form-control"
                               value="<?= htmlspecialchars($edit_item['title_en'] ?? '') ?>"
                               placeholder="Optional title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (አማርኛ)</label>
                        <input type="text" name="edit_title_am" class="form-control"
                               value="<?= htmlspecialchars($edit_item['title_am'] ?? '') ?>"
                               placeholder="አማርኛ ርዕስ">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="edit_category" class="form-select">
                            <?php foreach (['general','projects','team','certificates','equipment'] as $cat): ?>
                            <option value="<?= $cat ?>" <?= $edit_item['category'] === $cat ? 'selected' : '' ?>>
                                <?= ucfirst($cat) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                        <a href="media.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Stats -->
        <div class="card rounded-3">
            <div class="card-body p-3">
                <?php
                $img_count = (int)$conn->query("SELECT COUNT(*) FROM media WHERE file_type='image'")->fetch_row()[0];
                ?>
                <div class="d-flex justify-content-around text-center">
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:var(--gold);"><?= $img_count ?></div>
                        <small class="text-muted">Images</small>
                    </div>
                    <div style="border-left:1px solid var(--border);"></div>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;color:var(--gold);"><?= $total ?></div>
                        <small class="text-muted">Total</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Grid -->
    <div class="col-lg-8">
        <div class="card rounded-3">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
                <h6 class="fw-bold mb-0">Media Files (<?= $total ?>)</h6>
                <div class="d-flex gap-2">
                    <a href="media.php" class="btn btn-sm <?= !$filter_type ? 'btn-primary' : 'btn-outline-secondary' ?>">All</a>
                    <a href="media.php?type=image" class="btn btn-sm <?= $filter_type==='image' ? 'btn-primary' : 'btn-outline-secondary' ?>">Images</a>
                </div>
            </div>
            <div class="card-body p-3">
                <div class="row g-3">
                    <?php foreach ($items as $m):
                        $msrc = (strpos($m['file_path'], 'http') === 0)
                            ? $m['file_path']
                            : SITE_URL . '/' . $m['file_path'];
                        $is_editing = ($edit_id === (int)$m['id']);
                    ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="media-item border rounded-2 overflow-hidden position-relative"
                             style="aspect-ratio:1;background:var(--bg-alt);<?= $is_editing ? 'outline:3px solid var(--gold);' : '' ?>">
                            <?php if ($m['file_type'] === 'image'): ?>
                                <img src="<?= htmlspecialchars($msrc) ?>"
                                     class="w-100 h-100" style="object-fit:cover;"
                                     alt="<?= htmlspecialchars($m['title_en'] ?? '') ?>">
                            <?php else: ?>
                                <video class="w-100 h-100" style="object-fit:cover;" muted>
                                    <source src="<?= htmlspecialchars($msrc) ?>">
                                </video>
                                <div class="position-absolute top-50 start-50 translate-middle">
                                    <i class="fas fa-play-circle fa-2x text-white opacity-75"></i>
                                </div>
                            <?php endif; ?>

                            <!-- Overlay -->
                            <div class="position-absolute bottom-0 start-0 end-0 p-2"
                                 style="background:linear-gradient(transparent,rgba(0,0,0,.75));">
                                <small class="text-white d-block" style="font-size:.65rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                    <?= htmlspecialchars($m['title_en'] ?: $m['file_name']) ?>
                                </small>
                                <div class="d-flex gap-1 mt-1">
                                    <a href="media.php?edit=<?= $m['id'] ?><?= $filter_type ? '&type='.$filter_type : '' ?>"
                                       class="btn btn-xs btn-warning" style="font-size:.65rem;padding:1px 5px;"
                                       title="Edit title/category">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= htmlspecialchars($msrc) ?>"
                                       target="_blank" class="btn btn-xs btn-light" style="font-size:.65rem;padding:1px 5px;"
                                       title="View file">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="media.php?delete=<?= $m['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>"
                                       class="btn btn-xs btn-danger btn-delete-confirm" style="font-size:.65rem;padding:1px 5px;"
                                       title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="badge bg-dark position-absolute top-0 end-0 m-1" style="font-size:.6rem;">
                                <?= strtoupper($m['file_type']) ?>
                            </span>
                            <?php if (!empty($m['category']) && $m['category'] !== 'general'): ?>
                            <span class="badge bg-primary position-absolute top-0 start-0 m-1" style="font-size:.6rem;">
                                <?= htmlspecialchars($m['category']) ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-1 mb-0 text-muted" style="font-size:.68rem;">
                            <?= $m['file_size'] ? round($m['file_size']/1024).' KB &bull; ' : '' ?><?= date('M j', strtotime($m['uploaded_at'])) ?>
                        </p>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($items)): ?>
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fas fa-photo-video fa-3x mb-3 opacity-25"></i>
                        <p>No media files yet. Upload your first file.</p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="mt-3"><?= render_pagination($pag) ?></div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

