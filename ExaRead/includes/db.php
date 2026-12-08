<?php
/**
 * ExaRead/includes/db.php
 * Single shared connection + helper functions.
 * Every page in the project includes ONLY this file for DB/session access
 * (replaces the old duplicate config.php / db_connect.php files).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Credentials live in includes/config.php (NOT committed to Git).
// Copy includes/config.sample.php to includes/config.php and edit it.
// If config.php is missing we fall back to the default XAMPP/WAMP settings.
$configFile = __DIR__ . '/config.php';
if (file_exists($configFile)) {
    require_once $configFile;
}
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_NAME') || define('DB_NAME', 'elibrary_db');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');

// --- MySQLi connection (used by most pages) ---------------------------------
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

// --- PDO connection (available if a page prefers prepared PDO calls) -------
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    $pdo = null;
}

/** Redirect helper */
function redirect(string $url): void {
    header("Location: " . $url);
    exit;
}

/** Sanitize/escape output */
function sanitize(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/** The only three usernames authorized as administrators. Case-insensitive. */
function getAuthorizedAdmins(): array {
    return ['pratik', 'tirth', 'vivak'];
}

/** Is a user currently logged in? */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Is the current user an authorized admin?
 * Requires BOTH:
 *   1. session role === 'admin'
 *   2. session username is exactly one of the three approved accounts
 * This prevents any account that somehow obtained role=admin from accessing the panel.
 */
function isAdmin(): bool {
    if (($_SESSION['role'] ?? '') !== 'admin') {
        return false;
    }
    $username = strtolower(trim($_SESSION['username'] ?? ''));
    return in_array($username, getAuthorizedAdmins(), true);
}

/**
 * Require the visitor to be logged in AND be a normal student/user.
 * Used on every student-only page (dashboard.php, my_books.php, upload_document.php, etc).
 *
 * - Not logged in at all  -> bounce to login.php
 * - Logged in as an authorized ADMIN -> bounce to the admin panel instead of showing the
 *   student page. Admin accounts are for managing the site, not for using the
 *   student side, so they are never allowed to sit on these pages.
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        redirect(basePath() . 'login.php');
    }

    if (isAdmin()) {
        redirect(basePath() . 'admin_panel/admin_dashboard.php');
    }
}

/**
 * Require the visitor to be an authorized admin, or bounce away.
 * Centralized check used by every admin_panel/*.php page.
 * Also sends basic no-cache headers so browser back-button is less likely
 * to re-show protected content after logout.
 */
function requireAdmin(): void {
    if (!isLoggedIn() || !isAdmin()) {
        // Clear any partial/invalid session state for safety
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && !isAdmin()) {
            // Someone has role=admin but is not in the authorized list
            session_unset();
            session_destroy();
        }
        redirect('../login.php');
    }

    // Prevent caching of admin pages
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

/** Path prefix helper: '' when at site root, '../' when inside admin_panel/user_panel */
function basePath(): string {
    $dir = basename(dirname($_SERVER['SCRIPT_NAME']));
    return in_array($dir, ['admin_panel', 'user_panel'], true) ? '../' : '';
}
