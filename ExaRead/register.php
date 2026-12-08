<?php
// ExaRead/register.php
require_once 'includes/db.php';

if (isLoggedIn()) {
    redirect(isAdmin() ? 'admin_panel/admin_dashboard.php' : 'dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Role is strictly hardcoded to 'student'
    $role = 'student';

    // Authorized admin username list
    $reservedAdmins = ['pratik', 'tirth', 'vivak'];

    // Validate required fields
    if (empty($username) || empty($email) || empty($password)) {

        $error = 'Please fill in all required fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (in_array(strtolower($username), $reservedAdmins)) {

        // Prevent users from taking protected admin usernames
        $error = 'This username is reserved and cannot be registered.';

    } else {

        /*
         * STEP 1: Check whether username or email already exists.
         */
        $stmt = mysqli_prepare(
            $conn,
            "SELECT id FROM users WHERE username = ? OR email = ?"
        );

        if ($stmt === false) {
            die("Database Error while checking user: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "ss",
            $username,
            $email
        );

        if (!mysqli_stmt_execute($stmt)) {
            die("Database Error while executing user check: " . mysqli_stmt_error($stmt));
        }

        $result = mysqli_stmt_get_result($stmt);

        if ($result === false) {
            die("Database Error while getting result: " . mysqli_stmt_error($stmt));
        }

        if (mysqli_num_rows($result) > 0) {

            $error = 'Username or Email is already registered.';

        }

        mysqli_stmt_close($stmt);


        /*
         * STEP 2: Create the account.
         */
        if (empty($error)) {

            $hashed_password = password_hash(
                $password,
                PASSWORD_BCRYPT
            );

            if ($hashed_password === false) {
                $error = 'Unable to secure your password. Please try again.';
            } else {

                $insert_stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO users (username, email, password, role)
                     VALUES (?, ?, ?, ?)"
                );

                if ($insert_stmt === false) {
                    die("Database Error while creating account: " . mysqli_error($conn));
                }

                mysqli_stmt_bind_param(
                    $insert_stmt,
                    "ssss",
                    $username,
                    $email,
                    $hashed_password,
                    $role
                );

                if (mysqli_stmt_execute($insert_stmt)) {

                    mysqli_stmt_close($insert_stmt);

                    redirect('login.php?registered=success');

                } else {

                    $error = 'Registration failed: ' . mysqli_stmt_error($insert_stmt);

                    mysqli_stmt_close($insert_stmt);
                }
            }
        }
    }
}

$pageTitle = 'Register - ExaRead';
$activePage = 'register';

require_once 'includes/header.php';
?>

<div class="er-auth-wrap">
    <div class="er-auth-card er-card p-4 p-md-5">

        <div class="text-center mb-4">
            <i class="fa-solid fa-book-open-reader fs-1 mb-2" style="color:var(--er-navy);"></i>
            <h3 class="fw-bold mb-0">Create Your Account</h3>
            <p class="text-muted small">Join ExaRead to access study materials and library books</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small">
                <?= sanitize($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <!-- Username -->
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    required
                    value="<?= sanitize($_POST['username'] ?? '') ?>"
                >
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    required
                    value="<?= sanitize($_POST['email'] ?? '') ?>"
                >
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label fw-semibold small">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="btn btn-er-primary w-100 py-2 fw-semibold"
            >
                Create Account
            </button>

        </form>

        <p class="text-center small text-muted mt-4 mb-0">
            Already have an account?
            <a href="login.php" class="fw-semibold">Sign in here</a>
        </p>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>