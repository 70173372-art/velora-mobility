<?php
// admin/includes/admin_header.php - admin layout with the side menu.
// Set $page_title first. Set $hide_sidebar = true for the login page.
$page_title = $page_title ?? 'Admin';
$hide_sidebar = $hide_sidebar ?? false;
$current = basename($_SERVER['PHP_SELF']);

// Which menu item is highlighted
$group = [
    'dashboard.php' => 'dashboard', 'cars.php' => 'cars', 'add-car.php' => 'cars', 'edit-car.php' => 'cars',
    'categories.php' => 'categories', 'bookings.php' => 'bookings', 'messages.php' => 'messages', 'users.php' => 'users',
];
$on = $group[$current] ?? '';

$pending = 0;
if (!$hide_sidebar) {
    $pending = (int)$conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetch_row()[0];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($page_title) ?> | Admin | <?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="admin <?= $hide_sidebar ? 'admin-login' : '' ?>">
<?php if (!$hide_sidebar): ?>
<div class="admin-layout">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="logo logo-light" href="dashboard.php"><?= icon('car', 24) ?><span><?= SITE_NAME ?> Admin</span></a>
        <nav aria-label="Admin">
            <a href="dashboard.php" class="<?= $on === 'dashboard' ? 'active' : '' ?>"><?= icon('grid') ?> Dashboard</a>
            <a href="cars.php" class="<?= $on === 'cars' ? 'active' : '' ?>"><?= icon('car') ?> Cars</a>
            <a href="categories.php" class="<?= $on === 'categories' ? 'active' : '' ?>"><?= icon('folder') ?> Categories</a>
            <a href="bookings.php" class="<?= $on === 'bookings' ? 'active' : '' ?>"><?= icon('calendar') ?> Bookings
                <?php if ($pending > 0): ?><span class="count-pill"><?= $pending ?></span><?php endif; ?></a>
            <a href="messages.php" class="<?= $on === 'messages' ? 'active' : '' ?>"><?= icon('mail') ?> Messages</a>
            <a href="users.php" class="<?= $on === 'users' ? 'active' : '' ?>"><?= icon('users') ?> Customers</a>
            <a href="../index.php" target="_blank" rel="noopener"><?= icon('globe') ?> View website</a>
            <a href="logout.php"><?= icon('logout') ?> Log out</a>
        </nav>
    </aside>
    <div class="admin-main">
        <div class="admin-topbar">
            <button class="nav-toggle" id="sidebarToggle" type="button" aria-label="Open menu">Menu</button>
            <h1><?= e($page_title) ?></h1>
            <span class="admin-user"><?= icon('user', 16) ?> <?= e($_SESSION['admin_name'] ?? 'admin') ?></span>
        </div>
        <div class="admin-content">
            <?php show_flash(); ?>
<?php endif; ?>
