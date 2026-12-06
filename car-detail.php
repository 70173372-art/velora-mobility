
<?php
// car-detail.php - Complete car details and booking page
require_once 'includes/db.php';

// Get car ID
$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    'SELECT c.*, cat.name AS category_name
     FROM cars c
     JOIN categories cat ON cat.id = c.category_id
     WHERE c.id = ?'
);
$stmt->bind_param('i', $id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();

// Car not found
if (!$car) {
    http_response_code(404);
    $page_title = 'Car not found';
    $active = 'cars';
    include 'includes/header.php';
    echo '<section class="container section"><div class="empty"><h2>Car not found</h2><p>This car does not exist or was removed. <a href="cars.php">See all cars</a>.</p></div></section>';
    include 'includes/footer.php';
    exit;
}

// Booking form
$errors = [];
$form = [
    'start_date' => '',
    'end_date' => '',
    'pickup' => '',
    'notes' => ''
];

// Handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_user();

    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }

    foreach ($form as $key => $unused) {
        $form[$key] = trim($_POST[$key] ?? '');
    }

    $start = parse_date($form['start_date']);
    $end = parse_date($form['end_date']);
    $today = new DateTime('today');

    if (!$start || !$end) {
        $errors[] = 'Please choose a valid pickup date and return date.';
    } else {
        if ($start < $today) {
            $errors[] = 'The pickup date cannot be in the past.';
        }

        if ($end < $start) {
            $errors[] = 'The return date must be the same day or after the pickup date.';
        }
    }

    if ($form['pickup'] === '' || mb_strlen($form['pickup']) > 150) {
        $errors[] = 'Enter a pickup location (up to 150 characters).';
    }

    if (mb_strlen($form['notes']) > 300) {
        $errors[] = 'Notes can be up to 300 characters.';
    }

    if ($car['status'] !== 'available') {
        $errors[] = 'Sorry, this car is not available for booking right now.';
    }

    // Check booking date conflicts
    if (!$errors) {

        $startSql = $start->format('Y-m-d');
        $endSql = $end->format('Y-m-d');

        $check = $conn->prepare(
            "SELECT COUNT(*) FROM bookings
             WHERE car_id = ?
             AND status IN ('pending','approved')
             AND start_date <= ?
             AND end_date >= ?"
        );

        $check->bind_param('iss', $id, $endSql, $startSql);
        $check->execute();

        if ((int)$check->get_result()->fetch_row()[0] > 0) {
            $errors[] = 'This car is already booked for some of these dates. Please choose other dates.';
        }
    }

    // Save booking
    if (!$errors) {

        $days = $start->diff($end)->days + 1;
        $total = $days * (int)$car['price_per_day'];
        $userId = (int)$_SESSION['user_id'];

        $ins = $conn->prepare(
            'INSERT INTO bookings
            (user_id, car_id, start_date, end_date, days, total_price, pickup_location, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );

        $ins->bind_param(
            'iissiiss',
            $userId,
            $id,
            $startSql,
            $endSql,
            $days,
            $total,
            $form['pickup'],
            $form['notes']
        );

        $ins->execute();

        flash(
            'success',
            'Booking request sent. We will confirm it shortly. Total: ' .
            money($total) . ' for ' . $days .
            ($days === 1 ? ' day.' : ' days.')
        );

        redirect('my-bookings.php');
    }
}

// Related cars
$rel = $conn->prepare(
    'SELECT c.*, cat.name AS category_name
     FROM cars c
     JOIN categories cat ON cat.id = c.category_id
     WHERE c.category_id = ?
     AND c.id <> ?
     ORDER BY c.price_per_day
     LIMIT 3'
);

$rel->bind_param('ii', $car['category_id'], $id);
$rel->execute();

$related = $rel->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = $car['name'];
$active = 'cars';

include 'includes/header.php';
?>

<style>
/* ======================================
   VELORA MOBILITY - CAR DETAIL PAGE
====================================== */

:root {
    --detail-gold: #f4b900;
    --detail-dark: #17191d;
    --detail-card: #202329;
    --detail-white: #ffffff;
    --detail-muted: #c9cdd4;
}

/* PAGE */

.detail-page {
    padding-top: 35px !important;
    padding-bottom: 75px !important;
    color: #ffffff !important;
}

/* BREADCRUMB */

.detail-page .breadcrumb {
    color: #aeb2ba !important;
    margin-bottom: 30px !important;
    font-size: 13px !important;
}

.detail-page .breadcrumb a {
    color: #f4b900 !important;
    text-decoration: none !important;
}

.detail-page .breadcrumb a:hover {
    color: #ffffff !important;
}

/* MAIN GRID */

.detail {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) 380px !important;
    gap: 35px !important;
    align-items: start !important;
}

/* MAIN CONTENT */

.detail-main {
    min-width: 0;
    color: #ffffff !important;
}

/* CAR IMAGE */

.detail-img {
    width: 100% !important;
    height: 430px !important;
    overflow: hidden !important;
    border-radius: 12px !important;
    background: #202329 !important;
    border: 1px solid #373b43 !important;
    margin-bottom: 28px !important;
}

.detail-img img {
    width: 100% !important;
    height: 100% !important;
    display: block !important;
    object-fit: cover !important;
    transition: transform .6s ease !important;
}

.detail-img:hover img {
    transform: scale(1.04) !important;
}

/* CAR TITLE */

.detail-main h1 {
    color: #ffffff !important;
    font-size: clamp(32px, 4vw, 45px) !important;
    font-weight: 800 !important;
    letter-spacing: -1px !important;
    margin-bottom: 10px !important;
}

.detail-sub {
    color: #c1c5cc !important;
    font-size: 15px !important;
    margin-bottom: 28px !important;
}

/* SPECIFICATIONS */

.spec-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 13px !important;
    margin: 28px 0 38px !important;
}

.spec-grid > div {
    background: #202329 !important;
    border: 1px solid #383c43 !important;
    border-radius: 9px !important;
    padding: 20px 12px !important;
    text-align: center !important;
    transition: .3s ease !important;
}

.spec-grid > div:hover {
    border-color: #f4b900 !important;
    transform: translateY(-4px) !important;
}

.spec-grid dt {
    color: #c9cdd4 !important;
    font-size: 13px !important;
    margin-bottom: 10px !important;
}

.spec-grid dt svg {
    color: #f4b900 !important;
    margin-right: 5px !important;
}

.spec-grid dd {
    color: #ffffff !important;
    font-size: 17px !important;
    font-weight: 750 !important;
    margin: 0 !important;
}

/* CONTENT HEADINGS */

.detail-main h2 {
    color: #ffffff !important;
    font-size: 23px !important;
    font-weight: 750 !important;
    margin-top: 35px !important;
    margin-bottom: 15px !important;
}

/* DESCRIPTION */

.detail-desc {
    color: #c9cdd4 !important;
    font-size: 15px !important;
    line-height: 1.9 !important;
}

/* RENTAL TERMS */

.terms {
    padding-left: 22px !important;
    color: #c9cdd4 !important;
    line-height: 2 !important;
}

.terms li {
    padding-left: 5px !important;
    margin-bottom: 8px !important;
}

.terms li::marker {
    color: #f4b900 !important;
}

/* BOOKING CARD */

.booking-card {
    position: sticky !important;
    top: 25px !important;
    background: #202329 !important;
    border: 1px solid #3b3f47 !important;
    border-radius: 12px !important;
    padding: 27px !important;
    color: #ffffff !important;
    box-shadow: 0 15px 40px rgba(0,0,0,.2) !important;
}

.booking-price {
    border-bottom: 1px solid #41454d !important;
    padding-bottom: 22px !important;
    margin-bottom: 22px !important;
}

.booking-price strong {
    display: block !important;
    color: #f4b900 !important;
    font-size: 32px !important;
    font-weight: 850 !important;
}

.booking-price span {
    color: #c9cdd4 !important;
    font-size: 14px !important;
}

/* BOOKING TEXT */

.booking-card > p:not(.booking-price):not(.small-note) {
    color: #dedfe2 !important;
    line-height: 1.7 !important;
}

/* FORM */

.booking-card .form-group {
    margin-bottom: 17px !important;
}

.booking-card label {
    display: block !important;
    color: #eeeeee !important;
    font-size: 13px !important;
    font-weight: 650 !important;
    margin-bottom: 8px !important;
}

.booking-card input,
.booking-card textarea {
    width: 100% !important;
    background: #17191d !important;
    color: #ffffff !important;
    border: 1px solid #454950 !important;
    border-radius: 6px !important;
    padding: 12px !important;
    font-size: 14px !important;
}

.booking-card input:focus,
.booking-card textarea:focus {
    outline: none !important;
    border-color: #f4b900 !important;
    box-shadow: 0 0 0 2px rgba(244,185,0,.12) !important;
}

.booking-card input::placeholder,
.booking-card textarea::placeholder {
    color: #9297a0 !important;
}

.booking-card input[type="date"] {
    color-scheme: dark;
}

.booking-card textarea {
    resize: vertical !important;
    min-height: 85px !important;
}

/* DATE ROW */

.booking-card .form-row {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 12px !important;
}

/* TOTAL */

.total-row {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 10px !important;
    background: #17191d !important;
    border: 1px solid #41454d !important;
    border-radius: 7px !important;
    padding: 15px !important;
    margin: 20px 0 !important;
    color: #ffffff !important;
}

.total-row strong {
    color: #f4b900 !important;
    text-align: right !important;
}

/* BOOKING BUTTON */

.booking-card .btn {
    display: block !important;
    width: 100% !important;
    text-align: center !important;
    background: #f4b900 !important;
    color: #17191d !important;
    border: 1px solid #f4b900 !important;
    border-radius: 6px !important;
    padding: 14px !important;
    font-weight: 800 !important;
    transition: .3s ease !important;
    cursor: pointer !important;
}

.booking-card .btn:hover {
    background: #ffffff !important;
    border-color: #ffffff !important;
    color: #17191d !important;
    transform: translateY(-3px) !important;
}

/* LOGIN / REGISTER */

.booking-card a:not(.btn) {
    color: #f4b900 !important;
    text-decoration: none !important;
}

.booking-card a:not(.btn):hover {
    color: #ffffff !important;
}

.small-note {
    color: #c9cdd4 !important;
    font-size: 13px !important;
    margin-top: 15px !important;
}

/* ERRORS */

.booking-card .alert {
    border-radius: 6px !important;
    padding: 13px !important;
    margin-bottom: 15px !important;
}

/* RELATED CARS */

.related-head {
    margin-top: 75px !important;
    margin-bottom: 25px !important;
}

.related-head h2 {
    color: #ffffff !important;
    font-size: 28px !important;
    font-weight: 800 !important;
}

.detail-page .car-card {
    background: #202329 !important;
    border: 1px solid #383c43 !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    transition: .3s ease !important;
}

.detail-page .car-card:hover {
    transform: translateY(-7px) !important;
    box-shadow: 0 15px 30px rgba(0,0,0,.25) !important;
}

.detail-page .car-card .car-body {
    background: #202329 !important;
}

.detail-page .car-card .car-body h3,
.detail-page .car-card .car-body h3 a {
    color: #ffffff !important;
    text-decoration: none !important;
}

.detail-page .car-card .car-cat {
    color: #f4b900 !important;
}

.detail-page .car-card .car-specs,
.detail-page .car-card .car-specs li {
    color: #d4d5d8 !important;
}

.detail-page .car-card .price strong {
    color: #f4b900 !important;
}

.detail-page .car-card .price span {
    color: #c9cdd4 !important;
}

.detail-page .car-card .btn {
    background: #f4b900 !important;
    color: #17191d !important;
}

/* ANIMATIONS */

.detail-main,
.booking-card {
    animation: detailFade .8s ease both;
}

@keyframes detailFade {
    from {
        opacity: 0;
        transform: translateY(22px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */

@media (max-width: 950px) {
    .detail {
        grid-template-columns: 1fr !important;
    }

    .booking-card {
        position: static !important;
    }

    .detail-img {
        height: 370px !important;
    }
}

@media (max-width: 600px) {
    .detail-page {
        padding-top: 22px !important;
    }

    .detail-img {
        height: 250px !important;
    }

    .detail-main h1 {
        font-size: 32px !important;
    }

    .spec-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }

    .booking-card {
        padding: 20px !important;
    }

    .booking-card .form-row {
        grid-template-columns: 1fr !important;
    }

    .related-head {
        margin-top: 45px !important;
    }
}

/* REDUCED MOTION */

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation: none !important;
        transition: none !important;
    }
}
</style>

<section class="container section detail-page">

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a> /
        <a href="cars.php">Our Cars</a> /
        <a href="cars.php?category=<?= (int)$car['category_id'] ?>">
            <?= e($car['category_name']) ?>
        </a> /
        <?= e($car['name']) ?>
    </nav>

    <div class="detail">

        <!-- CAR INFORMATION -->

        <div class="detail-main">

            <div class="detail-img">
                <img
                    src="<?= e(car_img($car['image'])) ?>"
                    alt="<?= e($car['name']) ?>"
                >
            </div>

            <h1><?= e($car['name']) ?></h1>

            <p class="detail-sub">
                <?= e($car['brand']) ?>,
                <?= (int)$car['model_year'] ?> model,
                <?= e($car['category_name']) ?>
            </p>

            <!-- SPECIFICATIONS -->

            <dl class="spec-grid">

                <div>
                    <dt><?= icon('users', 20) ?> Seats</dt>
                    <dd><?= (int)$car['seats'] ?></dd>
                </div>

                <div>
                    <dt><?= icon('fuel', 20) ?> Fuel</dt>
                    <dd><?= e($car['fuel']) ?></dd>
                </div>

                <div>
                    <dt><?= icon('gear', 20) ?> Gearbox</dt>
                    <dd><?= e($car['transmission']) ?></dd>
                </div>

                <div>
                    <dt><?= icon('user', 20) ?> Driver</dt>
                    <dd>
                        <?= $car['with_driver'] ? 'Included' : 'Self-drive' ?>
                    </dd>
                </div>

            </dl>

            <!-- DESCRIPTION -->

            <h2>About This Car</h2>

            <p class="detail-desc">
                <?= nl2br(e($car['description'])) ?>
            </p>

            <!-- RENTAL TERMS -->

            <h2>Rental Terms</h2>

            <ul class="terms">
                <li>
                    Bring your original CNIC
                    <?= $car['with_driver'] ? '' : ' and a valid driving licence' ?>
                    at pickup.
                </li>

                <li>
                    Return the car with the same fuel level you received it.
                </li>

                <li>
                    Free cancellation until the day before pickup.
                    Cancel from My Bookings.
                </li>

                <li>
                    Each calendar day counts as one rental day,
                    including the pickup and return day.
                </li>
            </ul>

        </div>

        <!-- BOOKING CARD -->

        <aside class="booking-card" id="book">

            <p class="booking-price">
                <strong><?= money($car['price_per_day']) ?></strong>
                <span>per day</span>
            </p>

            <?php if ($car['status'] !== 'available'): ?>

                <div class="alert alert-error">
                    This car is not available for booking right now.
                </div>

            <?php elseif (!user_logged_in()): ?>

                <p>
                    Log in or create a free account to book this car.
                </p>

                <a
                    class="btn btn-block"
                    href="login.php?redirect=<?= urlencode('car-detail.php?id=' . $id) ?>"
                >
                    Log in to Book
                </a>

                <p class="small-note">
                    New here?
                    <a href="register.php">Create an account</a>
                </p>

            <?php else: ?>

                <?php show_errors($errors); ?>

                <form
                    method="post"
                    action="car-detail.php?id=<?= $id ?>#book"
                    id="bookingForm"
                    data-price="<?= (int)$car['price_per_day'] ?>"
                    novalidate
                >

                    <?= csrf_field() ?>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="start_date">Pickup Date</label>

                            <input
                                type="date"
                                id="start_date"
                                name="start_date"
                                value="<?= e($form['start_date']) ?>"
                                min="<?= date('Y-m-d') ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="end_date">Return Date</label>

                            <input
                                type="date"
                                id="end_date"
                                name="end_date"
                                value="<?= e($form['end_date']) ?>"
                                min="<?= date('Y-m-d') ?>"
                                required
                            >
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="pickup">Pickup Location</label>

                        <input
                            type="text"
                            id="pickup"
                            name="pickup"
                            maxlength="150"
                            value="<?= e($form['pickup']) ?>"
                            placeholder="Area and city"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes (Optional)</label>

                        <textarea
                            id="notes"
                            name="notes"
                            maxlength="300"
                            rows="3"
                        ><?= e($form['notes']) ?></textarea>
                    </div>

                    <p class="total-row">
                        <span>Total</span>
                        <strong id="bookingTotal">
                            Choose your dates
                        </strong>
                    </p>

                    <button class="btn btn-block" type="submit">
                        Send Booking Request
                    </button>

                </form>

            <?php endif; ?>

        </aside>

    </div>

    <!-- RELATED CARS -->

    <?php if ($related): ?>

        <div class="section-head related-head">
            <h2>More <?= e($car['category_name']) ?> Cars</h2>
        </div>

        <div class="grid grid-3">

            <?php foreach ($related as $car) {
                include 'includes/car_card.php';
            } ?>

        </div>

    <?php endif; ?>

</section>

<script>
// Automatic booking total calculation

document.addEventListener('DOMContentLoaded', function () {

    const bookingForm = document.getElementById('bookingForm');

    if (!bookingForm) {
        return;
    }

    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');
    const totalDisplay = document.getElementById('bookingTotal');

    const price = Number(bookingForm.dataset.price);

    function updateTotal() {

        const startValue = startInput.value;
        const endValue = endInput.value;

        endInput.min = startValue || new Date().toISOString().split('T')[0];

        if (!startValue || !endValue) {
            totalDisplay.textContent = 'Choose your dates';
            return;
        }

        const start = new Date(startValue + 'T00:00:00');
        const end = new Date(endValue + 'T00:00:00');

        if (end < start) {
            totalDisplay.textContent = 'Invalid dates';
            return;
        }

        const difference = Math.round(
            (end - start) / (1000 * 60 * 60 * 24)
        );

        const days = difference + 1;
        const total = days * price;

        totalDisplay.textContent =
            'Rs ' + total.toLocaleString('en-PK') +
            ' (' + days + (days === 1 ? ' day)' : ' days)');

    }

    startInput.addEventListener('change', updateTotal);
    endInput.addEventListener('change', updateTotal);

    updateTotal();

});
</script>

<?php include 'includes/footer.php'; ?>
