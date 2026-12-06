<?php
// admin/includes/auth.php - put this at the top of EVERY admin page (except login.php).
// If the admin is not logged in, send them to the login page.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
