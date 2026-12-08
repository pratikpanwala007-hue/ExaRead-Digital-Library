<?php
// ExaRead/admin_panel/manage_documents.php
require_once '../includes/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['doc_id'])) {
    $id = (int)$_POST['doc_id'];

    if ($_POST['action'] === 'delete') {
        $stmt = mysqli_prepare($conn, "DELETE FROM documents WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        redirect('manage_documents.php?msg=deleted');
    } else {
        $status = $_POST['action'] === 'approve' ? 'approved' : 'rejected';
        $stmt = mysqli_prepare($conn, "UPDATE documents SET status = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        mysqli_stmt_execute($stmt);
        redirect('manage_documents.php?msg=updated');
    }
}

$filter = $_GET['status'] ?? 'pending';
$allowed = ['pending', 'approved', 'rejected', 'all'];
if (!in_array($filter, $allowed, true)) $filter = 'pending';

$sql = "SELECT d.*, u.username, c.category_name FROM documents d
        JOIN users u ON d.user_id = u.id
        JOIN categories c ON d.category_id = c.id";
if ($filter !== 'all') {
    $sql .= " WHERE d.status = '" . mysqli_real_escape_string($conn, $filter) . "'";
}
$sql .= " ORDER BY d.created_at DESC";

$documents = mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);

$pageTitle = 'Manage Documents - ExaRead Admin';
$activeAdmin = 'documents';
require_once 'includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0">Manage Documents</h4>
        <p class="text-muted small mb-0">Review student-submitted notes and study material.</p>
    </div>
    <div class="btn-group">
        <?php foreach (['pending'=>'Pending','approved'=>'Approved','rejected'=>'Rejected','all'=>'All'] as $key=>$label): ?>
            <a href="manage_documents.php?status=<?= $key ?>" class="btn btn-sm <?= $filter===$key ? 'btn-ad-primary' : 'btn-outline-secondary' ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_GET['msg'] === 'deleted' ? 'Document deleted.' : 'Document status updated.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="ad-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ad-table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-3 px-4">Title</th>
                    <th class="py-3 px-4">Uploaded By</th>
                    <th class="py-3 px-4">Category</th>
                    <th class="py-3 px-4">Downloads</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($documents)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No documents found.</td></tr>
                <?php else: foreach ($documents as $doc): ?>
                    <tr>
                        <td class="px-4 fw-semibold"><?= sanitize($doc['title']) ?></td>
                        <td class="px-4"><?= sanitize($doc['username']) ?></td>
                        <td class="px-4"><span class="badge bg-secondary"><?= sanitize($doc['category_name']) ?></span></td>
                        <td class="px-4"><?= (int)$doc['download_count'] ?></td>
                        <td class="px-4">
                            <?php if ($doc['status']==='approved'): ?><span class="badge bg-success">Approved</span>
                            <?php elseif ($doc['status']==='rejected'): ?><span class="badge bg-danger">Rejected</span>
                            <?php else: ?><span class="badge bg-warning text-dark">Pending</span><?php endif; ?>
                        </td>
                        <td class="px-4 text-center">
                            <a href="../<?= sanitize($doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Preview file"><i class="fa-solid fa-eye"></i></a>
                            <?php if ($doc['status'] !== 'approved'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="doc_id" value="<?= $doc['id'] ?>">
                                    <button type="submit" name="action" value="approve" class="btn btn-sm btn-success"><i class="fa-solid fa-check"></i></button>
                                </form>
                            <?php endif; ?>
                            <?php if ($doc['status'] !== 'rejected'): ?>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="doc_id" value="<?= $doc['id'] ?>">
                                    <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger"><i class="fa-solid fa-xmark"></i></button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Delete this document permanently?');">
                                <input type="hidden" name="doc_id" value="<?= $doc['id'] ?>">
                                <button type="submit" name="action" value="delete" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
