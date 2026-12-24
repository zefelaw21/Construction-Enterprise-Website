<?php
$page_title = 'Quick Stats';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('stats.php');
    if (($_POST['action'] ?? '') === 'save_all') {
        foreach ($_POST['stats'] as $id => $data) {
            $id    = (int)$id;
            $len   = $conn->real_escape_string(clean($data['label_en'] ?? ''));
            $lam   = $conn->real_escape_string(clean($data['label_am'] ?? ''));
            $val   = $conn->real_escape_string(clean($data['value'] ?? ''));
            $icon  = $conn->real_escape_string(clean($data['icon'] ?? 'fas fa-chart-bar'));
            $sort  = (int)($data['sort_order'] ?? 0);
            $conn->query("UPDATE stats SET label_en='$len',label_am='$lam',value='$val',icon='$icon',sort_order=$sort WHERE id=$id");
        }
        set_flash('success', 'Stats updated.');
        header('Location: stats.php'); exit;
    }
    if (($_POST['action'] ?? '') === 'add') {
        $len  = $conn->real_escape_string(clean($_POST['label_en'] ?? ''));
        $lam  = $conn->real_escape_string(clean($_POST['label_am'] ?? ''));
        $val  = $conn->real_escape_string(clean($_POST['value'] ?? ''));
        $icon = $conn->real_escape_string(clean($_POST['icon'] ?? 'fas fa-chart-bar'));
        $conn->query("INSERT INTO stats (label_en,label_am,value,icon) VALUES ('$len','$lam','$val','$icon')");
        set_flash('success', 'Stat added.');
        header('Location: stats.php'); exit;
    }
}
if (isset($_GET['delete'])) {
    require_csrf('stats.php');
    $conn->query("DELETE FROM stats WHERE id=" . (int)$_GET['delete']);
    set_flash('success', 'Stat deleted.');
    header('Location: stats.php'); exit;
}

$stats = [];
$res = $conn->query("SELECT * FROM stats ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $stats[] = $r;

require_once 'includes/header.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-chart-bar me-2 text-primary"></i>Edit Stats</h6>
                <small class="text-muted">These appear as counters on the homepage</small>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="save_all">
                    <?php foreach ($stats as $st): ?>
                    <div class="row g-2 mb-3 align-items-end border-bottom pb-3">
                        <div class="col-md-3">
                            <label class="form-label small">Label (EN)</label>
                            <input type="text" name="stats[<?= $st['id'] ?>][label_en]" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($st['label_en']) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small">Label (AM)</label>
                            <input type="text" name="stats[<?= $st['id'] ?>][label_am]" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($st['label_am']) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Value</label>
                            <input type="text" name="stats[<?= $st['id'] ?>][value]" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($st['value']) ?>" placeholder="e.g. 120+">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">Icon class</label>
                            <input type="text" name="stats[<?= $st['id'] ?>][icon]" class="form-control form-control-sm"
                                   value="<?= htmlspecialchars($st['icon']) ?>">
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small">Order</label>
                            <input type="number" name="stats[<?= $st['id'] ?>][sort_order]" class="form-control form-control-sm"
                                   value="<?= $st['sort_order'] ?>">
                        </div>
                        <div class="col-md-1">
                            <a href="stats.php?delete=<?= $st['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm w-100">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Save All</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0"><i class="fas fa-plus me-2 text-success"></i>Add New Stat</h6></div>
            <div class="card-body p-4">
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="add">
                    <div class="mb-2">
                        <label class="form-label small">Label (English)</label>
                        <input type="text" name="label_en" class="form-control form-control-sm" placeholder="Years of Experience" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Label (አማርኛ)</label>
                        <input type="text" name="label_am" class="form-control form-control-sm" placeholder="የልምድ ዓመታት">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Value</label>
                        <input type="text" name="value" class="form-control form-control-sm" placeholder="15+" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">FontAwesome Icon</label>
                        <input type="text" name="icon" class="form-control form-control-sm" value="fas fa-chart-bar" placeholder="fas fa-hard-hat">
                        <small class="text-muted">Find icons at <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a></small>
                    </div>
                    <button type="submit" class="btn btn-success w-100 btn-sm"><i class="fas fa-plus me-1"></i>Add Stat</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

