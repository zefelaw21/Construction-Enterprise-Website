<?php
$page_title = 'Services';
require_once 'includes/auth.php';

// Save (add or edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('services.php');
    $action      = $_POST['action'] ?? 'add';
    $id          = (int)($_POST['id'] ?? 0);
    $title_en    = $conn->real_escape_string(clean($_POST['title_en'] ?? ''));
    $title_am    = $conn->real_escape_string(clean($_POST['title_am'] ?? ''));
    $desc_en     = $conn->real_escape_string(clean($_POST['description_en'] ?? ''));
    $desc_am     = $conn->real_escape_string(clean($_POST['description_am'] ?? ''));
    $icon        = $conn->real_escape_string(clean($_POST['icon'] ?? 'fas fa-cogs'));
    $sort        = (int)($_POST['sort_order'] ?? 0);
    $active      = isset($_POST['is_active']) ? 1 : 0;

    // First uploaded image becomes the cover (image_path)
    $img_path = '';
    $all_files = $_FILES['images'] ?? [];
    $file_count = is_array($all_files['name'] ?? null) ? count($all_files['name']) : 0;

    // Collect valid uploaded files
    $valid_files = [];
    for ($i = 0; $i < $file_count; $i++) {
        if (($all_files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
        $valid_files[] = [
            'name'     => $all_files['name'][$i],
            'type'     => $all_files['type'][$i],
            'tmp_name' => $all_files['tmp_name'][$i],
            'error'    => $all_files['error'][$i],
            'size'     => $all_files['size'][$i],
        ];
    }

    // Upload first as cover
    $uploaded_paths = [];
    $upload_errors  = [];
    foreach ($valid_files as $single) {
        $res = upload_file($single, SITE_ROOT . '/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            $uploaded_paths[] = 'uploads/media/' . $res['filename'];
        } else {
            $upload_errors[] = $res['error'];
        }
    }
    if (!empty($uploaded_paths)) $img_path = $uploaded_paths[0];

    // Also handle legacy single image field
    if (!$img_path && !empty($_FILES['image']['name'])) {
        $res = upload_file($_FILES['image'], SITE_ROOT . '/uploads/media/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) $img_path = 'uploads/media/' . $res['filename'];
        else $upload_errors[] = $res['error'];
    }
    if (!empty($upload_errors)) {
        set_flash('error', implode(' | ', $upload_errors));
        header('Location: services.php' . ($id ? "?edit=$id" : '')); exit;
    }

    $img = $conn->real_escape_string($img_path);

    if ($action === 'add') {
        $conn->query("INSERT INTO services (title_en,title_am,description_en,description_am,icon,image_path,sort_order,is_active)
                      VALUES ('$title_en','$title_am','$desc_en','$desc_am','$icon','$img',$sort,$active)");
        $svc_id = $conn->insert_id;
    } else {
        $img_sql = $img_path ? ", image_path='$img'" : '';
        $conn->query("UPDATE services SET title_en='$title_en',title_am='$title_am',
                      description_en='$desc_en',description_am='$desc_am',
                      icon='$icon',sort_order=$sort,is_active=$active $img_sql WHERE id=$id");
        $svc_id = $id;
    }

    // Save extra images (2nd image onwards) into media table tagged to this service
    if ($svc_id && count($uploaded_paths) > 1) {
        for ($i = 1; $i < count($uploaded_paths); $i++) {
            $fpath = $conn->real_escape_string($uploaded_paths[$i]);
            $fname = basename($uploaded_paths[$i]);
            $tag   = $conn->real_escape_string('service_' . $svc_id);
            $ten   = $conn->real_escape_string($title_en . ' — image ' . ($i + 1));
            $conn->query("INSERT INTO media (file_name,file_path,file_type,file_size,title_en,title_am,category)
                          VALUES ('$fname','$fpath','image',0,'$ten','$ten','$tag')");
        }
    }

    set_flash('success', $action === 'add' ? 'Service added.' : 'Service updated.');
    header('Location: services.php'); exit;
}

// Delete image from service gallery
if (isset($_GET['del_svc_img'])) {
    require_csrf('services.php');
    $img_id = (int)$_GET['del_svc_img'];
    $svc_id = (int)($_GET['svc'] ?? 0);
    $r = $conn->query("SELECT file_path FROM media WHERE id=$img_id");
    if ($r && $row = $r->fetch_assoc()) {
        safe_delete_file(SITE_ROOT.'/'.$row['file_path']);
        $conn->query("DELETE FROM media WHERE id=$img_id");
        set_flash('success','Image removed.');
    }
    header("Location: services.php?edit=$svc_id"); exit;
}

if (isset($_GET['delete'])) {
    require_csrf('services.php');
    $del_id = (int)$_GET['delete'];
    $r_svc = $conn->query("SELECT image_path FROM services WHERE id=$del_id")->fetch_assoc();
    if ($r_svc && !empty($r_svc['image_path']) && strpos($r_svc['image_path'], 'http') === false) {
        safe_delete_file(SITE_ROOT . '/' . $r_svc['image_path']);
    }
    $sg_del = $conn->query("SELECT id, file_path FROM media WHERE category='service_{$del_id}'");
    while ($sg_del && $srow = $sg_del->fetch_assoc()) {
        safe_delete_file(SITE_ROOT . '/' . $srow['file_path']);
        $conn->query("DELETE FROM media WHERE id=" . (int)$srow['id']);
    }
    $conn->query("DELETE FROM services WHERE id=$del_id");
    set_flash('success', 'Service deleted.');
    header('Location: services.php'); exit;
}

$services = [];
$res = $conn->query("SELECT * FROM services ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $services[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($services as $sv) if ($sv['id'] == $eid) { $edit = $sv; break; }
}

require_once 'includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-<?= $edit ? 'edit' : 'plus' ?> me-2 text-primary"></i><?= $edit ? 'Edit Service' : 'Add Service' ?></h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Title (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" class="form-control" value="<?= htmlspecialchars($edit['title_en'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title (አማርኛ)</label>
                        <input type="text" name="title_am" class="form-control" value="<?= htmlspecialchars($edit['title_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (English)</label>
                        <textarea name="description_en" class="form-control" rows="4"><?= htmlspecialchars($edit['description_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (አማርኛ)</label>
                        <textarea name="description_am" class="form-control" rows="4"><?= htmlspecialchars($edit['description_am'] ?? '') ?></textarea>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label">FontAwesome Icon</label>
                            <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($edit['icon'] ?? 'fas fa-cogs') ?>">
                        </div>
                        <div class="col-3">
                            <label class="form-label">Order</label>
                            <input type="number" name="sort_order" class="form-control" value="<?= $edit['sort_order'] ?? 0 ?>">
                        </div>
                        <div class="col-2 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label small">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Service Images <small class="text-muted">(select multiple — first becomes cover)</small></label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple id="svcImages">
                        <div id="svcPreviews" class="d-flex flex-wrap gap-2 mt-2"></div>
                        <?php
                        // Show current cover
                        if ($edit && $edit['image_path']): ?>
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">Current cover:</small>
                            <img src="<?= SITE_URL . '/' . htmlspecialchars($edit['image_path']) ?>"
                                 style="height:70px;border-radius:3px;border:2px solid var(--gold);">
                        </div>
                        <?php endif; ?>
                        <?php
                        // Show current extra images
                        if ($edit) {
                            $svc_gallery = [];
                            $sg = $conn->query("SELECT * FROM media WHERE category='service_{$edit['id']}' ORDER BY uploaded_at ASC");
                            while ($sg && $sgr = $sg->fetch_assoc()) $svc_gallery[] = $sgr;
                            if (!empty($svc_gallery)):
                        ?>
                        <div class="mt-3">
                            <small class="text-muted d-block mb-1">Gallery images (<?= count($svc_gallery) ?>):</small>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($svc_gallery as $sgi):
                                    $sgi_src = SITE_URL.'/'.$sgi['file_path'];
                                ?>
                                <div class="position-relative">
                                    <img src="<?= htmlspecialchars($sgi_src) ?>"
                                         style="width:80px;height:60px;object-fit:cover;border-radius:3px;border:2px solid var(--border);">
                                    <a href="services.php?del_svc_img=<?= $sgi['id'] ?>&amp;svc=<?= $edit['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>"
                                       class="position-absolute top-0 end-0 btn btn-danger btn-sm btn-delete-confirm"
                                       style="width:18px;height:18px;padding:0;font-size:.6rem;border-radius:50%;display:flex;align-items:center;justify-content:center;transform:translate(30%,-30%)">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; } ?>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1"><i class="fas fa-save me-2"></i><?= $edit ? 'Update' : 'Add Service' ?></button>
                        <?php if ($edit): ?><a href="services.php" class="btn btn-outline-secondary">Cancel</a><?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">All Services (<?= count($services) ?>)</h6></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Icon</th><th>Title</th><th>Status</th><th>Order</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($services as $sv): ?>
                    <tr>
                        <td><i class="<?= htmlspecialchars($sv['icon']) ?> fa-lg text-primary"></i></td>
                        <td>
                            <div class="fw-semibold" style="font-size:.875rem"><?= htmlspecialchars($sv['title_en']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($sv['title_am']) ?></small>
                        </td>
                        <td><span class="badge <?= $sv['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $sv['is_active'] ? 'Active' : 'Hidden' ?></span></td>
                        <td><?= $sv['sort_order'] ?></td>
                        <td>
                            <a href="services.php?edit=<?= $sv['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <a href="services.php?delete=<?= $sv['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$extra_scripts = '<script>
document.getElementById("svcImages") && document.getElementById("svcImages").addEventListener("change", function() {
    var c = document.getElementById("svcPreviews"); if(!c) return; c.innerHTML="";
    Array.from(this.files).forEach(function(f,i){
        var r=new FileReader(); r.onload=function(e){
            var wrap=document.createElement("div"); wrap.style.cssText="position:relative;display:inline-block;";
            var img=document.createElement("img");
            img.src=e.target.result;
            img.style.cssText="width:80px;height:60px;object-fit:cover;border-radius:3px;border:2px solid '+(i===0?"#F5A623":"var(--border,#D5CABB)")+';";
            if(i===0){var lbl=document.createElement("span");lbl.textContent="Cover";lbl.style.cssText="position:absolute;bottom:2px;left:2px;background:#F5A623;color:#0F1B30;font-size:.55rem;font-weight:800;padding:1px 4px;border-radius:2px;font-family:Barlow Condensed,sans-serif;text-transform:uppercase;";wrap.appendChild(lbl);}
            wrap.appendChild(img); c.appendChild(wrap);
        }; r.readAsDataURL(f);
    });
});
</script>';
require_once 'includes/footer.php';
?>

