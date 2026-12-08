<?php
// ExaRead/login.php
require_once 'includes/db.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin_panel/admin_dashboard.php' : 'dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = $result ? mysqli_fetch_assoc($result) : null;

        if ($user && password_verify($password, $user['password'])) {
            $usernameLower = strtolower(trim($user['username']));
            $isAuthorizedAdmin = ($user['role'] === 'admin')
                && in_array($usernameLower, getAuthorizedAdmins(), true);

            if ($user['role'] === 'admin') {
                // Only the three hard-coded accounts may enter the admin area
                if (!$isAuthorizedAdmin) {
                    $error = 'Access denied. Unauthorized admin account.';
                } else {
                    // Create a clean admin session
                    $_SESSION['user_id']          = $user['id'];
                    $_SESSION['username']         = $user['username'];
                    $_SESSION['role']             = 'admin';
                    $_SESSION['authorized_admin'] = true;
                    redirect('admin_panel/admin_dashboard.php');
                }
            } else {
                // Standard student / normal-user login — never grant admin
                $_SESSION['user_id']          = $user['id'];
                $_SESSION['username']         = $user['username'];
                $_SESSION['role']             = $user['role'] ?: 'student';
                unset($_SESSION['authorized_admin']);
                redirect('dashboard.php');
            }
        } else {
            $error = 'Invalid username/email or password.';
        }
    }
}

$pageTitle = 'Login - ExaRead';
$activePage = 'login';
require_once 'includes/header.php';
?>

<div class="er-auth-wrap">
    <div class="er-auth-card er-card p-4 p-md-5">
        <div class="text-center mb-4">
            <i class="fa-solid fa-book-open-reader fs-1 mb-2" style="color:var(--er-navy);"></i>
            <h3 class="fw-bold mb-0">Welcome Back</h3>
            <p class="text-muted small">Log in to your ExaRead account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= sanitize($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username or Email</label>
                <input type="text" name="username" class="form-control" required value="<?= sanitize($_POST['username'] ?? '') ?>">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-er-primary w-100 py-2 fw-semibold">Login</button>
        </form>

        <p class="text-center small text-muted mt-4 mb-0">
            Don't have an account? <a href="register.php" class="fw-semibold">Register here</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>