<?php
// ExaRead/admin_panel/manage_categories.php
require_once '../includes/db.php';
requireAdmin();

$error = '';

// Add category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = sanitize($_POST['category_name'] ?? '');
    $code = sanitize($_POST['course_code'] ?? '');

    if ($name === '' || $code === '') {
        $error = 'Both category name and course code are required.';
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO categories (category_name, course_code) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $name, $code);
        if (!mysqli_stmt_execute($stmt)) {
            $error = 'That course code already exists.';
        } else {
            redirect('manage_categories.php?msg=added');
        }
    }
}

// Delete category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_category_id'])) {
    $id = (int)$_POST['delete_category_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    redirect('manage_categories.php?msg=deleted');
}

// Category list with document counts
$categories = mysqli_fetch_all(mysqli_query($conn, "
    SELECT c.*, (SELECT COUNT(*) FROM documents d WHERE d.category_id = c.id) AS doc_count
    FROM categories c ORDER BY c.category_name
"), MYSQLI_ASSOC);

$pageTitle = 'Manage Categories - ExaRead Admin';
$activeAdmin = 'categories';
require_once 'includes/admin_header.php';
?>

<div class="mb-4">
    <h4 class="fw-bold mb-0">Manage Categories</h4>
    <p class="text-muted small mb-0">Course/category tags used for shared documents.</p>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_GET['msg'] === 'added' ? 'Category added.' : 'Category deleted.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= sanitize($error) ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="ad-card p-4">
            <h6 class="fw-bold mb-3">Add New Category</h6>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Category Name</label>
                    <input type="text" name="category_name" class="form-control" placeholder="e.g. Computer Networks" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Course Code</label>
                    <input type="text" name="course_code" class="form-control" placeholder="e.g. CN401" required>
                </div>
                <button type="submit" name="add_category" value="1" class="btn btn-ad-primary w-100">
                    <i class="fa-solid fa-plus me-1"></i>Add Category
                </button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="ad-card overflow-hidden">
            <div class="table-responsive">
                <table class="table ad-table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Course Code</th>
                            <th class="py-3 px-4">Documents</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No categories yet.</td></tr>
                        <?php else: foreach ($categories as $cat): ?>
                            <tr>
                                <td class="px-4 fw-semibold"><?= sanitize($cat['category_name']) ?></td>
                                <td class="px-4"><span class="badge bg-secondary"><?= sanitize($cat['course_code']) ?></span></td>
                                <td class="px-4"><?= (int)$cat['doc_count'] ?></td>
                                <td class="px-4 text-center">
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this category? Documents in it will also be removed.');">
                                        <input type="hidden" name="delete_category_id" value="<?= $cat['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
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
