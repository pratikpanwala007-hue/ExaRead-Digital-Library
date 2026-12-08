<?php
// ExaRead/admin_panel/admin_dashboard.php
require_once '../includes/db.php';
requireAdmin();

function scalar($conn, $sql) {
    $r = mysqli_query($conn, $sql);
    $row = $r ? mysqli_fetch_row($r) : null;
    return $row ? (int)$row[0] : 0;
}

$totalUsers      = scalar($conn, "SELECT COUNT(*) FROM users");
$totalBooks      = scalar($conn, "SELECT COUNT(*) FROM books");
$pendingRequests = scalar($conn, "SELECT COUNT(*) FROM borrowed_books WHERE status = 'pending'");
$pendingDocs     = scalar($conn, "SELECT COUNT(*) FROM documents WHERE status = 'pending'");
$approvedDocs    = scalar($conn, "SELECT COUNT(*) FROM documents WHERE status = 'approved'");
$totalDownloads  = scalar($conn, "SELECT COUNT(*) FROM download_logs");
$totalCategories = scalar($conn, "SELECT COUNT(*) FROM categories");

// Recent book requests
$recentRequests = mysqli_fetch_all(mysqli_query($conn, "
    SELECT bb.id, u.username, b.title, bb.status, bb.borrowed_date
    FROM borrowed_books bb
    JOIN users u ON bb.user_id = u.id
    JOIN books b ON bb.book_id = b.id
    ORDER BY bb.id DESC LIMIT 5
"), MYSQLI_ASSOC);

// Recent document submissions
$recentDocs = mysqli_fetch_all(mysqli_query($conn, "
    SELECT d.id, d.title, d.status, u.username, d.created_at
    FROM documents d JOIN users u ON d.user_id = u.id
    ORDER BY d.id DESC LIMIT 5
"), MYSQLI_ASSOC);

$pageTitle = 'Admin Dashboard - ExaRead';
$activeAdmin = 'dashboard';
require_once 'includes/admin_header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="ad-stat-card" style="background:#1a2233;">
            <i class="fa-solid fa-users fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $totalUsers ?></h3>
            <div class="small opacity-75">Registered Users</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="ad-stat-card" style="background:#0f4c81;">
            <i class="fa-solid fa-book fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $totalBooks ?></h3>
            <div class="small opacity-75">Books in Catalog</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="ad-stat-card" style="background:#c0392b;">
            <i class="fa-solid fa-hourglass-half fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $pendingRequests ?></h3>
            <div class="small opacity-75">Pending Book Requests</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="ad-stat-card" style="background:#e67e22;">
            <i class="fa-solid fa-file-circle-exclamation fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $pendingDocs ?></h3>
            <div class="small opacity-75">Documents Awaiting Review</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4 col-6">
        <div class="ad-stat-card" style="background:#1abc9c;">
            <i class="fa-solid fa-file-circle-check fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $approvedDocs ?></h3>
            <div class="small opacity-75">Approved Documents</div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="ad-stat-card" style="background:#2c3e50;">
            <i class="fa-solid fa-download fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $totalDownloads ?></h3>
            <div class="small opacity-75">Total Downloads Logged</div>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="ad-stat-card" style="background:#8e44ad;">
            <i class="fa-solid fa-tags fs-3 mb-2 opacity-75"></i>
            <h3 class="fw-bold mb-0"><?= $totalCategories ?></h3>
            <div class="small opacity-75">Categories</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="ad-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Book Requests</h6>
                <a href="manage_requests.php" class="small fw-semibold text-decoration-none">Manage all &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table ad-table align-middle mb-0">
                    <thead><tr><th>Student</th><th>Book</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if (empty($recentRequests)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">No requests yet.</td></tr>
                        <?php else: foreach ($recentRequests as $r): ?>
                            <tr>
                                <td><?= sanitize($r['username']) ?></td>
                                <td><?= sanitize($r['title']) ?></td>
                                <td>
                                    <?php if ($r['status']==='approved'): ?><span class="badge bg-success">Approved</span>
                                    <?php elseif ($r['status']==='rejected'): ?><span class="badge bg-danger">Rejected</span>
                                    <?php else: ?><span class="badge bg-warning text-dark">Pending</span><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="ad-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Document Submissions</h6>
                <a href="manage_documents.php" class="small fw-semibold text-decoration-none">Manage all &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table ad-table align-middle mb-0">
                    <thead><tr><th>Student</th><th>Title</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if (empty($recentDocs)): ?>
                            <tr><td colspan="3" class="text-center text-muted py-3">No submissions yet.</td></tr>
                        <?php else: foreach ($recentDocs as $d): ?>
                            <tr>
                                <td><?= sanitize($d['username']) ?></td>
                                <td><?= sanitize($d['title']) ?></td>
                                <td>
                                    <?php if ($d['status']==='approved'): ?><span class="badge bg-success">Approved</span>
                                    <?php elseif ($d['status']==='rejected'): ?><span class="badge bg-danger">Rejected</span>
                                    <?php else: ?><span class="badge bg-warning text-dark">Pending</span><?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
