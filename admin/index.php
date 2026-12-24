<?php
$page_title = 'Dashboard';
require_once 'includes/auth.php';

// Count records for dashboard stats
$counts = [];
$tables = ['projects','team','tenders','jobs','contacts','media','slides','certificates'];
foreach ($tables as $t) {
    $r = $conn->query("SELECT COUNT(*) FROM $t");
    $counts[$t] = $r ? (int)$r->fetch_row()[0] : 0;
}
$unread = (int)$conn->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetch_row()[0];
$ongoing = (int)$conn->query("SELECT COUNT(*) FROM projects WHERE status='ongoing'")->fetch_row()[0];
$completed = (int)$conn->query("SELECT COUNT(*) FROM projects WHERE status='completed'")->fetch_row()[0];

// Recent contacts
$recent_contacts = [];
$rc = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5");
while ($row = $rc->fetch_assoc()) $recent_contacts[] = $row;

// Recent projects
$recent_projects = [];
$rp = $conn->query("SELECT * FROM projects ORDER BY created_at DESC LIMIT 5");
while ($row = $rp->fetch_assoc()) $recent_projects[] = $row;

require_once 'includes/header.php';
?>

<!-- Stats Row — all 4 boxes clickable -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="projects.php" class="text-decoration-none">
        <div class="stat-card" style="cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px">Total Projects</p>
                    <h3 class="fw-bold mb-0"><?= $counts['projects'] ?></h3>
                    <small class="text-success"><?= $ongoing ?> ongoing</small>
                </div>
                <div class="icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-project-diagram"></i></div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="team.php" class="text-decoration-none">
        <div class="stat-card" style="cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px">Team Members</p>
                    <h3 class="fw-bold mb-0"><?= $counts['team'] ?></h3>
                    <small class="text-muted">Listed on site</small>
                </div>
                <div class="icon bg-success bg-opacity-10 text-success"><i class="fas fa-users"></i></div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="contacts.php" class="text-decoration-none">
        <div class="stat-card" style="cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px">Messages</p>
                    <h3 class="fw-bold mb-0"><?= $counts['contacts'] ?></h3>
                    <?php if ($unread > 0): ?>
                    <small class="text-danger fw-bold"><?= $unread ?> unread</small>
                    <?php else: ?>
                    <small class="text-muted">All read</small>
                    <?php endif; ?>
                </div>
                <div class="icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-envelope"></i></div>
            </div>
        </div>
        </a>
    </div>
    <div class="col-6 col-lg-3">
        <a href="media.php" class="text-decoration-none">
        <div class="stat-card" style="cursor:pointer;transition:transform .2s,box-shadow .2s;" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 6px 20px rgba(0,0,0,.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.5px">Media Files</p>
                    <h3 class="fw-bold mb-0"><?= $counts['media'] ?></h3>
                    <small class="text-muted">Images &amp; videos</small>
                </div>
                <div class="icon bg-info bg-opacity-10 text-info"><i class="fas fa-photo-video"></i></div>
            </div>
        </div>
        </a>
    </div>
</div>

<!-- Second stats row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="slides.php" class="text-decoration-none">
            <div class="stat-card text-center py-3">
                <i class="fas fa-images fa-2x text-primary mb-2"></i>
                <div class="fw-bold"><?= $counts['slides'] ?></div>
                <small class="text-muted">Hero Slides</small>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="certificates.php" class="text-decoration-none">
            <div class="stat-card text-center py-3">
                <i class="fas fa-certificate fa-2x text-warning mb-2"></i>
                <div class="fw-bold"><?= $counts['certificates'] ?></div>
                <small class="text-muted">Certificates</small>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="tenders.php" class="text-decoration-none">
            <div class="stat-card text-center py-3">
                <i class="fas fa-file-contract fa-2x text-danger mb-2"></i>
                <div class="fw-bold"><?= $counts['tenders'] ?></div>
                <small class="text-muted">Active Tenders</small>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="jobs.php" class="text-decoration-none">
            <div class="stat-card text-center py-3">
                <i class="fas fa-briefcase fa-2x text-success mb-2"></i>
                <div class="fw-bold"><?= $counts['jobs'] ?></div>
                <small class="text-muted">Job Openings</small>
            </div>
        </a>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="stat-card">
            <h6 class="fw-bold mb-3">Quick Actions</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="project_add.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Project</a>
                <a href="slides.php" class="btn btn-outline-primary btn-sm"><i class="fas fa-images me-1"></i>Manage Slides</a>
                <a href="media.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-upload me-1"></i>Upload Media</a>
                <a href="settings.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-cog me-1"></i>Site Settings</a>
                <a href="tenders.php" class="btn btn-outline-danger btn-sm"><i class="fas fa-file-contract me-1"></i>Add Tender</a>
                <a href="team.php" class="btn btn-outline-success btn-sm"><i class="fas fa-user-plus me-1"></i>Add Team Member</a>
                <a href="contacts.php" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-envelope me-1"></i>Messages
                    <?php if ($unread): ?><span class="badge bg-danger ms-1"><?= $unread ?></span><?php endif; ?>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent data tables -->
<div class="row g-4">
    <!-- Recent Messages -->
    <div class="col-lg-6">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h6 class="fw-bold mb-0"><i class="fas fa-envelope me-2 text-warning"></i>Recent Messages</h6>
                <a href="contacts.php" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Name</th><th>Subject</th><th>Date</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($recent_contacts as $c): ?>
                    <tr class="<?= !$c['is_read'] ? 'fw-bold' : '' ?>">
                        <td><?= htmlspecialchars($c['full_name']) ?></td>
                        <td class="text-muted" style="font-size:.85rem"><?= htmlspecialchars(substr($c['message'],0,40)) ?>…</td>
                        <td style="font-size:.8rem;white-space:nowrap"><?= date('M j', strtotime($c['created_at'])) ?></td>
                        <td><a href="contacts.php?read=<?= $c['id'] ?>" class="btn btn-xs btn-sm btn-outline-primary" style="font-size:.75rem;padding:2px 8px">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_contacts)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No messages yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Projects -->
    <div class="col-lg-6">
        <div class="table-card">
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h6 class="fw-bold mb-0"><i class="fas fa-project-diagram me-2 text-primary"></i>Recent Projects</h6>
                <a href="projects.php" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Project</th><th>Category</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($recent_projects as $p): ?>
                    <tr>
                        <td style="font-size:.875rem"><?= htmlspecialchars(substr($p['title_en'],0,32)) ?>…</td>
                        <td><span class="badge bg-secondary"><?= ucfirst($p['category']) ?></span></td>
                        <td>
                            <span class="badge <?= $p['status']==='ongoing' ? 'badge-ongoing' : 'badge-completed' ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td><a href="project_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary" style="font-size:.75rem;padding:2px 8px">Edit</a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_projects)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No projects yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

