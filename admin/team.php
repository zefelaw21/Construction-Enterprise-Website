<?php
$page_title = 'Team Members';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('team.php');
    $action       = $_POST['action'] ?? 'add';
    $id           = (int)($_POST['id'] ?? 0);
    $name_en      = $conn->real_escape_string(clean($_POST['name_en'] ?? ''));
    $name_am      = $conn->real_escape_string(clean($_POST['name_am'] ?? ''));
    $pos_en       = $conn->real_escape_string(clean($_POST['position_en'] ?? ''));
    $pos_am       = $conn->real_escape_string(clean($_POST['position_am'] ?? ''));
    $bio_en       = $conn->real_escape_string($_POST['bio_en'] ?? '');
    $bio_am       = $conn->real_escape_string($_POST['bio_am'] ?? '');
    $linkedin     = $conn->real_escape_string(clean($_POST['linkedin_url'] ?? ''));
    $facebook     = $conn->real_escape_string(clean($_POST['facebook_url'] ?? ''));
    $twitter      = $conn->real_escape_string(clean($_POST['twitter_url'] ?? ''));
    $telegram     = $conn->real_escape_string(clean($_POST['telegram_url'] ?? ''));
    $whatsapp     = $conn->real_escape_string(clean($_POST['whatsapp_url'] ?? ''));
    $phone        = $conn->real_escape_string(clean($_POST['phone'] ?? ''));
    $email        = $conn->real_escape_string(clean($_POST['email'] ?? ''));
    $sort         = (int)($_POST['sort_order'] ?? 0);
    $active       = isset($_POST['is_active']) ? 1 : 0;

    $photo_path = '';
    if (!empty($_FILES['photo']['name'])) {
        $res = upload_file($_FILES['photo'], SITE_ROOT.'/uploads/team/', ALLOWED_IMAGE_TYPES);
        if ($res['success']) {
            if ($action === 'edit' && $id) {
                $old = $conn->query("SELECT photo_path FROM team WHERE id=$id")->fetch_row()[0] ?? '';
                if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
            }
            $photo_path = 'uploads/team/' . $res['filename'];
        } else {
            set_flash('error', $res['error']);
            header('Location: team.php' . ($id ? "?edit=$id" : '')); exit;
        }
    }
    $ph = $conn->real_escape_string($photo_path);

    if ($action === 'add') {
        $conn->query("INSERT INTO team
            (name_en,name_am,position_en,position_am,bio_en,bio_am,photo_path,
             linkedin_url,facebook_url,twitter_url,telegram_url,whatsapp_url,phone,email,sort_order,is_active)
            VALUES
            ('$name_en','$name_am','$pos_en','$pos_am','$bio_en','$bio_am','$ph',
             '$linkedin','$facebook','$twitter','$telegram','$whatsapp','$phone','$email',$sort,$active)");
    } else {
        $photo_sql = $photo_path ? ", photo_path='$ph'" : '';
        $conn->query("UPDATE team SET
            name_en='$name_en', name_am='$name_am',
            position_en='$pos_en', position_am='$pos_am',
            bio_en='$bio_en', bio_am='$bio_am',
            linkedin_url='$linkedin', facebook_url='$facebook',
            twitter_url='$twitter', telegram_url='$telegram',
            whatsapp_url='$whatsapp',
            phone='$phone', email='$email',
            sort_order=$sort, is_active=$active
            $photo_sql WHERE id=$id");
    }

    set_flash('success', $action === 'add' ? 'Team member added.' : 'Team member updated.');
    header('Location: team.php'); exit;
}

if (isset($_GET['delete'])) {
    require_csrf('team.php');
    $id  = (int)$_GET['delete'];
    $old = $conn->query("SELECT photo_path FROM team WHERE id=$id")->fetch_row()[0] ?? '';
    if ($old) safe_delete_file(SITE_ROOT.'/'.$old);
    $conn->query("DELETE FROM team WHERE id=$id");
    set_flash('success', 'Member deleted.');
    header('Location: team.php'); exit;
}

$members = [];
$res = $conn->query("SELECT * FROM team ORDER BY sort_order,id");
while ($r = $res->fetch_assoc()) $members[] = $r;

$edit = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    foreach ($members as $m) if ($m['id'] == $eid) { $edit = $m; break; }
}

require_once 'includes/header.php';
?>

<div class="row g-4">
    <!-- Form -->
    <div class="col-lg-5">
        <div class="card rounded-3">
            <div class="card-header py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-user-<?= $edit ? 'edit' : 'plus' ?> me-2 text-primary"></i>
                    <?= $edit ? 'Edit Member' : 'Add Member' ?>
                </h6>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                    <?php if ($edit): ?><input type="hidden" name="id" value="<?= $edit['id'] ?>"><?php endif; ?>

                    <!-- Photo -->
                    <div class="text-center mb-4">
                        <?php $photo = $edit['photo_path'] ?? ''; ?>
                        <img id="photoPreview"
                             src="<?= $photo ? SITE_URL.'/'.$photo : 'https://ui-avatars.com/api/?name=Team+Member&background=F5A623&color=1B2A4A&size=120' ?>"
                             style="width:100px;height:100px;object-fit:cover;border-radius:50%;border:3px solid var(--gold);">
                        <div class="mt-2">
                            <label class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-camera me-1"></i>Choose Photo
                                <input type="file" name="photo" accept="image/*" data-preview="photoPreview" style="display:none;">
                            </label>
                        </div>
                    </div>

                    <!-- Basic Info -->
                    <div class="mb-3">
                        <label class="form-label">Full Name (English) <span class="text-danger">*</span></label>
                        <input type="text" name="name_en" class="form-control" value="<?= htmlspecialchars($edit['name_en'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name (አማርኛ)</label>
                        <input type="text" name="name_am" class="form-control" value="<?= htmlspecialchars($edit['name_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position (English)</label>
                        <input type="text" name="position_en" class="form-control" value="<?= htmlspecialchars($edit['position_en'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position (አማርኛ)</label>
                        <input type="text" name="position_am" class="form-control" value="<?= htmlspecialchars($edit['position_am'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bio (English)</label>
                        <textarea name="bio_en" class="form-control" rows="3"><?= htmlspecialchars($edit['bio_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bio (አማርኛ)</label>
                        <textarea name="bio_am" class="form-control" rows="3"><?= htmlspecialchars($edit['bio_am'] ?? '') ?></textarea>
                    </div>

                    <!-- Contact -->
                    <hr>
                    <p class="fw-semibold mb-3" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.5px;color:#6c757d;">
                        <i class="fas fa-address-card me-1"></i> Contact & Social Links <small class="text-muted">(all optional)</small>
                    </p>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-phone me-1 text-success"></i>Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($edit['phone'] ?? '') ?>" placeholder="+251 91X XXX XXXX">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-envelope me-1 text-warning"></i>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($edit['email'] ?? '') ?>" placeholder="name@company.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-linkedin me-1 text-primary"></i>LinkedIn URL</label>
                        <input type="text" name="linkedin_url" class="form-control" value="<?= htmlspecialchars($edit['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-facebook me-1" style="color:#1877f2;"></i>Facebook URL</label>
                        <input type="text" name="facebook_url" class="form-control" value="<?= htmlspecialchars($edit['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-twitter me-1" style="color:#1da1f2;"></i>Twitter / X URL</label>
                        <input type="text" name="twitter_url" class="form-control" value="<?= htmlspecialchars($edit['twitter_url'] ?? '') ?>" placeholder="https://twitter.com/...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-telegram me-1" style="color:#0088cc;"></i>Telegram</label>
                        <input type="text" name="telegram_url" class="form-control" value="<?= htmlspecialchars($edit['telegram_url'] ?? '') ?>" placeholder="https://t.me/username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fab fa-whatsapp me-1" style="color:#25d366;"></i>WhatsApp</label>
                        <input type="text" name="whatsapp_url" class="form-control" value="<?= htmlspecialchars($edit['whatsapp_url'] ?? '') ?>" placeholder="+251918000000 or https://wa.me/...">
                    </div>

                    <!-- Options -->
                    <hr>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="<?= $edit['sort_order'] ?? 0 ?>">
                        </div>
                        <div class="col-6 d-flex align-items-end pb-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label small">Active</label>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-save me-2"></i><?= $edit ? 'Update' : 'Add Member' ?>
                        </button>
                        <?php if ($edit): ?>
                        <a href="team.php" class="btn btn-outline-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- List -->
    <div class="col-lg-7">
        <div class="table-card">
            <div class="p-3 border-bottom"><h6 class="fw-bold mb-0">Team Members (<?= count($members) ?>)</h6></div>
            <?php foreach ($members as $m): ?>
            <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                <img src="<?= $m['photo_path'] ? SITE_URL.'/'.$m['photo_path'] : 'https://ui-avatars.com/api/?name='.urlencode($m['name_en']).'&background=F5A623&color=1B2A4A&size=60' ?>"
                     style="width:55px;height:55px;object-fit:cover;border-radius:50%;flex-shrink:0;">
                <div class="flex-grow-1">
                    <div class="fw-semibold"><?= htmlspecialchars($m['name_en']) ?></div>
                    <small class="text-muted"><?= htmlspecialchars($m['position_en']) ?></small>
                    <div class="d-flex gap-1 mt-1 flex-wrap">
                        <span class="badge <?= $m['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $m['is_active'] ? 'Active' : 'Hidden' ?></span>
                        <?php if (!empty($m['linkedin_url'])): ?><span class="badge bg-primary"><i class="fab fa-linkedin"></i></span><?php endif; ?>
                        <?php if (!empty($m['facebook_url'])): ?><span class="badge" style="background:#1877f2;"><i class="fab fa-facebook-f"></i></span><?php endif; ?>
                        <?php if (!empty($m['telegram_url'])): ?><span class="badge" style="background:#0088cc;"><i class="fab fa-telegram"></i></span><?php endif; ?>
                        <?php if (!empty($m['phone'])): ?><span class="badge bg-success"><i class="fas fa-phone"></i></span><?php endif; ?>
                        <?php if (!empty($m['email'])): ?><span class="badge bg-warning text-dark"><i class="fas fa-envelope"></i></span><?php endif; ?>
                    </div>
                </div>
                <div class="d-flex flex-column gap-1">
                    <a href="team.php?edit=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    <a href="team.php?delete=<?= $m['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($members)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fas fa-users fa-3x mb-3 opacity-25 d-block"></i>No team members yet.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

