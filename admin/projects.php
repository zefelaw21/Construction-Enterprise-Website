<?php
$page_title = 'Projects';
require_once 'includes/auth.php';

// Delete project
if (isset($_GET['delete'])) {
    require_csrf('projects.php');
    $id = (int)$_GET['delete'];
    // Delete all project images from disk
    $imgs = $conn->query("SELECT image_path FROM project_images WHERE project_id=$id");
    while ($imgs && $img = $imgs->fetch_assoc()) safe_delete_file(SITE_ROOT . '/' . $img['image_path']);
    // Delete cover
    $row = $conn->query("SELECT cover_image FROM projects WHERE id=$id")->fetch_assoc();
    if ($row && $row['cover_image']) safe_delete_file(SITE_ROOT . '/' . $row['cover_image']);
    $conn->query("DELETE FROM projects WHERE id=$id");
    set_flash('success', 'Project deleted.');
    header('Location: projects.php'); exit;
}

// Toggle featured
if (isset($_GET['toggle_featured'])) {
    require_csrf('projects.php');
    $id = (int)$_GET['toggle_featured'];
    $conn->query("UPDATE projects SET is_featured = 1 - is_featured WHERE id=$id");
    header('Location: projects.php'); exit;
}

$filter   = $_GET['status'] ?? '';
$where    = $filter ? "WHERE status='" . $conn->real_escape_string($filter) . "'" : '';
$total    = (int)$conn->query("SELECT COUNT(*) FROM projects $where")->fetch_row()[0];
$page     = max(1,(int)($_GET['p'] ?? 1));
$pp       = 15;
$offset   = ($page-1)*$pp;
$pag      = paginate($total,$pp,$page,'projects.php?p=%d'.($filter?"&status=$filter":''));

$projects = [];
$res = $conn->query("SELECT * FROM projects $where ORDER BY created_at DESC LIMIT $pp OFFSET $offset");
while ($r = $res->fetch_assoc()) $projects[] = $r;

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2">
        <a href="projects.php" class="btn btn-sm <?= !$filter?'btn-primary':'btn-outline-secondary' ?>">All (<?= $total ?>)</a>
        <a href="projects.php?status=ongoing" class="btn btn-sm <?= $filter==='ongoing'?'btn-primary':'btn-outline-secondary' ?>">Ongoing</a>
        <a href="projects.php?status=completed" class="btn btn-sm <?= $filter==='completed'?'btn-primary':'btn-outline-secondary' ?>">Completed</a>
    </div>
    <a href="project_add.php" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Add New Project
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:80px">Cover</th>
                    <th>Project Name</th>
                    <th>Category</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Images</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($projects as $p):
                $img_count = (int)$conn->query("SELECT COUNT(*) FROM project_images WHERE project_id={$p['id']}")->fetch_row()[0];
            ?>
            <tr>
                <td>
                    <?php if ($p['cover_image']): ?>
                    <img src="<?= SITE_URL.'/'.htmlspecialchars($p['cover_image']) ?>"
                         style="width:70px;height:50px;object-fit:cover;border-radius:6px;">
                    <?php else: ?>
                    <div style="width:70px;height:50px;background:#f0f2f5;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-image text-muted"></i>
                    </div>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="fw-semibold" style="font-size:.875rem;max-width:220px"><?= htmlspecialchars($p['title_en']) ?></div>
                    <small class="text-muted"><?= htmlspecialchars(substr($p['title_am'],0,40)) ?></small>
                </td>
                <td><span class="badge bg-secondary"><?= ucfirst($p['category']) ?></span></td>
                <td style="font-size:.8rem;max-width:140px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    <?= htmlspecialchars($p['location_en'] ?? '') ?>
                    <?php if ($p['gps_lat']): ?>
                    <br><small class="text-muted"><i class="fas fa-map-marker-alt"></i> GPS</small>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="badge <?= $p['status']==='ongoing'?'badge-ongoing':'badge-completed' ?>">
                        <?= ucfirst($p['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="projects.php?toggle_featured=<?= $p['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>"
                       class="btn btn-xs btn-sm <?= $p['is_featured']?'btn-warning':'btn-outline-secondary' ?>"
                       style="font-size:.75rem;padding:2px 8px" title="Toggle featured">
                        <i class="fas fa-star"></i>
                    </a>
                </td>
                <td>
                    <span class="badge bg-info"><?= $img_count ?> imgs</span>
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="project_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="projects.php?delete=<?= $p['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($projects)): ?>
            <tr><td colspan="8" class="text-center py-5 text-muted">
                <i class="fas fa-project-diagram fa-3x mb-3 opacity-25 d-block"></i>
                No projects yet. <a href="project_add.php">Add your first project</a>.
            </td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= render_pagination($pag) ?></div>

<?php require_once 'includes/footer.php'; ?>

