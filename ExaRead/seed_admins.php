<?php
/**
 * ExaRead/seed_admins.php
 *
 * WHY THIS FILE EXISTS:
 * ExaRead no longer lets anyone sign up as an admin from register.php
 * (no more role dropdown, no more admin secret key). Instead the site is
 * meant to ship with exactly 3 fixed admin accounts. This script creates
 * those 3 accounts directly in the database.
 *
 * HOW TO USE IT:
 * 1. Open this file's URL once in your browser, e.g.
 *      http://localhost/ExaRead/seed_admins.php
 *    (or run it once from the command line: php seed_admins.php)
 * 2. It will create the 3 accounts below if they don't exist yet, or
 *    reset their password + make sure their role is 'admin' if they do
 *    already exist (so it is always safe to run again).
 * 3. Delete this file afterwards (or at least move it outside the web
 *    root) — a public script that can (re)set admin passwords should
 *    not stay reachable on a live site.
 */

require_once 'includes/db.php';

// The 3 fixed admins. Passwords are NOT stored in this file (so they never
// end up on GitHub). Set them in includes/config.php, e.g.:
//   define('ADMIN_SEED_PASSWORDS', ['pratik' => '...', 'tirth' => '...', 'vivak' => '...']);
if (!defined('ADMIN_SEED_PASSWORDS')) {
    header('Content-Type: text/plain');
    die("ADMIN_SEED_PASSWORDS is not set.\nCopy includes/config.sample.php to includes/config.php and set the admin passwords first.\n");
}
$seedPasswords = ADMIN_SEED_PASSWORDS;
$admins = [];
foreach (['pratik', 'tirth', 'vivak'] as $u) {
    if (empty($seedPasswords[$u]) || strlen($seedPasswords[$u]) < 8) {
        header('Content-Type: text/plain');
        die("Password for '$u' is missing or shorter than 8 characters in ADMIN_SEED_PASSWORDS.\n");
    }
    $admins[] = ['username' => $u, 'email' => $u . '@exaread.local', 'password' => $seedPasswords[$u]];
}

$summary = [];

foreach ($admins as $admin) {

    // Hash the password the same way login.php checks it (password_verify
    // against a bcrypt hash) — never store plain-text passwords.
    $hashed = password_hash($admin['password'], PASSWORD_BCRYPT);

    // Does this username already exist?
    $check = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($check, "s", $admin['username']);
    mysqli_stmt_execute($check);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
    mysqli_stmt_close($check);

    if ($existing) {
        // Already there: just make sure the password + role are correct.
        // This makes the script safe to re-run any time.
        $update = mysqli_prepare(
            $conn,
            "UPDATE users SET password = ?, role = 'admin' WHERE id = ?"
        );
        mysqli_stmt_bind_param($update, "si", $hashed, $existing['id']);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);

        $summary[] = "{$admin['username']}: already existed — password reset & role confirmed as admin.";
    } else {
        // Not there yet: create it directly as an admin.
        $insert = mysqli_prepare(
            $conn,
            "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')"
        );
        mysqli_stmt_bind_param($insert, "sss", $admin['username'], $admin['email'], $hashed);
        mysqli_stmt_execute($insert);
        mysqli_stmt_close($insert);

        $summary[] = "{$admin['username']}: created as a new admin account.";
    }
}

header('Content-Type: text/plain');
echo "ExaRead admin seeding complete:\n\n";
foreach ($summary as $line) {
    echo "- $line\n";
}
echo "\nYou can now log in with pratik / tirth / vivak using the passwords\n";
echo "you set in ADMIN_SEED_PASSWORDS (includes/config.php). Delete this file now.\n";
