<?php
/**
 * ExaRead/includes/header.php
 * Shared header for public/student-facing pages.
 *
 * IMPORTANT:
 * - Database/session access is loaded by the page before this file.
 * - Authorized administrators are redirected to the admin dashboard so
 *   they cannot browse the normal student-facing site.
 * - Admin pages use admin_panel/includes/admin_header.php instead.
 */

if (function_exists('isAdmin') && isAdmin()) {
    redirect('admin_panel/admin_dashboard.php');
}

$pageTitle  = $pageTitle ?? 'ExaRead — Digital Academic Library';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= sanitize($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg er-navbar py-2">
    <div class="container">
        <a class="navbar-brand text-white er-brand" href="index.php">
            <img src="includes/Exaread1.jpeg" alt="ExaRead logo" class="er-logo me-2">
            <span>ExaRead</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#erNavMenu"
                aria-controls="erNavMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="erNavMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="index.php">
                        <i class="fa-solid fa-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'books' ? 'active' : '' ?>" href="books.php">
                        <i class="fa-solid fa-book me-1"></i>Books
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'exam' ? 'active' : '' ?>" href="exam_corner.php">
                        <i class="fa-solid fa-graduation-cap me-1"></i>Exam Corner
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $activePage === 'about' ? 'active' : '' ?>" href="about.php">
                        <i class="fa-solid fa-circle-info me-1"></i>About
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                            <i class="fa-solid fa-gauge me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'my_books' ? 'active' : '' ?>" href="my_books.php">
                            <i class="fa-solid fa-list-check me-1"></i>My Books
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm" href="logout.php">
                            <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activePage === 'login' ? 'active' : '' ?>" href="login.php">
                            <i class="fa-solid fa-right-to-bracket me-1"></i>Login
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-light btn-sm fw-semibold" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="er-page flex-grow-1">
