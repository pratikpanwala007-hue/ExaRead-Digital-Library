<?php
// ExaRead/admin_panel/manage_users.php
require_once '../includes/db.php';
requireAdmin();

/**
 * Admin privileges are permanently restricted to the three authorized accounts
 * (Pratik, Tirth, Vivak). This page no longer allows promoting any user to admin.
 * We only allow demoting an unauthorized account that somehow has role=admin,
 * and we protect the three reserved usernames from deletion or role changes.
 */

// Demote only (never promote). Used if an old/unauthorized account still has role=admin.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['demote_user_id'])) {
    $id = (int)$_POST['demote_user_id'];
    if ($id !== (int)$_SESSION['user_id']) {
        $stmt = mysqli_prepare($conn, "SELECT username, role FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($u && $u['role'] === 'admin') {
            $uname = strtolower(trim($u['username']));
            // Never demote the three authorized admins
            if (!in_array($uname, getAuthorizedAdmins(), true)) {
                $upd = mysqli_prepare($conn, "UPDATE users SET role = 'student' WHERE id = ?");
                mysqli_stmt_bind_param($upd, "i", $id);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            }
        }
    }
    redirect('manage_users.php?msg=updated');
}

// Delete user — never delete an authorized admin account
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user_id'])) {
    $id = (int)$_POST['delete_user_id'];
    if ($id !== (int)$_SESSION['user_id']) {
        $stmt = mysqli_prepare($conn, "SELECT username FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($u) {
            $uname = strtolower(trim($u['username']));
            if (!in_array($uname, getAuthorizedAdmins(), true)) {
                $del = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
                mysqli_stmt_bind_param($del, "i", $id);
                mysqli_stmt_execute($del);
                mysqli_stmt_close($del);
            }
        }
    }
    redirect('manage_users.php?msg=deleted');
}

$users = mysqli_fetch_all(mysqli_query($conn, "
    SELECT u.*,
        (SELECT COUNT(*) FROM borrowed_books bb WHERE bb.user_id = u.id) AS book_requests,
        (SELECT COUNT(*) FROM documents d WHERE d.user_id = u.id) AS docs_uploaded
    FROM users u ORDER BY u.id
"), MYSQLI_ASSOC);

$pageTitle = 'Manage Users - ExaRead Admin';
$activeAdmin = 'users';
require_once 'includes/admin_header.php';
?>

<div class="mb-4">
    <h4 class="fw-bold mb-0">Manage Users</h4>
    <p class="text-muted small mb-0">View members and remove non-admin accounts. Admin privileges are permanently limited to Pratik, Tirth and Vivak.</p>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_GET['msg'] === 'deleted' ? 'User deleted.' : 'User updated.' ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="ad-card overflow-hidden">
    <div class="table-responsive">
        <table class="table ad-table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-3 px-4">Username</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4">Reputation</th>
                    <th class="py-3 px-4">Requests</th>
                    <th class="py-3 px-4">Uploads</th>
                    <th class="py-3 px-4">Joined</th>
                    <th class="py-3 px-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="px-4 fw-semibold"><?= sanitize($u['username']) ?><?= $u['id']===(int)$_SESSION['user_id'] ? ' <span class="badge bg-info">You</span>' : '' ?></td>
                        <td class="px-4 text-muted"><?= sanitize($u['email']) ?></td>
                        <td class="px-4">
                            <?php if ($u['role']==='admin'): ?><span class="badge bg-dark">Admin</span>
                            <?php else: ?><span class="badge bg-secondary">Student</span><?php endif; ?>
                        </td>
                        <td class="px-4"><?= (int)$u['reputation_points'] ?></td>
                        <td class="px-4"><?= (int)$u['book_requests'] ?></td>
                        <td class="px-4"><?= (int)$u['docs_uploaded'] ?></td>
                        <td class="px-4 text-muted small"><?= sanitize(date('M d, Y', strtotime($u['created_at']))) ?></td>
                        <td class="px-4 text-center">
                            <?php
                            $isSelf = $u['id'] === (int)$_SESSION['user_id'];
                            $unameLower = strtolower(trim($u['username']));
                            $isProtectedAdmin = in_array($unameLower, getAuthorizedAdmins(), true);
                            ?>
                            <?php if ($isSelf || $isProtectedAdmin): ?>
                                <span class="text-muted small fst-italic"><?= $isSelf ? '—' : 'Protected' ?></span>
                            <?php else: ?>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <!-- Only demote unauthorized accounts that still have role=admin -->
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Demote this unauthorized account to student?');">
                                        <input type="hidden" name="demote_user_id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Demote to student">
                                            <i class="fa-solid fa-user-minus"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this user permanently?');">
                                    <input type="hidden" name="delete_user_id" value="<?= $u['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
