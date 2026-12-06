<?php
// includes/header.php
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? 'Car Rental';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($page_title) ?> | <?= SITE_NAME ?> Car Rental</title>

    <meta name="description" content="Rent a car online in Lahore. Economy cars, SUVs, wedding cars and vans, with or without a driver.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/carrental/css/style.css?v=20261206">

</head>
<body>

<header class="site-header">
    <div class="container nav-wrap">

        <a class="logo" href="index.php">
            <?= icon('car', 26) ?>
            <span><?= SITE_NAME ?></span>
        </a>

        <button
            class="nav-toggle"
            id="navToggle"
            type="button"
            aria-label="Open menu"
            aria-controls="mainNav">
            Menu
        </button>

        <nav class="main-nav" id="mainNav" aria-label="Main">

            <a href="index.php" class="<?= $active === 'home' ? 'active' : '' ?>">
                Home
            </a>

            <a href="cars.php" class="<?= $active === 'cars' ? 'active' : '' ?>">
                Our Cars
            </a>

            <a href="about.php" class="<?= $active === 'about' ? 'active' : '' ?>">
                About
            </a>

            <a href="contact.php" class="<?= $active === 'contact' ? 'active' : '' ?>">
                Contact
            </a>

            <?php if (user_logged_in()): ?>

                <a href="my-bookings.php" class="<?= $active === 'bookings' ? 'active' : '' ?>">
                    My Bookings
                </a>

                <a href="logout.php" class="nav-btn">
                    Log out (<?= e(explode(' ', $_SESSION['user_name'] ?? '')[0]) ?>)
                </a>

            <?php else: ?>

                <a href="login.php" class="<?= $active === 'login' ? 'active' : '' ?>">
                    Log in
                </a>

                <a href="register.php" class="nav-btn">
                    Register
                </a>

            <?php endif; ?>

        </nav>
    </div>
</header>

<main>
    <div class="container">
        <?php show_flash(); ?>
    </div>