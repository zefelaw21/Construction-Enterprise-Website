<?php
$page_title = 'Contact Messages';
require_once 'includes/auth.php';

// Mark as read
if (isset($_GET['read'])) {
    $id = (int)$_GET['read'];
    $conn->query("UPDATE contacts SET is_read=1 WHERE id=$id");
    header("Location: contacts.php?view=$id"); exit;
}

// Mark all as read
if (isset($_GET['read_all'])) {
    require_csrf('contacts.php');
    $conn->query("UPDATE contacts SET is_read=1");
    set_flash('success','All messages marked as read.');
    header('Location: contacts.php'); exit;
}

// Delete
if (isset($_GET['delete'])) {
    require_csrf('contacts.php');
    $conn->query("DELETE FROM contacts WHERE id=".(int)$_GET['delete']);
    set_flash('success','Message deleted.');
    header('Location: contacts.php'); exit;
}

// View single
$view = null;
if (isset($_GET['view'])) {
    $view = $conn->query("SELECT * FROM contacts WHERE id=".(int)$_GET['view'])->fetch_assoc();
    if ($view) $conn->query("UPDATE contacts SET is_read=1 WHERE id=".(int)$_GET['view']);
}

$total = (int)$conn->query("SELECT COUNT(*) FROM contacts")->fetch_row()[0];
$unread = (int)$conn->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetch_row()[0];
$page  = max(1,(int)($_GET['p'] ?? 1));
$pp    = 20;
$offset= ($page-1)*$pp;
$pag   = paginate($total,$pp,$page,'contacts.php?p=%d');

$msgs = [];
$res  = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT $pp OFFSET $offset");
while ($r = $res->fetch_assoc()) $msgs[] = $r;

require_once 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="badge bg-warning text-dark me-2"><?= $unread ?> unread</span>
        <span class="badge bg-secondary"><?= $total ?> total</span>
    </div>
    <?php if ($unread): ?>
    <a href="contacts.php?read_all=1&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-check-double me-1"></i>Mark All Read
    </a>
    <?php endif; ?>
</div>

<div class="row g-4">
    <!-- Message List -->
    <div class="col-lg-<?= $view ? '5' : '12' ?>">
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead><tr><th>From</th><th>Subject</th><th>Project Type</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($msgs as $m): ?>
                    <tr class="<?= !$m['is_read']?'fw-bold bg-warning bg-opacity-10':'' ?>">
                        <td>
                            <div><?= htmlspecialchars($m['full_name']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($m['email'] ?? '') ?></small>
                            <?php if ($m['phone']): ?><br><small class="text-muted"><?= htmlspecialchars($m['phone']) ?></small><?php endif; ?>
                        </td>
                        <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            <?= htmlspecialchars(truncate($m['message'],60)) ?>
                        </td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($m['project_type'] ?? '—') ?></span></td>
                        <td style="font-size:.8rem;white-space:nowrap"><?= date('M j, Y H:i',strtotime($m['created_at'])) ?></td>
                        <td>
                            <a href="contacts.php?view=<?= $m['id'] ?>&read=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-eye"></i></a>
                            <a href="contacts.php?delete=<?= $m['id'] ?>&amp;csrf=<?= e(csrf_token()) ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($msgs)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted">
                        <i class="fas fa-envelope-open fa-3x mb-3 opacity-25 d-block"></i>No messages yet.
                    </td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3"><?= render_pagination($pag) ?></div>
    </div>

    <!-- View Panel -->
    <?php if ($view): ?>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="fas fa-envelope-open me-2 text-primary"></i>Message Detail</h6>
                <a href="contacts.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times"></i></a>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <small class="text-muted d-block">From</small>
                        <span class="fw-semibold"><?= htmlspecialchars($view['full_name']) ?></span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Company</small>
                        <span><?= htmlspecialchars($view['company'] ?? '—') ?></span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Email</small>
                        <a href="mailto:<?= htmlspecialchars($view['email'] ?? '') ?>"><?= htmlspecialchars($view['email'] ?? '—') ?></a>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Phone</small>
                        <a href="tel:<?= htmlspecialchars($view['phone'] ?? '') ?>"><?= htmlspecialchars($view['phone'] ?? '—') ?></a>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Project Type</small>
                        <span><?= htmlspecialchars($view['project_type'] ?? '—') ?></span>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted d-block">Received</small>
                        <span><?= date('M j, Y H:i', strtotime($view['created_at'])) ?></span>
                    </div>
                </div>
                <hr>
                <small class="text-muted">Message</small>
                <div class="mt-2 p-3 bg-light rounded-3" style="white-space:pre-wrap;font-size:.925rem;"><?= htmlspecialchars($view['message']) ?></div>
                <?php if ($view['email']): ?>
                <div class="mt-3">
                    <a href="mailto:<?= htmlspecialchars($view['email']) ?>?subject=Re: Your inquiry - Menkorer Construction"
                       class="btn btn-primary">
                        <i class="fas fa-reply me-2"></i>Reply via Email
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>

