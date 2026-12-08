<?php
// ExaRead/index.php
require_once 'includes/db.php';

// Featured books for the homepage grid
$featured_books = [];
$result = mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC LIMIT 4");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $featured_books[] = $row;
    }
}

// Quick stats for the "why ExaRead" strip
$totalBooks = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM books"))['c'] ?? 0);
$totalDocs  = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM documents WHERE status='approved'"))['c'] ?? 0);
$totalUsers = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM users"))['c'] ?? 0);

$pageTitle = 'ExaRead — Digital Academic Library';
$activePage = 'home';
require_once 'includes/header.php';
?>

<!-- Hero -->
<section class="er-hero mb-5">
    <div class="container text-center">
        <span class="badge bg-light text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3">
            TYBCA Academic Prototype Project
        </span>
        <h1 class="display-5 fw-bold">Your Digital Academic Library</h1>
        <p class="lead mx-auto opacity-90" style="max-width:640px;">
            Browse textbooks, share study notes, and access previous-year exam papers — all in one place.
        </p>
        <div class="d-flex gap-2 justify-content-center mt-4 flex-wrap">
            <a href="books.php" class="btn btn-light btn-lg fw-semibold"><i class="fa-solid fa-book me-2"></i>Explore Books</a>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-outline-light btn-lg fw-semibold">Create Account</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn btn-outline-light btn-lg fw-semibold">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="container">

    <!-- Quick stats -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="er-stat-card" style="background:var(--er-navy);">
                <i class="fa-solid fa-book fa-2x mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= $totalBooks ?></h3>
                <div class="small opacity-75">Books in Catalog</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="er-stat-card" style="background:var(--er-teal);">
                <i class="fa-solid fa-file-lines fa-2x mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= $totalDocs ?></h3>
                <div class="small opacity-75">Shared Notes &amp; Documents</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="er-stat-card" style="background:#2c3e50;">
                <i class="fa-solid fa-users fa-2x mb-2 opacity-75"></i>
                <h3 class="fw-bold mb-0"><?= $totalUsers ?></h3>
                <div class="small opacity-75">Registered Members</div>
            </div>
        </div>
    </div>

    <!-- Featured books -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Recently Added Books</h2>
        <a href="books.php" class="small fw-semibold text-decoration-none">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-4 mb-5">
        <?php if (empty($featured_books)): ?>
            <div class="col-12">
                <div class="er-card p-4 text-center text-muted">No books have been added yet.</div>
            </div>
        <?php else: ?>
            <?php foreach ($featured_books as $book): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="er-card er-card-hover h-100 overflow-hidden">
                        <div class="er-cover-placeholder">
                            <i class="fa-solid fa-book fa-4x text-secondary opacity-50"></i>
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold text-truncate mb-1"><?= sanitize($book['title']) ?></h6>
                            <p class="text-muted small mb-3">By <?= sanitize($book['author'] ?? 'Unknown') ?></p>
                            <a href="books.php" class="btn btn-er-primary btn-sm w-100">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Feature highlights -->
    <div class="row g-4 mb-5 text-center">
        <div class="col-md-4">
            <i class="fa-solid fa-book-open text-er-navy fs-1 mb-2" style="color:var(--er-navy);"></i>
            <h5 class="fw-bold">Borrow Textbooks</h5>
            <p class="text-muted small">Request access to digital textbooks and read them once approved by an admin.</p>
        </div>
        <div class="col-md-4">
            <i class="fa-solid fa-share-nodes fs-1 mb-2" style="color:var(--er-teal);"></i>
            <h5 class="fw-bold">Share Study Notes</h5>
            <p class="text-muted small">Upload your own notes and materials for other students to discover and download.</p>
        </div>
        <div class="col-md-4">
            <i class="fa-solid fa-graduation-cap fs-1 mb-2" style="color:#2c3e50;"></i>
            <h5 class="fw-bold">Exam Corner</h5>
            <p class="text-muted small">Access previous-year question papers and revision material by subject.</p>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
