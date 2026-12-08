<?php
// ExaRead/admin_panel/manage_exam_materials.php
require_once '../includes/db.php';
requireAdmin();

$message = '';
$error   = '';

// Add material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_material'])) {
    $title         = sanitize($_POST['title'] ?? '');
    $course        = sanitize($_POST['course'] ?? '');
    $subject       = sanitize($_POST['subject'] ?? '');
    $material_type = sanitize($_POST['material_type'] ?? '');

    if ($title === '') {
        $error = 'Title is required.';
    } elseif (!isset($_FILES['material_file']) || $_FILES['material_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please choose a PDF file to upload.';
    } else {
        $ext = strtolower(pathinfo($_FILES['material_file']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') {
            $error = 'Only PDF files are allowed.';
        } else {
            $dir = '../uploads/exam_materials/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $newName = time() . '_' . uniqid() . '.pdf';

            if (move_uploaded_file($_FILES['material_file']['tmp_name'], $dir . $newName)) {
                $filePath = 'uploads/exam_materials/' . $newName;
                $stmt = mysqli_prepare($conn, "INSERT INTO exam_materials (title, course, subject, material_type, file_path) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "sssss", $title, $course, $subject, $material_type, $filePath);
                mysqli_stmt_execute($stmt);
                redirect('manage_exam_materials.php?msg=added');
            } else {
                $error = 'Failed to save the uploaded file.';
            }
        }
    }
}

// Delete material
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_material_id'])) {
    $id = (int)$_POST['delete_material_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM exam_materials WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    redirect('manage_exam_materials.php?msg=deleted');
}

$materials = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM exam_materials ORDER BY id DESC"), MYSQLI_ASSOC);

$pageTitle = 'Exam Materials - ExaRead Admin';
$activeAdmin = 'exam';
require_once 'includes/admin_header.php';
?>

<div class="mb-4">
    <h4 class="fw-bold mb-0">Manage Exam Materials</h4>
    <p class="text-muted small mb-0">Upload previous-year papers, question banks, and notes for the Exam Corner.</p>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_GET['msg'] === 'added' ? 'Material uploaded.' : 'Material deleted.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= sanitize($error) ?></div><?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="ad-card p-4">
            <h6 class="fw-bold mb-3">Upload New Material</h6>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. DBMS Mid-Term 2025">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Course</label>
                    <select name="course" class="form-select">
                        <option value="BCA">BCA</option>
                        <option value="TYBCA">TYBCA</option>
                        <option value="BSc IT">BSc IT</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Subject</label>
                    <select name="subject" class="form-select">
                        <option value="Java">Java Programming</option>
                        <option value="VB.NET">VB.NET</option>
                        <option value="Web Development">Web Development / PHP</option>
                        <option value="DBMS">Database Management Systems</option>
                        <option value="Data Structures">Data Structures</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Material Type</label>
                    <select name="material_type" class="form-select">
                        <option value="Question Paper">Question Paper</option>
                        <option value="IMP Questions">IMP Question Bank</option>
                        <option value="Notes">Faculty Notes</option>
                        <option value="Model Answer">Model Answer</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">PDF File</label>
                    <input type="file" name="material_file" class="form-control" accept=".pdf" required>
                </div>
                <button type="submit" name="add_material" value="1" class="btn btn-ad-primary w-100">
                    <i class="fa-solid fa-upload me-1"></i>Upload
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
                            <th class="py-3 px-4">Title</th>
                            <th class="py-3 px-4">Course / Subject</th>
                            <th class="py-3 px-4">Type</th>
                            <th class="py-3 px-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($materials)): ?>
                            <tr><td colspan="4" class="text-center py-4 text-muted">No exam materials uploaded yet.</td></tr>
                        <?php else: foreach ($materials as $m): ?>
                            <tr>
                                <td class="px-4 fw-semibold"><?= sanitize($m['title']) ?></td>
                                <td class="px-4"><?= sanitize($m['course']) ?> / <?= sanitize($m['subject']) ?></td>
                                <td class="px-4"><span class="badge bg-secondary"><?= sanitize($m['material_type']) ?></span></td>
                                <td class="px-4 text-center">
                                    <a href="../<?= sanitize($m['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-eye"></i></a>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this material?');">
                                        <input type="hidden" name="delete_material_id" value="<?= $m['id'] ?>">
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
