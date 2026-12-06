<?php
// logout.php - Logs the visitor out (the admin session is separate and stays untouched)
require_once 'includes/functions.php';

unset($_SESSION['user_id'], $_SESSION['user_name']);
session_regenerate_id(true);
flash('success', 'You have been logged out.');
redirect('index.php');
