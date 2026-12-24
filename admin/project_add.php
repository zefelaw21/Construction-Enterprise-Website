<?php
$page_title = 'Add New Project';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('project_add.php');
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

    // Cover image
    $cover = '';
    if (!empty($_FILES['cover_image']['name'])) {
        $res = upload_file($_FILES['cover_image'], SITE_ROOT.'/uploads/projects/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) $cover = 'uploads/projects/' . $res['filename'];
        else { set_flash('error', $res['error']); header('Location: project_add.php'); exit; }
    }
    $cover_sql = $conn->real_escape_string($cover);

    $conn->query("INSERT INTO projects
        (title_en,title_am,description_en,description_am,category,status,
         client_en,client_am,location_en,location_am,gps_lat,gps_lng,
         start_date,end_date,cover_image,testimonial_en,testimonial_am,
         testimonial_author_en,testimonial_author_am,is_featured,sort_order)
        VALUES
        ('$title_en','$title_am','$desc_en','$desc_am','$category','$status',
         '$client_en','$client_am','$loc_en','$loc_am',$gps_lat,$gps_lng,
         $start_date,$end_date,'$cover_sql','$test_en','$test_am',
         '$tauth_en','$tauth_am',$featured,$sort)");

    $project_id = $conn->insert_id;

    // Additional images
    if (!empty($_FILES['extra_images']['name'][0])) {
        $files = $_FILES['extra_images'];
        $count = count($files['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            $single = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
            $res = upload_file($single, SITE_ROOT.'/uploads/projects/', ALLOWED_IMAGE_TYPES);
            if ($res['success']) {
                $ipath = $conn->real_escape_string('uploads/projects/' . $res['filename']);
                $conn->query("INSERT INTO project_images (project_id,image_path,sort_order) VALUES ($project_id,'$ipath',$i)");
            }
        }
    }

    set_flash('success', 'Project added successfully!');
    header('Location: project_edit.php?id=' . $project_id);
    exit;
}

require_once 'includes/header.php';
?>

<div class="row justify-content-center">
<div class="col-xl-10">
<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>

    <!-- Basic Info -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-info-circle me-2 text-primary"></i>Project Information</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Project Title (English) <span class="text-danger">*</span></label>
                    <input type="text" name="title_en" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Project Title (አማርኛ)</label>
                    <input type="text" name="title_am" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description (English)</label>
                    <textarea name="description_en" class="form-control" rows="4"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Description (አማርኛ)</label>
                    <textarea name="description_am" class="form-control" rows="4"></textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="road">Road</option>
                        <option value="building">Building</option>
                        <option value="earthworks">Earthworks</option>
                        <option value="drainage">Drainage</option>
                        <option value="asphalt">Asphalt</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="completed">Completed</option>
                        <option value="ongoing">Ongoing</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client (English)</label>
                    <input type="text" name="client_en" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client (አማርኛ)</label>
                    <input type="text" name="client_am" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Location & GPS -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-map-marker-alt me-2 text-danger"></i>Location & GPS</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Location (English)</label>
                    <input type="text" name="location_en" class="form-control" placeholder="e.g. Debre Markos, East Gojjam">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location (አማርኛ)</label>
                    <input type="text" name="location_am" class="form-control" placeholder="ደብረ ማርቆስ፣ ምስራቅ ጎጃም">
                </div>
                <div class="col-md-3">
                    <label class="form-label">GPS Latitude</label>
                    <input type="text" name="gps_lat" id="gpsLat" class="form-control" placeholder="10.3333">
                </div>
                <div class="col-md-3">
                    <label class="form-label">GPS Longitude</label>
                    <input type="text" name="gps_lng" id="gpsLng" class="form-control" placeholder="37.7333">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="button" class="btn btn-outline-secondary" id="detectGps">
                        <i class="fas fa-crosshairs me-2"></i>Use My Current Location
                    </button>
                </div>
                <div class="col-12">
                    <div id="miniMap" style="height:220px;border-radius:4px;border:1px solid var(--border);overflow:hidden;display:none;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Images -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-images me-2 text-success"></i>Project Images</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Cover Image <span class="text-danger">*</span></label>
                    <input type="file" name="cover_image" class="form-control" accept="image/*" data-preview="coverPreview" required>
                    <img id="coverPreview" src="" class="img-preview mt-2 w-100" style="display:none;max-height:180px;object-fit:cover;border-radius:3px;">
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-semibold">Additional Images <small class="text-muted fw-normal">(select multiple)</small></label>
                    <input type="file" name="extra_images[]" class="form-control" accept="image/*" multiple id="extraImages">
                    <div id="extraPreviews" class="d-flex flex-wrap gap-2 mt-2"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-quote-left me-2 text-info"></i>Client Testimonial (Optional)</h6></div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Testimonial (English)</label>
                    <textarea name="testimonial_en" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Testimonial (አማርኛ)</label>
                    <textarea name="testimonial_am" class="form-control" rows="3"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client Name (English)</label>
                    <input type="text" name="testimonial_author_en" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Client Name (አማርኛ)</label>
                    <input type="text" name="testimonial_author_am" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- Options -->
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="isFeatured">
                        <label class="form-check-label" for="isFeatured">
                            <i class="fas fa-star text-warning me-1"></i>Featured on Homepage
                        </label>
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <div class="col-md-7 text-end">
                    <a href="projects.php" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-save me-2"></i>Save Project
                    </button>
                </div>
            </div>
        </div>
    </div>

</form>
</div>
</div>

<?php
$extra_scripts = <<<HTML
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
var map, marker;

function initMap(lat, lng) {
    document.getElementById('miniMap').style.display = 'block';
    if (!map) {
        map = L.map('miniMap').setView([lat, lng], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);
    } else {
        map.setView([lat, lng], 13);
    }
    if (marker) marker.remove();
    marker = L.marker([lat, lng], {draggable: true}).addTo(map);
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

document.getElementById('detectGps').addEventListener('click', function() {
    if (navigator.geolocation) {
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Detecting...';
        var btn = this;
        navigator.geolocation.getCurrentPosition(function(pos) {
            var lat = pos.coords.latitude, lng = pos.coords.longitude;
            document.getElementById('gpsLat').value = lat.toFixed(7);
            document.getElementById('gpsLng').value = lng.toFixed(7);
            initMap(lat, lng);
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Location Set';
        }, function() {
            btn.innerHTML = '<i class="fas fa-crosshairs me-2"></i>Use My Current Location';
            alert('Could not get location. Please enter coordinates manually.');
        });
    }
});

['gpsLat','gpsLng'].forEach(function(id) {
    document.getElementById(id).addEventListener('change', function() {
        var lat = parseFloat(document.getElementById('gpsLat').value);
        var lng = parseFloat(document.getElementById('gpsLng').value);
        if (!isNaN(lat) && !isNaN(lng)) initMap(lat, lng);
    });
});

// Extra image previews
document.getElementById('extraImages').addEventListener('change', function() {
    var container = document.getElementById('extraPreviews');
    container.innerHTML = '';
    Array.from(this.files).forEach(function(file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:80px;height:60px;object-fit:cover;border-radius:6px;border:2px solid var(--border);';
            container.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
});
</script>
HTML;
require_once 'includes/footer.php';
?>

