<?php
// ExaRead/documents.php — browse approved shared notes/documents
require_once 'includes/db.php';

$message  = '';
$msg_type = '';

// Handle download (must be logged in so we can log it).
// Downloading as a "student" is a user-side action, so we keep admins on
// their own side of the site rather than letting them download from here.
if (isset($_GET['download'])) {
    $doc_id = (int)$_GET['download'];
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    if (isAdmin()) {
        redirect('admin_panel/admin_dashboard.php');
    }
    $stmt = mysqli_prepare($conn, "SELECT * FROM documents WHERE id = ? AND status = 'approved'");
    mysqli_stmt_bind_param($stmt, "i", $doc_id);
    mysqli_stmt_execute($stmt);
    $doc = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($doc) {
        mysqli_query($conn, "UPDATE documents SET download_count = download_count + 1 WHERE id = " . (int)$doc_id);
        $log = mysqli_prepare($conn, "INSERT INTO download_logs (document_id, user_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($log, "ii", $doc_id, $_SESSION['user_id']);
        mysqli_stmt_execute($log);
        redirect($doc['file_path']);
    }
}

// Handle upvote / downvote
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vote_doc_id'], $_POST['vote_type'])) {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
    $doc_id    = (int)$_POST['vote_doc_id'];
    $vote_type = $_POST['vote_type'] === 'upvote' ? 'upvote' : 'downvote';
    $voter_id  = $_SESSION['user_id'];

    $docStmt = mysqli_prepare($conn, "SELECT user_id FROM documents WHERE id = ?");
    mysqli_stmt_bind_param($docStmt, "i", $doc_id);
    mysqli_stmt_execute($docStmt);
    $doc = mysqli_fetch_assoc(mysqli_stmt_get_result($docStmt));

    if ($doc) {
        $owner_id = $doc['user_id'];
        $existing = mysqli_prepare($conn, "SELECT id, vote_type FROM peer_reviews WHERE document_id = ? AND user_id = ?");
        mysqli_stmt_bind_param($existing, "ii", $doc_id, $voter_id);
        mysqli_stmt_execute($existing);
        $prev = mysqli_fetch_assoc(mysqli_stmt_get_result($existing));

        if (!$prev) {
            $ins = mysqli_prepare($conn, "INSERT INTO peer_reviews (document_id, user_id, vote_type) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($ins, "iis", $doc_id, $voter_id, $vote_type);
            mysqli_stmt_execute($ins);
            $delta = $vote_type === 'upvote' ? 1 : -1;
            mysqli_query($conn, "UPDATE users SET reputation_points = reputation_points + ($delta) WHERE id = " . (int)$owner_id);
            $message = 'Thanks for your feedback!';
        } elseif ($prev['vote_type'] !== $vote_type) {
            $upd = mysqli_prepare($conn, "UPDATE peer_reviews SET vote_type = ? WHERE id = ?");
            mysqli_stmt_bind_param($upd, "si", $vote_type, $prev['id']);
            mysqli_stmt_execute($upd);
            $delta = $vote_type === 'upvote' ? 2 : -2;
            mysqli_query($conn, "UPDATE users SET reputation_points = reputation_points + ($delta) WHERE id = " . (int)$owner_id);
            $message = 'Your vote has been updated.';
        } else {
            $message = 'You already cast this vote.';
        }
        $msg_type = 'success';
    }
}

// Search / category filter
$search      = trim($_GET['search'] ?? '');
$category_id = (int)($_GET['category'] ?? 0);

$sql = "SELECT d.*, u.username, c.category_name
        FROM documents d
        JOIN users u ON d.user_id = u.id
        JOIN categories c ON d.category_id = c.id
        WHERE d.status = 'approved'";
$types = ""; $params = [];

if ($search !== '') {
    $sql .= " AND (d.title LIKE ? OR d.keywords LIKE ?)";
    $term = "%$search%"; $types .= "ss"; $params[] = $term; $params[] = $term;
}
if ($category_id > 0) {
    $sql .= " AND d.category_id = ?"; $types .= "i"; $params[] = $category_id;
}
$sql .= " ORDER BY d.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$documents = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);

$categories = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name"), MYSQLI_ASSOC);

$pageTitle = 'Shared Notes - ExaRead';
$activePage = 'documents';
require_once 'includes/header.php';
?>

<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-5 mb-3 mb-md-0">
            <h2 class="fw-bold mb-0">Shared Notes &amp; Documents</h2>
            <p class="text-muted small mb-0">Student-contributed notes, approved by an admin.</p>
        </div>
        <div class="col-md-7 d-flex gap-2 justify-content-md-end">
            <form method="GET" action="documents.php" class="d-flex gap-2 flex-grow-1">
                <input type="text" name="search" class="form-control" placeholder="Search by title or keyword..." value="<?= sanitize($search) ?>">
                <select name="category" class="form-select" style="max-width:200px;">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category_id === (int)$cat['id'] ? 'selected' : '' ?>><?= sanitize($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-er-primary">Go</button>
            </form>
            <?php if (isLoggedIn()): ?>
                <a href="upload_document.php" class="btn btn-er-teal text-nowrap"><i class="fa-solid fa-cloud-arrow-up me-1"></i>Upload</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show"><?= sanitize($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <?php if (empty($documents)): ?>
            <div class="col-12 text-center py-5 er-card">
                <i class="fa-solid fa-file-circle-xmark fs-1 text-muted mb-3 d-block"></i>
                <h5 class="text-muted">No shared documents found.</h5>
                <?php if (isLoggedIn()): ?>
                    <a href="upload_document.php" class="btn btn-sm btn-er-primary mt-2">Be the first to share notes</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($documents as $doc): ?>
                <div class="col-12">
                    <div class="er-card er-card-hover p-3">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-light p-3 rounded text-primary fs-3">
                                    <i class="fa-solid fa-file-lines"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <h5 class="fw-bold mb-0"><?= sanitize($doc['title']) ?></h5>
                                        <span class="er-badge-soft"><?= sanitize($doc['category_name']) ?></span>
                                    </div>
                                    <p class="text-secondary small mb-1"><?= sanitize(substr($doc['description'] ?? '', 0, 140)) ?></p>
                                    <div class="text-muted small">
                                        By <?= sanitize($doc['username']) ?> &middot;
                                        <i class="fa-solid fa-download me-1"></i><?= (int)$doc['download_count'] ?> downloads
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex flex-column gap-2 align-items-end">
                                <a href="documents.php?download=<?= $doc['id'] ?>" class="btn btn-outline-primary btn-sm fw-semibold">
                                    <i class="fa-solid fa-download me-1"></i>Download
                                </a>
                                <?php if (isLoggedIn()): ?>
                                    <div class="d-flex gap-1">
                                        <form method="POST">
                                            <input type="hidden" name="vote_doc_id" value="<?= $doc['id'] ?>">
                                            <input type="hidden" name="vote_type" value="upvote">
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Upvote"><i class="fa-solid fa-thumbs-up"></i></button>
                                        </form>
                                        <form method="POST">
                                            <input type="hidden" name="vote_doc_id" value="<?= $doc['id'] ?>">
                                            <input type="hidden" name="vote_type" value="downvote">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Downvote"><i class="fa-solid fa-thumbs-down"></i></button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
