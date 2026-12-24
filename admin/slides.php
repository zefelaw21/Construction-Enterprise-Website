<?php
$page_title = 'Hero Slides';
require_once 'includes/auth.php';

// Add slide — single image per submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    require_csrf('slides.php');
    $title_en    = $conn->real_escape_string(trim($_POST['title_en'] ?? ''));
    $title_am    = $conn->real_escape_string(trim($_POST['title_am'] ?? ''));
    $subtitle_en = $conn->real_escape_string(trim($_POST['subtitle_en'] ?? ''));
    $subtitle_am = $conn->real_escape_string(trim($_POST['subtitle_am'] ?? ''));
    $btn_en      = $conn->real_escape_string(trim($_POST['btn_text_en'] ?? 'View Projects'));
    $btn_am      = $conn->real_escape_string(trim($_POST['btn_text_am'] ?? 'View Projects'));
    $btn_url     = $conn->real_escape_string(trim($_POST['btn_url'] ?? '/projects.php'));
    $sort        = (int)($_POST['sort_order'] ?? 0);

    if (empty($_FILES['image']['name'])) {
        set_flash('error', 'Please select an image.');
        header('Location: slides.php'); exit;
    }

    $res = upload_file($_FILES['image'], SITE_ROOT . '/uploads/slides/', ALLOWED_IMAGE_TYPES);
    if ($res['success']) {
        $img = $conn->real_escape_string('uploads/slides/' . $res['filename']);
        $conn->query("INSERT INTO slides (image_path,title_en,title_am,subtitle_en,subtitle_am,btn_text_en,btn_text_am,btn_url,sort_order)
                      VALUES ('$img','$title_en','$title_am','$subtitle_en','$subtitle_am','$btn_en','$btn_am','$btn_url',$sort)");
        set_flash('success', 'Slide added.');
    } else {
        set_flash('error', $res['error']);
    }
    header('Location: slides.php'); exit;
}

// Update slide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    require_csrf('slides.php');
    $id          = (int)$_POST['id'];
    $title_en    = $conn->real_escape_string(trim($_POST['title_en'] ?? ''));
    $title_am    = $conn->real_escape_string(trim($_POST['title_am'] ?? ''));
    $subtitle_en = $conn->real_escape_string(trim($_POST['subtitle_en'] ?? ''));
    $subtitle_am = $conn->real_escape_string(trim($_POST['subtitle_am'] ?? ''));
    $btn_en      = $conn->real_escape_string(trim($_POST['btn_text_en'] ?? ''));
    $btn_am      = $conn->real_escape_string(trim($_POST['btn_text_am'] ?? ''));
    $btn_url     = $conn->real_escape_string(trim($_POST['btn_url'] ?? ''));
    $sort        = (int)($_POST['sort_order'] ?? 0);
    $active      = isset($_POST['is_active']) ? 1 : 0;

    $img_sql = '';
    if (!empty($_FILES['image']['name'])) {
        $res = upload_file($_FILES['image'], SITE_ROOT . '/uploads/slides/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            // delete old
            $old = $conn->query("SELECT image_path FROM slides WHERE id=$id")->fetch_row()[0] ?? '';
            if ($old) safe_delete_file(SITE_ROOT . '/' . $old);
            $img = $conn->real_escape_string('uploads/slides/' . $res['filename']);
            $img_sql = ", image_path='$img'";
        } else {
            set_flash('error', $res['error']);
            header('Location: slides.php?edit=' . $id); exit;
        }
    }
    $conn->query("UPDATE slides SET title_en='$title_en',title_am='$title_am',
                  subtitle_en='$subtitle_en',subtitle_am='$subtitle_am',
                  btn_text_en='$btn_en',btn_text_am='$btn_am',btn_url='$btn_url',
                  sort_order=$sort,is_active=$active $img_sql WHERE id=$id");
    set_flash('success', 'Slide updated.');
    header('Location: slides.php'); exit;
}

// Delete
if (isset($_GET['delete'])) {
    require_csrf('slides.php');
    $id = (int)$_GET['delete'];
    $old = $conn->query("SELECT image_path FROM slides WHERE id=$id")->fetch_row()[0] ?? '';
    if ($old) safe_delete_file(SITE_ROOT . '/' . $old);
    $conn->query("DELETE FROM slides WHERE id=$id");
    set_flash('success', 'Slide deleted.');
    header('Location: slides.php'); exit;
}

$slides = [];
$res = $conn->query("SELECT * FROM slides ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $slides[] = $r;

// Edit mode
$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($slides as $sl) if ($sl['id'] == $eid) { $edit = $sl; break; }
}

require_once 'includes/header.php';
?>

<div class="row g-4">
    <!-- Form -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-<?= $edit ? 'edit' : 'plus' ?> me-2 text-primary"></i>
                    <?= $edit ? 'Edit Slide' : 'Add New Slide' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Slide Image(s) <?= $edit ? '(leave blank to keep current)' : '<span class="text-danger">*</span>' ?></label>
                        <?php if ($edit): ?>
                        <input type="file" name="image" class="form-control" accept="image/*" id="slideImgInput">
                        <?php if ($edit['image_path']):
                            $prev = (strpos($edit['image_path'], 'http') === 0) ? $edit['image_path'] : SITE_URL . '/' . $edit['image_path'];
                        ?>
                        <img src="<?= htmlspecialchars($prev) ?>" id="slidePreview" class="img-preview mt-2" style="display:block;">
                        <?php else: ?>
                        <img id="slidePreview" src="" class="img-preview mt-2" style="display:none;">
                        <?php endif; ?>
                        <?php else: ?>
                        <input type="file" name="image" class="form-control" accept="image/*"
                               id="slideImgInput" required data-preview="slidePreview">
                        <img id="slidePreview" src="" class="img-preview mt-2" style="display:none;">
                        <small class="text-muted">To add multiple slides, add them one at a time.</small>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (English)</label>
                        <input type="text" name="title_en" class="form-control" value="<?= htmlspecialchars($edit['title_en'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (አማርኛ)</label>
                        <input type="text" name="title_am" class="form-control" value="<?= htmlspecialchars($edit['title_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle (English)</label>
                        <textarea name="subtitle_en" class="form-control" rows="2"><?= htmlspecialchars($edit['subtitle_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle (አማርኛ)</label>
                        <textarea name="subtitle_am" class="form-control" rows="2"><?= htmlspecialchars($edit['subtitle_am'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Button Text (EN)</label>
                            <input type="text" name="btn_text_en" class="form-control" value="<?= htmlspecialchars($edit['btn_text_en'] ?? 'View Projects') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Button Text (AM)</label>
                            <input type="text" name="btn_text_am" class="form-control" value="<?= htmlspecialchars($edit['btn_text_am'] ?? 'ፕሮጀክቶችን ይመልከቱ') ?>">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-8">
                            <label class="form-label">Button URL</label>
                            <input type="text" name="btn_url" class="form-control" value="<?= htmlspecialchars($edit['btn_url'] ?? '/projects.php') ?>">
                        </div>
                        <div class="col-4">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order'] ?? 0 ?>">
                        </div>
                    </div>
                    <?php if ($edit): ?>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="isActive">Active (visible on site)</label>
                    </div>
                    <?php endif; ?>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-save me-2"></i><?= $edit ? 'Update Slide' : 'Add Slide' ?>
                        </button>
                        <?php if ($edit): ?>
                        <a href="slides.php" class="btn btn-outline-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Slides List -->
    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">All Slides (<?= count($slides) ?>)</h6></div>
            <?php foreach ($slides as $sl): ?>
            <div class="d-flex align-items-center gap-3 p-3 border-bottom hover-bg">
                <img src="<?php
                    $thumb = $sl['image_path'];
                    if (!$thumb) echo 'https://placehold.co/120x70?text=No+Image';
                    elseif (strpos($thumb, 'http') === 0) echo htmlspecialchars($thumb);
                    else echo SITE_URL . '/' . htmlspecialchars($thumb);
                ?>" style="width:120px;height:70px;object-fit:cover;border-radius:3px;flex-shrink:0;">
                <div class="flex-grow-1 min-w-0">
                    <p class="fw-semibold mb-0 text-truncate"><?= htmlspecialchars($sl['title_en']) ?></p>
                    <small class="text-muted d-block text-truncate"><?= htmlspecialchars($sl['title_am']) ?></small>
                    <div class="d-flex gap-2 mt-1 align-items-center">
                        <span class="badge <?= $sl['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                            <?= $sl['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                        <small class="text-muted">Order: <?= $sl['sort_order'] ?></small>
                    </div>
                </div>
                <div class="d-flex flex-column gap-1">
                    <a href="slides.php?edit=<?= $sl['id'] ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="slides.php?delete=<?= $sl['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($slides)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-images fa-3x mb-3 opacity-25"></i><p>No slides yet.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

