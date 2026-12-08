<?php
// ExaRead/logout.php
require_once 'includes/db.php';

// Fully destroy the session so neither user nor admin privileges remain
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_unset();
session_destroy();

// Prevent browser from caching the previous page (helps with back-button)
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

redirect('login.php');
