<?php
// ExaRead/admin_panel/manage_books.php
require_once '../includes/db.php';
requireAdmin();

$message = '';

// Delete a book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_book_id'])) {
    $id = (int)$_POST['delete_book_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    redirect('manage_books.php?msg=deleted');
}

// Update a book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_book_id'])) {
    $id          = (int)$_POST['edit_book_id'];
    $title       = sanitize($_POST['title'] ?? '');
    $author      = sanitize($_POST['author'] ?? '');
    $category    = sanitize($_POST['category'] ?? '');
    $description = sanitize($_POST['description'] ?? '');

    $stmt = mysqli_prepare($conn, "UPDATE books SET title = ?, author = ?, category = ?, description = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssi", $title, $author, $category, $description, $id);
    mysqli_stmt_execute($stmt);
    redirect('manage_books.php?msg=updated');
}

$books = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM books ORDER BY id DESC"), MYSQLI_ASSOC);

$pageTitle = 'Manage Books - ExaRead Admin';
$activeAdmin = 'books';
require_once 'includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Manage Books</h4>
        <p class="text-muted small mb-0">Edit or remove books from the catalog.</p>
    </div>
    <a href="add_book.php" class="btn btn-ad-primary"><i class="fa-solid fa-plus me-1"></i>Add Book</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_GET['msg'] === 'deleted' ? 'Book deleted.' : 'Book updated.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="ad-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ad-table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-3 px-4">Title</th>
                    <th class="py-3 px-4">Author</th>
                    <th class="py-3 px-4">Category</th>
                    <th class="py-3 px-4">PDF</th>
                    <th class="py-3 px-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No books in the catalog yet.</td></tr>
                <?php else: foreach ($books as $book): ?>
                    <tr>
                        <td class="px-4 fw-semibold"><?= sanitize($book['title']) ?></td>
                        <td class="px-4"><?= sanitize($book['author'] ?? '-') ?></td>
                        <td class="px-4"><?= sanitize($book['category'] ?? '-') ?></td>
                        <td class="px-4">
                            <?php if (!empty($book['pdf_file'])): ?>
                                <span class="badge bg-success">Yes</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">No</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 text-center">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editBook<?= $book['id'] ?>">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this book?');">
                                <input type="hidden" name="delete_book_id" value="<?= $book['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editBook<?= $book['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Edit Book</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="edit_book_id" value="<?= $book['id'] ?>">
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Title</label>
                                            <input type="text" name="title" class="form-control" value="<?= sanitize($book['title']) ?>" required>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Author</label>
                                            <input type="text" name="author" class="form-control" value="<?= sanitize($book['author'] ?? '') ?>">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Category</label>
                                            <input type="text" name="category" class="form-control" value="<?= sanitize($book['category'] ?? '') ?>">
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-semibold">Description</label>
                                            <textarea name="description" class="form-control" rows="3"><?= sanitize($book['description'] ?? '') ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-ad-primary btn-sm">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
