<?php
// ExaRead/dashboard.php — personalized home for logged-in users
require_once 'includes/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$me = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

function countFor($conn, $sql, $user_id) {
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return (int)($row['c'] ?? 0);
}

$pendingBooks  = countFor($conn, "SELECT COUNT(*) c FROM borrowed_books WHERE user_id = ? AND status = 'pending'", $user_id);
$approvedBooks = countFor($conn, "SELECT COUNT(*) c FROM borrowed_books WHERE user_id = ? AND status = 'approved'", $user_id);
$myDocuments   = countFor($conn, "SELECT COUNT(*) c FROM documents WHERE user_id = ?", $user_id);
$pendingDocs   = countFor($conn, "SELECT COUNT(*) c FROM documents WHERE user_id = ? AND status = 'pending'", $user_id);

// A few recently added books to browse
$recent_books = [];
$rb = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC LIMIT 4");
if ($rb) { while ($row = mysqli_fetch_assoc($rb)) $recent_books[] = $row; }

$pageTitle = 'My Dashboard - ExaRead';
$activePage = 'dashboard';
require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="er-card p-4 mb-4">
        <h2 class="fw-bold mb-1">Welcome back, <?= sanitize($me['username'] ?? 'Student') ?> 👋</h2>
        <p class="text-muted mb-0">Here's a quick look at your ExaRead activity.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="er-stat-card" style="background:var(--er-navy);">
                <i class="fa-solid fa-hourglass-half mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= $pendingBooks ?></h3>
                <div class="small opacity-75">Pending Book Requests</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="er-stat-card" style="background:var(--er-teal);">
                <i class="fa-solid fa-book-open mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= $approvedBooks ?></h3>
                <div class="small opacity-75">Approved Books</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="er-stat-card" style="background:#2c3e50;">
                <i class="fa-solid fa-file-lines mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= $myDocuments ?></h3>
                <div class="small opacity-75">Notes You've Shared</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="er-stat-card" style="background:#e67e22;">
                <i class="fa-solid fa-star mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= (int)($me['reputation_points'] ?? 0) ?></h3>
                <div class="small opacity-75">Reputation Points</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <a href="books.php" class="er-card er-card-hover d-block p-4 text-decoration-none text-dark h-100">
                <i class="fa-solid fa-book fs-2 mb-2" style="color:var(--er-navy);"></i>
                <h6 class="fw-bold mb-1">Explore Books</h6>
                <p class="text-muted small mb-0">Browse the catalog and request new titles.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="my_books.php" class="er-card er-card-hover d-block p-4 text-decoration-none text-dark h-100">
                <i class="fa-solid fa-list-check fs-2 mb-2" style="color:var(--er-teal);"></i>
                <h6 class="fw-bold mb-1">My Books</h6>
                <p class="text-muted small mb-0">Track the status of your book requests.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="upload_document.php" class="er-card er-card-hover d-block p-4 text-decoration-none text-dark h-100">
                <i class="fa-solid fa-cloud-arrow-up fs-2 mb-2" style="color:#e67e22;"></i>
                <h6 class="fw-bold mb-1">Share Your Notes</h6>
                <p class="text-muted small mb-0">Upload study material for other students.</p>
            </a>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Recently Added Books</h5>
        <a href="books.php" class="small fw-semibold text-decoration-none">Browse all <i class="fa-solid fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-3">
        <?php if (empty($recent_books)): ?>
            <div class="col-12 text-muted">No books yet.</div>
        <?php else: ?>
            <?php foreach ($recent_books as $book): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="er-card p-3 h-100">
                        <h6 class="fw-bold text-truncate mb-1"><?= sanitize($book['title']) ?></h6>
                        <p class="text-muted small mb-0">By <?= sanitize($book['author'] ?? 'Unknown') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
