<?php
// ExaRead/about.php
require_once 'includes/db.php';

$pageTitle = 'About Us - ExaRead';
$activePage = 'about';
require_once 'includes/header.php';
?>

<section class="er-hero text-center mb-5">
    <div class="container">
        <span class="badge bg-light text-dark px-3 py-2 rounded-pill fw-bold text-uppercase mb-3">
            TYBCA Academic Prototype Project
        </span>
        <h1 class="display-5 fw-bold">About ExaRead</h1>
        <p class="lead mx-auto opacity-90" style="max-width:640px;">
            A web-based e-library &amp; study material management system built for BCA final-year coursework.
        </p>
        <div class="mt-3">
            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                <i class="fa-solid fa-folder-open me-1"></i> Group Project No: 308
            </span>
        </div>
    </div>
</section>

<div class="container mb-5">

    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="er-card p-4 text-center">
                <h3 class="fw-bold mb-3">Project Overview</h3>
                <p class="text-secondary mb-0">
                    ExaRead streamlines academic library management for students and faculty. Built as a functional
                    PHP &amp; MySQL prototype, it lets students browse books, request access, share notes with peers,
                    and access exam-focused study resources, while giving administrators a central control panel to
                    manage the whole catalog.
                </p>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <h2 class="fw-bold">Our Project Team</h2>
        <p class="text-muted">TYBCA Students — Group 308</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4">
            <div class="er-card text-center p-4 h-100">
                <div class="er-avatar-circle">P</div>
                <h4 class="fw-bold mb-1">Pratik</h4>
                <p class="text-muted small fw-semibold mb-2"></p>
                <div class="mb-3">
                    <span class="er-badge-soft me-1">Team Leader</span>
                    <span class="er-badge-soft me-1">Backend Coder</span>
                    <span class="er-badge-soft">Frontend Coder</span>
                </div>
                <p class="text-secondary small mt-2 mb-0">
                    Project leadership, core application architecture, frontend integration, and overall code execution.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="er-card text-center p-4 h-100">
                <div class="er-avatar-circle" style="background-color:#1abc9c;">T</div>
                <h4 class="fw-bold mb-1">Tirth</h4>
                <p class="text-muted small fw-semibold mb-2"></p>
                <div class="mb-3">
                    <span class="er-badge-soft me-1">Backend Logic</span>
                    <span class="er-badge-soft me-1">CSS &amp; Styling</span>
                    <span class="er-badge-soft">Core Functions</span>
                </div>
                <p class="text-secondary small mt-2 mb-0">
                    UI/UX styling, core application functions, and supporting backend processing logic.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="er-card text-center p-4 h-100">
                <div class="er-avatar-circle" style="background-color:#e67e22;">V</div>
                <h4 class="fw-bold mb-1">Vivak</h4>
                <p class="text-muted small fw-semibold mb-2"></p>
                <div class="mb-3">
                    <span class="er-badge-soft me-1">Database Specialist</span>
                    <span class="er-badge-soft">Backend Developer</span>
                </div>
                <p class="text-secondary small mt-2 mb-0">
                    Relational database architecture, SQL query optimization, and database-backend integration.
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
