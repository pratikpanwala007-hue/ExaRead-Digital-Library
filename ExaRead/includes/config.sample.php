<?php
/**
 * Copy this file to includes/config.php and edit the values.
 * includes/config.php is listed in .gitignore and must NEVER be committed.
 */

// --- Database -------------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'elibrary_db');
define('DB_USER', 'root');
define('DB_PASS', '');            // XAMPP default is empty

// --- One-time admin seeding (used only by seed_admins.php) ----------------
// Choose strong passwords (8+ characters). Delete seed_admins.php after use.
define('ADMIN_SEED_PASSWORDS', [
    'pratik' => 'CHANGE_ME_pratik',
    'tirth'  => 'CHANGE_ME_tirth',
    'vivak'  => 'CHANGE_ME_vivak',
]);
