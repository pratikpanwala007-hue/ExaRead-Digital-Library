<?php
// ExaRead/books.php — the single canonical book catalog + borrow-request flow
require_once 'includes/db.php';

$message  = '';
$msg_type = '';

// Handle "Request Book" submissions (must be logged in as a STUDENT).
// Borrowing is a student-side action, so an admin account is redirected
// to their own panel instead of being allowed to place a request.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_book_id'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    if (isAdmin()) {
        redirect('admin_panel/admin_dashboard.php');
    }
    $user_id = $_SESSION['user_id'];
    $book_id = (int)$_POST['request_book_id'];

    $check = mysqli_prepare($conn, "SELECT id FROM borrowed_books WHERE user_id = ? AND book_id = ?");
    mysqli_stmt_bind_param($check, "ii", $user_id, $book_id);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);

    if (mysqli_stmt_num_rows($check) > 0) {
        $message  = 'You have already requested this book.';
        $msg_type = 'warning';
    } else {
        $insert = mysqli_prepare($conn, "INSERT INTO borrowed_books (user_id, book_id, borrowed_date, status) VALUES (?, ?, CURDATE(), 'pending')");
        mysqli_stmt_bind_param($insert, "ii", $user_id, $book_id);
        if (mysqli_stmt_execute($insert)) {
            $message  = 'Request submitted! Awaiting admin approval.';
            $msg_type = 'success';
        } else {
            $message  = 'Something went wrong submitting your request.';
            $msg_type = 'danger';
        }
    }
}

// This user's existing request statuses, keyed by book_id
$user_requests = [];
if (isLoggedIn()) {
    $user_id = $_SESSION['user_id'];
    $req_res = mysqli_prepare($conn, "SELECT book_id, status FROM borrowed_books WHERE user_id = ?");
    mysqli_stmt_bind_param($req_res, "i", $user_id);
    mysqli_stmt_execute($req_res);
    $rr = mysqli_stmt_get_result($req_res);
    while ($row = mysqli_fetch_assoc($rr)) {
        $user_requests[$row['book_id']] = $row['status'];
    }
}

// Search / category filter
$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql    = "SELECT * FROM books WHERE 1=1";
$types  = "";
$params = [];

if ($search !== '') {
    $sql .= " AND (title LIKE ? OR author LIKE ? OR description LIKE ?)";
    $term = "%$search%";
    $types .= "sss";
    $params[] = $term; $params[] = $term; $params[] = $term;
}
if ($category !== '') {
    $sql .= " AND category = ?";
    $types .= "s";
    $params[] = $category;
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$books_result = mysqli_stmt_get_result($stmt);

// Distinct categories for the filter dropdown
$categories = [];
$cat_res = mysqli_query($conn, "SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND category != '' ORDER BY category");
if ($cat_res) {
    while ($row = mysqli_fetch_assoc($cat_res)) {
        $categories[] = $row['category'];
    }
}

$pageTitle = 'Explore Books - ExaRead';
$activePage = 'books';
require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-5 mb-3 mb-md-0">
            <h2 class="fw-bold mb-0">Library Catalog</h2>
            <p class="text-muted small mb-0">Browse books and request access to the ones you need.</p>
        </div>
        <div class="col-md-7">
            <form method="GET" action="books.php" class="row g-2">
                <div class="col-sm-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="search" value="<?= sanitize($search) ?>" class="form-control border-start-0" placeholder="Search title, author, or keyword...">
                    </div>
                </div>
                <div class="col-sm-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= sanitize($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= sanitize($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-er-primary w-100 fw-semibold">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show" role="alert">
            <?= sanitize($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if (!$books_result || mysqli_num_rows($books_result) === 0): ?>
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-folder-open fa-3x text-muted mb-3"></i>
                <h5 class="text-secondary">No books match your search.</h5>
                <a href="books.php" class="btn btn-sm btn-outline-secondary mt-2">Reset Search</a>
            </div>
        <?php else: ?>
            <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                <?php
                    $book_id = $book['id'];
                    $status  = $user_requests[$book_id] ?? null;
                    $imgPath = 'uploads/' . ($book['cover_image'] ?? '');
                    $hasCover = !empty($book['cover_image']) && file_exists($imgPath);
                ?>
                <div class="col-md-4 col-lg-3">
                    <div class="er-card er-card-hover h-100 overflow-hidden">
                        <div class="er-cover-placeholder">
                            <?php if ($hasCover): ?>
                                <img src="<?= sanitize($imgPath) ?>" alt="<?= sanitize($book['title']) ?>" class="mh-100 mw-100 object-fit-contain">
                            <?php else: ?>
                                <i class="fa-solid fa-book fa-4x text-secondary opacity-50"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <?php if (!empty($book['category'])): ?>
                                <span class="er-badge-soft mb-2"><?= sanitize($book['category']) ?></span>
                            <?php endif; ?>
                            <h6 class="fw-bold text-truncate mb-1"><?= sanitize($book['title']) ?></h6>
                            <p class="text-muted small mb-2">By <?= sanitize($book['author'] ?? 'Unknown Author') ?></p>
                            <p class="text-secondary small flex-grow-1 mb-3">
                                <?= sanitize(substr($book['description'] ?? 'No description available.', 0, 80)) ?><?= strlen($book['description'] ?? '') > 80 ? '...' : '' ?>
                            </p>

                            <div class="mt-auto d-grid gap-2">
                                <?php if (!empty($book['pdf_file']) && $status === 'approved'): ?>
                                    <a href="uploads/pdf/<?= sanitize($book['pdf_file']) ?>" target="_blank" class="btn btn-sm btn-er-teal fw-semibold">
                                        <i class="fa-solid fa-file-pdf me-1"></i>Read PDF
                                    </a>
                                <?php endif; ?>

                                <?php if (!isLoggedIn()): ?>
                                    <a href="login.php" class="btn btn-sm btn-er-primary fw-semibold">Login to Request</a>
                                <?php elseif ($status === 'approved'): ?>
                                    <span class="btn btn-sm btn-success disabled fw-semibold"><i class="fa-solid fa-check me-1"></i>Approved</span>
                                <?php elseif ($status === 'pending'): ?>
                                    <button disabled class="btn btn-sm btn-warning fw-semibold">Pending Approval</button>
                                <?php elseif ($status === 'rejected'): ?>
                                    <button disabled class="btn btn-sm btn-outline-danger fw-semibold">Request Rejected</button>
                                <?php else: ?>
                                    <form method="POST" action="books.php">
                                        <input type="hidden" name="request_book_id" value="<?= $book_id ?>">
                                        <button type="submit" class="btn btn-sm btn-er-primary w-100 fw-semibold">
                                            <i class="fa-solid fa-hand-holding-hand me-1"></i>Request Book
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
