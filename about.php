<?php
// about.php - Information about the business
$page_title = 'About Us';
$active = 'about';
require_once 'includes/db.php';

// A few live numbers from the database
$carCount = (int)$conn->query('SELECT COUNT(*) FROM cars')->fetch_row()[0];
$bookingCount = (int)$conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'approved'")->fetch_row()[0];
$typeCount = (int)$conn->query('SELECT COUNT(*) FROM categories')->fetch_row()[0];

include 'includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>About <?= SITE_NAME ?></h1>
        <p>A Lahore car rental built around clear prices and cars you can trust.</p>
    </div>
</section>

<section class="container section about-grid">
    <div class="prose">
        <h2>Our story</h2>
        <p><?= SITE_NAME ?> started with one family car and a simple idea: renting a car should not need phone calls, haggling or surprises at the end of the trip. Today we offer everything from small city hatchbacks to wedding limousines and 12-seater vans.</p>
        <p>Every price you see on this website is the price per day. Cars marked "With driver" include an experienced chauffeur, so you can relax on long roads or arrive at a function in style.</p>
        <h2>How we work</h2>
        <p>You choose a car and send a booking request with your dates. Our team checks the calendar, approves the booking and gets the car ready. If your plans change, you can cancel from your account up to the day before pickup.</p>
    </div>
    <aside class="facts">
        <dl>
            <div><dt>Cars in our fleet</dt><dd><?= $carCount ?></dd></div>
            <div><dt>Car types</dt><dd><?= $typeCount ?></dd></div>
            <div><dt>Bookings completed or confirmed</dt><dd><?= $bookingCount ?></dd></div>
            <div><dt>Open</dt><dd>8 am to 10 pm, every day</dd></div>
        </dl>
    </aside>
</section>

<section class="section band">
    <div class="container">
        <div class="section-head"><h2>What we promise</h2></div>
        <ul class="promises">
            <li><h3>Clean and checked</h3><p>Each car is washed, inspected and fuelled to the agreed level before handover.</p></li>
            <li><h3>Honest pricing</h3><p>The daily rate on the car page is the rate you pay. Extra charges are explained before you book.</p></li>
            <li><h3>Real people to call</h3><p>If something goes wrong on the road, you reach our team directly, not a call centre.</p></li>
        </ul>
        <p class="about-cta"><a class="btn" href="cars.php">See our cars</a></p>
    </div>
</section>
<?php include 'includes/footer.php'; ?>
