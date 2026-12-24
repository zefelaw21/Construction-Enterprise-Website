<?php
$page_title = 'Edit Project';
require_once 'includes/auth.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: projects.php'); exit; }

$project = $conn->query("SELECT * FROM projects WHERE id=$id")->fetch_assoc();
if (!$project) { set_flash('error','Project not found.'); header('Location: projects.php'); exit; }

// Handle image delete
if (isset($_GET['del_img'])) {
    require_csrf("project_edit.php?id=$id");
    $img_id = (int)$_GET['del_img'];
    $r = $conn->query("SELECT image_path FROM project_images WHERE id=$img_id AND project_id=$id");
    if ($r && $row = $r->fetch_assoc()) {
        safe_delete_file(SITE_ROOT.'/'.$row['image_path']);
        $conn->query("DELETE FROM project_images WHERE id=$img_id");
        set_flash('success','Image removed.');
    }
    header("Location: project_edit.php?id=$id"); exit;
}

// Save edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'edit') {
    require_csrf("project_edit.php?id=$id");
    $title_en   = $conn->real_escape_string(clean($_POST['title_en'] ?? ''));
    $title_am   = $conn->real_escape_string(clean($_POST['title_am'] ?? ''));
    $desc_en    = $conn->real_escape_string($_POST['description_en'] ?? '');
    $desc_am    = $conn->real_escape_string($_POST['description_am'] ?? '');
    $category   = $conn->real_escape_string($_POST['category'] ?? 'other');
    $status     = $conn->real_escape_string($_POST['status'] ?? 'completed');
    $client_en  = $conn->real_escape_string(clean($_POST['client_en'] ?? ''));
    $client_am  = $conn->real_escape_string(clean($_POST['client_am'] ?? ''));
    $loc_en     = $conn->real_escape_string(clean($_POST['location_en'] ?? ''));
    $loc_am     = $conn->real_escape_string(clean($_POST['location_am'] ?? ''));
    $gps_lat    = !empty($_POST['gps_lat']) ? (float)$_POST['gps_lat'] : 'NULL';
    $gps_lng    = !empty($_POST['gps_lng']) ? (float)$_POST['gps_lng'] : 'NULL';
    $start_date = !empty($_POST['start_date']) ? "'".$conn->real_escape_string($_POST['start_date'])."'" : 'NULL';
    $end_date   = !empty($_POST['end_date'])   ? "'".$conn->real_escape_string($_POST['end_date'])."'"   : 'NULL';
    $test_en    = $conn->real_escape_string($_POST['testimonial_en'] ?? '');
    $test_am    = $conn->real_escape_string($_POST['testimonial_am'] ?? '');
    $tauth_en   = $conn->real_escape_string(clean($_POST['testimonial_author_en'] ?? ''));
    $tauth_am   = $conn->real_escape_string(clean($_POST['testimonial_author_am'] ?? ''));
    $featured   = isset($_POST['is_featured']) ? 1 : 0;
    $sort       = (int)($_POST['sort_order'] ?? 0);

    $cover_sql = '';
    if (!empty($_FILES['cover_image']['name'])) {
        $res = upload_file($_FILES['cover_image'], SITE_ROOT.'/uploads/projects/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($project['cover_image']) safe_delete_file(SITE_ROOT.'/'.$project['cover_image']);
            $c = $conn->real_escape_string('uploads/projects/'.$res['filename']);
            $cover_sql = ", cover_image='$c'";
        } else {
            set_flash('error', $res['error']);
            header("Location: project_edit.php?id=$id"); exit;
        }
    }

    $conn->query("UPDATE projects SET
        title_en='$title_en',title_am='$title_am',
        description_en='$desc_en',description_am='$desc_am',
        category='$category',status='$status',
        client_en='$client_en',client_am='$client_am',
        location_en='$loc_en',location_am='$loc_am',
        gps_lat=$gps_lat,gps_lng=$gps_lng,
        start_date=$start_date,end_date=$end_date,
        testimonial_en='$test_en',testimonial_am='$test_am',
        testimonial_author_en='$tauth_en',testimonial_author_am='$tauth_am',
        is_featured=$featured,sort_order=$sort
        $cover_sql
        WHERE id=$id");

    // Additional images
    if (!empty($_FILES['extra_images']['name'][0])) {
        $files = $_FILES['extra_images'];
        $cnt   = count($files['name']);
        for ($i = 0; $i < $cnt; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            $single = ['name'=>$files['name'][$i],'type'=>$files['type'][$i],
                       'tmp_name'=>$files['tmp_name'][$i],'error'=>$files['error'][$i],'size'=>$files['size'][$i]];
            $res = upload_file($single, SITE_ROOT.'/uploads/projects/', ALLOWED_IMAGE_TYPES);
            if ($res['success']) {
                $ipath = $conn->real_escape_string('uploads/projects/'.$res['filename']);
                $conn->query("INSERT INTO project_images (project_id,image_path,sort_order) VALUES ($id,'$ipath',$i)");
            }
        }
    }

    set_flash('success','Project updated.');
    header("Location: project_edit.php?id=$id"); exit;
}

// Fetch extra images
$extra_images = [];
$ei = $conn->query("SELECT * FROM project_images WHERE project_id=$id ORDER BY sort_order,id");
while ($r = $ei->fetch_assoc()) $extra_images[] = $r;

require_once 'includes/header.php';
$p = $project;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="projects.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to Projects</a>
    <a href="projects.php?delete=<?= $id ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-outline-danger btn-sm btn-delete-confirm">
        <i class="fas fa-trash me-1"></i>Delete Project
    </a>
</div>

<div class="row justify-content-center">
<div class="col-xl-10">
<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>
<input type="hidden" name="action" value="edit">

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-edit me-2 text-primary"></i>Edit Project</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title (English) *</label>
                    <input type="text" name="title_en" class="form-control" value="<?= htmlspecialchars($p['title_en']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Title (አማርኛ)</label>
                    <input type="text" name="title_am" class="form-control" value="<?= htmlspecialchars($p['title_am']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description (English)</label>
                    <textarea name="description_en" class="form-control" rows="4"><?= htmlspecialchars($p['description_en'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description (አማርኛ)</label>
                    <textarea name="description_am" class="form-control" rows="4"><?= htmlspecialchars($p['description_am'] ?? '') ?></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <?php foreach(['road','building','earthworks','drainage','asphalt','other'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= $p['category']===$cat?'selected':'' ?>><?= ucfirst($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="completed" <?= $p['status']==='completed'?'selected':'' ?>>Completed</option>
                        <option value="ongoing"   <?= $p['status']==='ongoing'?'selected':'' ?>>Ongoing</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $p['start_date'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?= $p['end_date'] ?? '' ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client (English)</label>
                    <input type="text" name="client_en" class="form-control" value="<?= htmlspecialchars($p['client_en'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client (አማርኛ)</label>
                    <input type="text" name="client_am" class="form-control" value="<?= htmlspecialchars($p['client_am'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location (English)</label>
                    <input type="text" name="location_en" class="form-control" value="<?= htmlspecialchars($p['location_en'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location (አማርኛ)</label>
                    <input type="text" name="location_am" class="form-control" value="<?= htmlspecialchars($p['location_am'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">GPS Latitude</label>
                    <input type="text" name="gps_lat" id="gpsLat" class="form-control" value="<?= $p['gps_lat'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">GPS Longitude</label>
                    <input type="text" name="gps_lng" id="gpsLng" class="form-control" value="<?= $p['gps_lng'] ?? '' ?>">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary" id="detectGps">
                        <i class="fas fa-crosshairs me-2"></i>Use My Location
                    </button>
                </div>
                <?php if ($p['gps_lat'] && $p['gps_lng']): ?>
                <div class="col-12">
                    <div id="miniMap" style="height:220px;border-radius:4px;border:1px solid var(--border);overflow:hidden;"></div>
                </div>
                <?php else: ?>
                <div class="col-12"><div id="miniMap" style="height:220px;border-radius:4px;border:1px solid var(--border);overflow:hidden;display:none;"></div></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Images -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-images me-2 text-success"></i>Project Images</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cover Image</label>
                    <?php if ($p['cover_image']): ?>
                    <img src="<?= SITE_URL.'/'.htmlspecialchars($p['cover_image']) ?>" id="coverPreview"
                         class="w-100 mb-2" style="max-height:160px;object-fit:cover;border-radius:3px;display:block;">
                    <?php else: ?>
                    <img id="coverPreview" src="" class="w-100 mb-2" style="display:none;max-height:160px;object-fit:cover;border-radius:3px;">
                    <?php endif; ?>
                    <input type="file" name="cover_image" class="form-control" accept="image/*" data-preview="coverPreview">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Add More Images</label>
                    <input type="file" name="extra_images[]" class="form-control mb-2" accept="image/*" multiple id="extraImages">
                    <div id="extraPreviews" class="d-flex flex-wrap gap-2"></div>
                </div>
            </div>

            <?php if (!empty($extra_images)): ?>
            <hr>
            <label class="form-label fw-semibold">Current Gallery (<?= count($extra_images) ?> images)</label>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($extra_images as $img): ?>
                <div class="position-relative">
                    <img src="<?= SITE_URL.'/'.htmlspecialchars($img['image_path']) ?>"
                         style="width:100px;height:75px;object-fit:cover;border-radius:6px;border:2px solid var(--border);">
                    <a href="project_edit.php?id=<?= $id ?>&amp;del_img=<?= $img['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>"
                       class="position-absolute top-0 end-0 btn btn-danger btn-sm btn-delete-confirm"
                       style="width:20px;height:20px;padding:0;font-size:.65rem;border-radius:50%;display:flex;align-items:center;justify-content:center;transform:translate(30%,-30%)">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Testimonial -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-quote-left me-2 text-info"></i>Client Testimonial</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Testimonial (English)</label>
                    <textarea name="testimonial_en" class="form-control" rows="3"><?= htmlspecialchars($p['testimonial_en'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Testimonial (አማርኛ)</label>
                    <textarea name="testimonial_am" class="form-control" rows="3"><?= htmlspecialchars($p['testimonial_am'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Author (English)</label>
                    <input type="text" name="testimonial_author_en" class="form-control" value="<?= htmlspecialchars($p['testimonial_author_en'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Author (አማርኛ)</label>
                    <input type="text" name="testimonial_author_am" class="form-control" value="<?= htmlspecialchars($p['testimonial_author_am'] ?? '') ?>">
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured" <?= $p['is_featured']?'checked':'' ?>>
                        <label class="form-check-label" for="isFeatured"><i class="fas fa-star text-warning me-1"></i>Featured</label>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $p['sort_order'] ?>">
                </div>
                <div class="col-md-7 text-end">
                    <a href="projects.php" class="btn btn-outline-secondary me-2">Back</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5"><i class="fas fa-save me-2"></i>Update Project</button>
                </div>
            </div>
        </div>
    </div>

</form>
</div>
</div>

<?php
$lat = $p['gps_lat'] ? (float)$p['gps_lat'] : 10.3333;
$lng = $p['gps_lng'] ? (float)$p['gps_lng'] : 37.7333;
$showMap = $p['gps_lat'] ? 'true' : 'false';
$extra_scripts = <<<HTML
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var map, marker;
var initialLat = $lat, initialLng = $lng, showMap = $showMap;

function initMap(lat, lng) {
    document.getElementById('miniMap').style.display = 'block';
    if (!map) {
        map = L.map('miniMap').setView([lat,lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    } else { map.setView([lat,lng], 13); }
    if (marker) marker.remove();
    marker = L.marker([lat,lng],{draggable:true}).addTo(map);
    marker.on('dragend', function(e) {
        var p = e.target.getLatLng();
        document.getElementById('gpsLat').value = p.lat.toFixed(7);
        document.getElementById('gpsLng').value = p.lng.toFixed(7);
    });
    map.off('click').on('click', function(e) {
        document.getElementById('gpsLat').value = e.latlng.lat.toFixed(7);
        document.getElementById('gpsLng').value = e.latlng.lng.toFixed(7);
        initMap(e.latlng.lat, e.latlng.lng);
    });
}
if (showMap) initMap(initialLat, initialLng);
document.getElementById('detectGps').addEventListener('click', function() {
    if (!navigator.geolocation) return;
    var btn = this;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Detecting...';
    navigator.geolocation.getCurrentPosition(function(pos) {
        var lat=pos.coords.latitude, lng=pos.coords.longitude;
        document.getElementById('gpsLat').value = lat.toFixed(7);
        document.getElementById('gpsLng').value = lng.toFixed(7);
        initMap(lat,lng);
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Location Set';
    });
});
['gpsLat','gpsLng'].forEach(function(id) {
    document.getElementById(id).addEventListener('change', function() {
        var lat=parseFloat(document.getElementById('gpsLat').value);
        var lng=parseFloat(document.getElementById('gpsLng').value);
        if (!isNaN(lat) && !isNaN(lng)) initMap(lat,lng);
    });
});
document.getElementById('extraImages').addEventListener('change', function() {
    var c = document.getElementById('extraPreviews'); c.innerHTML='';
    Array.from(this.files).forEach(function(f) {
        var r=new FileReader(); r.onload=function(e){
            var img=document.createElement('img');
            img.src=e.target.result;
            img.style.cssText='width:80px;height:60px;object-fit:cover;border-radius:6px;border:2px solid var(--border);';
            c.appendChild(img);
        }; r.readAsDataURL(f);
    });
});
</script>
HTML;
require_once 'includes/footer.php';
?>

