<?php
/**
 * ExaRead/admin_panel/includes/admin_header.php
 * Shared header + sidebar for every ADMIN page.
 */

$pageTitle   = $pageTitle ?? 'Admin Panel - ExaRead';
$activeAdmin = $activeAdmin ?? '';

$navItems = [
    'dashboard'  => ['admin_dashboard.php',       'fa-gauge',          'Dashboard'],
    'requests'   => ['manage_requests.php',       'fa-list-check',     'Book Requests'],
    'books'      => ['manage_books.php',          'fa-book',           'Manage Books'],
    'add_book'   => ['add_book.php',              'fa-plus',           'Add Book'],
    'documents'  => ['manage_documents.php',      'fa-file-lines',     'Manage Documents'],
    'categories' => ['manage_categories.php',     'fa-tags',           'Categories'],
    'exam'       => ['manage_exam_materials.php', 'fa-graduation-cap', 'Exam Materials'],
    'users'      => ['manage_users.php',          'fa-users',           'Users'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= sanitize($pageTitle) ?></title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    >

    <link rel="stylesheet" href="admin.css">

    <!-- Admin Navigation Logo Fix -->
    <style>
        /* Brand container */
        .ad-brand {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            width: 100% !important;
            min-height: 55px !important;
            overflow: hidden !important;
            white-space: nowrap !important;
            box-sizing: border-box !important;
        }

        /* Logo */
        .ad-brand img {
            width: 42px !important;
            height: 42px !important;
            min-width: 42px !important;
            max-width: 42px !important;
            min-height: 42px !important;
            max-height: 42px !important;

            object-fit: cover !important;
            object-position: center !important;

            display: block !important;
            flex: 0 0 42px !important;

            border-radius: 50% !important;
        }

        /* ExaRead text */
        .ad-brand {
            font-size: 24px !important;
            font-weight: 800 !important;
        }

        .ad-brand span {
            color: #f39c12 !important;
            margin-left: 2px !important;
        }

        /* Mobile logo */
        .offcanvas .ad-brand {
            width: auto !important;
            max-width: 80% !important;
        }

        .offcanvas .ad-brand img {
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            max-width: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            flex-basis: 40px !important;
        }
    </style>
</head>

<body class="admin-body">

<div class="d-flex">

    <!-- =========================
         DESKTOP SIDEBAR
    ========================== -->
    <aside class="ad-sidebar d-none d-lg-block">

        <a href="admin_dashboard.php" class="ad-brand text-decoration-none">

          <!--  <img
                src="Exaread1.png"
                alt="ExaRead Logo"
            >-->

            <strong>ExaRead</strong>
            <span>Admin</span>

        </a>

        <div class="ad-section-label">
            Management
        </div>

        <ul class="nav flex-column">

            <?php foreach ($navItems as $key => [$href, $icon, $label]): ?>

                <li class="nav-item">

                    <a
                        class="nav-link <?= $activeAdmin === $key ? 'active' : '' ?>"
                        href="<?= htmlspecialchars($href) ?>"
                    >

                        <i class="fa-solid <?= htmlspecialchars($icon) ?>"></i>

                        <?= htmlspecialchars($label) ?>

                    </a>

                </li>

            <?php endforeach; ?>

        </ul>

        <div class="ad-section-label">
            Account
        </div>

        <ul class="nav flex-column mb-3">

            <li class="nav-item">

                <a class="nav-link" href="../logout.php">

                    <i class="fa-solid fa-right-from-bracket"></i>

                    Logout

                </a>

            </li>

        </ul>

    </aside>


    <!-- =========================
         MAIN CONTENT
    ========================== -->
    <div class="flex-grow-1">

        <!-- TOP BAR -->
        <div class="ad-topbar d-flex justify-content-between align-items-center">

            <button
                class="btn btn-sm btn-outline-secondary d-lg-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#adMobileNav"
            >
                <i class="fa-solid fa-bars"></i>
            </button>

            <h5 class="fw-bold mb-0 d-none d-lg-block">
                Admin Control Panel
            </h5>

            <div class="d-flex align-items-center gap-2">

                <span class="text-muted small">
                    Signed in as
                </span>

                <span class="fw-semibold">
                    <?= sanitize($_SESSION['username'] ?? 'Admin') ?>
                </span>

                <span class="badge bg-dark">
                    ADMIN
                </span>

            </div>

        </div>


        <!-- =========================
             MOBILE OFFCANVAS
        ========================== -->
        <div
            class="offcanvas offcanvas-start ad-sidebar text-white d-lg-none"
            tabindex="-1"
            id="adMobileNav"
        >

            <div class="offcanvas-header">

                <a
                    href="admin_dashboard.php"
                    class="ad-brand text-decoration-none mb-0"
                >

                    <img
                        src="../../includes/Exaread1.png"
                        alt="ExaRead Logo"
                    >

                    <strong>ExaRead</strong>
                    <span>Admin</span>

                </a>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="offcanvas"
                ></button>

            </div>


            <div class="offcanvas-body p-0">

                <ul class="nav flex-column">

                    <?php foreach ($navItems as $key => [$href, $icon, $label]): ?>

                        <li class="nav-item">

                            <a
                                class="nav-link <?= $activeAdmin === $key ? 'active' : '' ?>"
                                href="<?= htmlspecialchars($href) ?>"
                            >

                                <i class="fa-solid <?= htmlspecialchars($icon) ?>"></i>

                                <?= htmlspecialchars($label) ?>

                            </a>

                        </li>

                    <?php endforeach; ?>


                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="../logout.php"
                        >

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Logout

                        </a>

                    </li>

                </ul>

            </div>

        </div>


        <!-- =========================
             PAGE CONTENT STARTS HERE
        ========================== -->
        <main class="container-fluid p-4">