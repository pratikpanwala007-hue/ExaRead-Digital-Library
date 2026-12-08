<?php
// ExaRead/my_books.php
require_once 'includes/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "
    SELECT b.title, b.author, bb.borrowed_date, bb.status
    FROM borrowed_books bb
    JOIN books b ON bb.book_id = b.id
    WHERE bb.user_id = ?
    ORDER BY bb.id DESC
");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$borrowed_books = mysqli_stmt_get_result($stmt);

$pageTitle = 'My Books - ExaRead';
$activePage = 'mybooks';
require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold mb-0">My Borrowed Books</h2>
        <p class="text-muted small mb-0">Track your book requests and their approval status.</p>
    </div>

    <div class="er-card p-4">
        <?php if ($borrowed_books && mysqli_num_rows($borrowed_books) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Requested On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($book = mysqli_fetch_assoc($borrowed_books)): ?>
                            <tr>
                                <td class="fw-semibold"><?= sanitize($book['title']) ?></td>
                                <td><?= sanitize($book['author'] ?? 'N/A') ?></td>
                                <td><?= sanitize($book['borrowed_date'] ?? 'N/A') ?></td>
                                <td>
                                    <?php if ($book['status'] === 'approved'): ?>
                                        <span class="badge bg-success">APPROVED</span>
                                    <?php elseif ($book['status'] === 'rejected'): ?>
                                        <span class="badge bg-danger">REJECTED</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">PENDING</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-book-bookmark fs-1 text-muted mb-3 d-block"></i>
                <h5 class="text-secondary fw-semibold">No book requests yet</h5>
                <p class="text-muted small">Browse the catalog and request a book to get started.</p>
                <a href="books.php" class="btn btn-er-primary btn-sm mt-2">Browse Catalog</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
