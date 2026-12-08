<?php
// ExaRead/exam_corner.php
require_once 'includes/db.php';

$selected_course  = trim($_GET['course'] ?? '');
$selected_subject = trim($_GET['subject'] ?? '');
$search           = trim($_GET['search'] ?? '');

$sql    = "SELECT * FROM exam_materials WHERE 1=1";
$types  = "";
$params = [];

if ($selected_course !== '') {
    $sql .= " AND course = ?"; $types .= "s"; $params[] = $selected_course;
}
if ($selected_subject !== '') {
    $sql .= " AND subject = ?"; $types .= "s"; $params[] = $selected_subject;
}
if ($search !== '') {
    $sql .= " AND (title LIKE ? OR subject LIKE ? OR course LIKE ?)";
    $term = "%$search%";
    $types .= "sss"; $params[] = $term; $params[] = $term; $params[] = $term;
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$materials_result = mysqli_stmt_get_result($stmt);
$materials = $materials_result ? mysqli_fetch_all($materials_result, MYSQLI_ASSOC) : [];

$pageTitle = 'Exam Corner - ExaRead';
$activePage = 'exam';
require_once 'includes/header.php';
?>

<div class="container py-4">

    <div class="er-hero mb-4 p-4 p-md-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark px-3 py-2 fw-bold text-uppercase mb-2">
                    <i class="fa-solid fa-fire me-1"></i> Student Exam Hub
                </span>
                <h2 class="fw-bold mb-2">Why is Exam Corner Essential For You?</h2>
                <p class="mb-0 opacity-90">
                    Quick access to mid-term papers, final semester question banks, model answers, and unit-wise notes
                    for BCA &amp; Computer Application coursework.
                </p>
            </div>
        </div>
    </div>

    <div class="er-card p-3 mb-4">
        <form method="GET" action="exam_corner.php" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by paper title or topic..." value="<?= sanitize($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="subject" class="form-select">
                    <option value="">All Subjects</option>
                    <?php foreach (['Java','VB.NET','Web Development','DBMS','Data Structures'] as $subj): ?>
                        <option value="<?= sanitize($subj) ?>" <?= $selected_subject === $subj ? 'selected' : '' ?>><?= sanitize($subj) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select name="course" class="form-select">
                    <option value="">All Courses</option>
                    <?php foreach (['BCA','TYBCA','BSc IT'] as $c): ?>
                        <option value="<?= sanitize($c) ?>" <?= $selected_course === $c ? 'selected' : '' ?>><?= sanitize($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-er-primary w-100 fw-semibold"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                <?php if ($search || $selected_course || $selected_subject): ?>
                    <a href="exam_corner.php" class="btn btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="row g-3">
        <?php if (!empty($materials)): ?>
            <?php foreach ($materials as $item): ?>
                <div class="col-12">
                    <div class="er-card er-card-hover p-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light p-3 rounded text-danger fs-3">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold mb-0"><?= sanitize($item['title']) ?></h5>
                                        <span class="er-badge-soft"><?= sanitize($item['subject'] ?? 'General') ?></span>
                                        <span class="badge bg-info text-white"><?= sanitize($item['course'] ?? 'BCA') ?></span>
                                    </div>
                                    <div class="text-muted small">
                                        <span class="badge bg-secondary me-2"><?= sanitize($item['material_type'] ?? 'Question Paper') ?></span>
                                        <i class="fa-regular fa-clock me-1"></i> Uploaded: <?= sanitize(date('M d, Y', strtotime($item['created_at'] ?? 'now'))) ?>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <?php if (!empty($item['file_path'])): ?>
                                    <a href="<?= sanitize($item['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm fw-semibold">
                                        <i class="fa-solid fa-file-arrow-down me-1"></i> View / Download
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary btn-sm fw-semibold" disabled>Not Available</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 er-card">
                <i class="fa-solid fa-folder-open fs-1 text-muted mb-3 d-block"></i>
                <h5 class="text-muted">No examination materials found</h5>
                <p class="text-muted small">Try broadening your search query or subject filters.</p>
                <a href="exam_corner.php" class="btn btn-sm btn-er-primary mt-2">Reset Filters</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
