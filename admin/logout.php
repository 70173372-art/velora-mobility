<?php
// admin/logout.php - Logs the admin out
require_once '../includes/functions.php';

unset($_SESSION['admin'], $_SESSION['admin_name']);
session_regenerate_id(true);
flash('success', 'You have been logged out.');
redirect('login.php');
