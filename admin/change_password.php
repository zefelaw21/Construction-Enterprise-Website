<?php
$page_title = 'Change Password';
require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf('change_password.php');
    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    $id = (int)$_SESSION['admin_id'];
    $r  = $conn->query("SELECT password FROM admin_users WHERE id=$id LIMIT 1");
    $row = $r->fetch_assoc();

    if (!password_verify($current, $row['password'])) {
        set_flash('error', 'Current password is incorrect.');
    } elseif (strlen($new) < 8) {
        set_flash('error', 'New password must be at least 8 characters.');
    } elseif ($new !== $confirm) {
        set_flash('error', 'New passwords do not match.');
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $conn->query("UPDATE admin_users SET password='$hash' WHERE id=$id");
        set_flash('success', 'Password changed successfully.');
        header('Location: change_password.php');
        exit;
    }
}

require_once 'includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4"><i class="fas fa-key me-2 text-warning"></i>Change Password</h5>
                <form method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password <small class="text-muted">(min. 8 characters)</small></label>
                        <input type="password" name="new_password" class="form-control" minlength="8" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>

