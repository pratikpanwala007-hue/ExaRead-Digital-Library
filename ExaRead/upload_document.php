<?php
// ExaRead/upload_document.php
require_once 'includes/db.php';
requireLogin();

$categories = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name"), MYSQLI_ASSOC);

$message = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $keywords    = trim($_POST['keywords'] ?? '');

    if ($title === '' || $category_id <= 0) {
        $error = 'Title and category are required.';
    } elseif (!isset($_FILES['document_file']) || $_FILES['document_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please choose a file to upload.';
    } else {
        $allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt'];
        $ext = strtolower(pathinfo($_FILES['document_file']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $error = 'Unsupported file type. Allowed: ' . implode(', ', $allowed);
        } else {
            $uploadDir = 'uploads/documents/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newName  = time() . '_' . uniqid() . '.' . $ext;
            $destPath = $uploadDir . $newName;

            if (move_uploaded_file($_FILES['document_file']['tmp_name'], $destPath)) {
                $fileSize = filesize($destPath);
                $stmt = mysqli_prepare($conn, "
                    INSERT INTO documents (user_id, category_id, title, description, file_path, file_size, keywords, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                mysqli_stmt_bind_param(
                    $stmt, "iisssis",
                    $_SESSION['user_id'], $category_id, $title, $description, $destPath, $fileSize, $keywords
                );
                mysqli_stmt_execute($stmt);
                $message = 'Uploaded! Your document is pending admin approval.';
            } else {
                $error = 'Failed to save the uploaded file.';
            }
        }
    }
}

$pageTitle = 'Share Notes - ExaRead';
$activePage = 'documents';
require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="er-card p-4">
                <h3 class="fw-bold mb-1"><i class="fa-solid fa-cloud-arrow-up me-2" style="color:var(--er-teal);"></i>Share Your Notes</h3>
                <p class="text-muted small mb-4">Upload notes, question papers, or study material for other students. An admin will review it before it goes live.</p>

                <?php if ($message): ?><div class="alert alert-success"><?= sanitize($message) ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= sanitize($error) ?></div><?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" class="form-control" required placeholder="e.g. DBMS Unit 3 Notes">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= sanitize($cat['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Short summary of what this covers..."></textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Keywords (comma separated)</label>
                        <input type="text" name="keywords" class="form-control" placeholder="e.g. normalization, SQL, ER diagram">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">File</label>
                        <input type="file" name="document_file" class="form-control" required accept=".pdf,.doc,.docx,.ppt,.pptx,.txt">
                    </div>
                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-er-primary px-4"><i class="fa-solid fa-upload me-2"></i>Submit for Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
