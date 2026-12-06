<?php
// my-bookings.php - A logged-in visitor sees their bookings and can cancel pending ones
$page_title = 'My Bookings';
$active = 'bookings';
require_once 'includes/db.php';
require_user();

$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        flash('error', 'Your session expired. Please try again.');
    } else {
        $bookingId = (int)($_POST['booking_id'] ?? 0);
        // user_id is in the WHERE clause, so nobody can cancel another person's booking
        $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'");
        $stmt->bind_param('ii', $bookingId, $userId);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            flash('success', 'Booking #' . $bookingId . ' was cancelled.');
        } else {
            flash('error', 'This booking can no longer be cancelled online. Please contact us.');
        }
    }
    redirect('my-bookings.php');
}

$stmt = $conn->prepare(
    'SELECT b.*, c.name AS car_name, c.image
     FROM bookings b JOIN cars c ON c.id = b.car_id
     WHERE b.user_id = ? ORDER BY b.created_at DESC'
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>
<section class="page-banner">
    <div class="container">
        <h1>My bookings</h1>
        <p>Hello, <?= e($_SESSION['user_name']) ?>. Here are all your booking requests.</p>
    </div>
</section>

<section class="container section">
    <?php if ($bookings): ?>
        <div class="booking-list">
            <?php foreach ($bookings as $b): ?>
                <article class="booking-item">
                    <img src="<?= e(car_img($b['image'])) ?>" alt="<?= e($b['car_name']) ?>">
                    <div class="booking-info">
                        <h3><?= e($b['car_name']) ?> <?= status_badge($b['status']) ?></h3>
                        <p><?= icon('calendar', 16) ?> <?= e(date('d M Y', strtotime($b['start_date']))) ?> to <?= e(date('d M Y', strtotime($b['end_date']))) ?> (<?= (int)$b['days'] ?> <?= $b['days'] == 1 ? 'day' : 'days' ?>)</p>
                        <p><?= icon('pin', 16) ?> <?= e($b['pickup_location']) ?></p>
                        <?php if ($b['notes'] !== ''): ?><p class="muted">Note: <?= e($b['notes']) ?></p><?php endif; ?>
                    </div>
                    <div class="booking-side">
                        <p class="booking-total"><?= money($b['total_price']) ?></p>
                        <p class="muted">Booking #<?= (int)$b['id'] ?></p>
                        <?php if ($b['status'] === 'pending'): ?>
                            <form method="post" action="my-bookings.php" onsubmit="return confirm('Cancel this booking?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
                                <button class="btn btn-sm btn-outline" type="submit">Cancel booking</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty">
            <h3>You have no bookings yet</h3>
            <p>Pick a car and send your first booking request.</p>
            <a class="btn" href="cars.php">Browse cars</a>
        </div>
    <?php endif; ?>
</section>
<?php include 'includes/footer.php'; ?>
