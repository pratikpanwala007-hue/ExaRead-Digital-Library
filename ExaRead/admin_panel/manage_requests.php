<?php
// ExaRead/admin_panel/manage_requests.php
require_once '../includes/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['request_id'])) {
    $req_id = (int)$_POST['request_id'];
    $action = $_POST['action'] === 'approve' ? 'approved' : 'rejected';

    $stmt = mysqli_prepare($conn, "UPDATE borrowed_books SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $action, $req_id);
    mysqli_stmt_execute($stmt);

    redirect('manage_requests.php?msg=status_updated');
}

$requests_result = mysqli_query($conn, "
    SELECT bb.id, u.username as user_name, u.email, b.title as book_title, bb.status, bb.borrowed_date
    FROM borrowed_books bb
    JOIN users u ON bb.user_id = u.id
    JOIN books b ON bb.book_id = b.id
    ORDER BY bb.id DESC
");

$pageTitle = 'Book Requests - ExaRead Admin';
$activeAdmin = 'requests';
require_once 'includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Book Requests</h4>
        <p class="text-muted small mb-0">Approve or reject student book borrowing requests.</p>
    </div>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'status_updated'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fa-solid fa-circle-check me-2"></i>Request status updated successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="ad-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ad-table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-3 px-4">Student</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Requested Book</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($requests_result && mysqli_num_rows($requests_result) > 0): ?>
                    <?php while ($req = mysqli_fetch_assoc($requests_result)): ?>
                        <tr>
                            <td class="px-4 fw-semibold"><?= sanitize($req['user_name']) ?></td>
                            <td class="px-4 text-muted"><?= sanitize($req['email']) ?></td>
                            <td class="px-4 fw-medium"><?= sanitize($req['book_title']) ?></td>
                            <td class="px-4">
                                <?php if ($req['status'] === 'approved'): ?>
                                    <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>APPROVED</span>
                                <?php elseif ($req['status'] === 'rejected'): ?>
                                    <span class="badge bg-danger"><i class="fa-solid fa-xmark me-1"></i>REJECTED</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock me-1"></i>PENDING</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 text-center">
                                <?php if ($req['status'] === 'pending'): ?>
                                    <form method="POST" class="d-inline-flex gap-2">
                                        <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                        <button type="submit" name="action" value="approve" class="btn btn-sm btn-success fw-semibold">
                                            <i class="fa-solid fa-check me-1"></i>Approve
                                        </button>
                                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger fw-semibold">
                                            <i class="fa-solid fa-xmark me-1"></i>Reject
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small fst-italic">Action Completed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No book requests found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
