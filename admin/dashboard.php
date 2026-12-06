<?php
// admin/dashboard.php - Counts, simple charts and the latest activity
require_once 'includes/auth.php';
require_once '../includes/db.php';
$page_title = 'Dashboard';

// Helper: run a COUNT/SUM query that has no user input and return one number
function one(mysqli $conn, string $sql): int
{
    return (int)$conn->query($sql)->fetch_row()[0];
}

$stats = [
    ['Cars',       one($conn, 'SELECT COUNT(*) FROM cars'),                         'car'],
    ['Customers',  one($conn, 'SELECT COUNT(*) FROM users'),                        'users'],
    ['Bookings',   one($conn, 'SELECT COUNT(*) FROM bookings'),                     'calendar'],
    ['Messages',   one($conn, 'SELECT COUNT(*) FROM messages'),                     'mail'],
];
$pending = one($conn, "SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
$revenue = one($conn, "SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE status = 'approved'");

// Chart 1: bookings by status
$byStatus = [];
foreach ($conn->query('SELECT status, COUNT(*) AS n FROM bookings GROUP BY status') as $r) {
    $byStatus[$r['status']] = (int)$r['n'];
}
// Chart 2: cars per category
$byCat = $conn->query(
    'SELECT cat.name, COUNT(c.id) AS n FROM categories cat LEFT JOIN cars c ON c.category_id = cat.id GROUP BY cat.id ORDER BY n DESC'
)->fetch_all(MYSQLI_ASSOC);

$recentBookings = $conn->query(
    'SELECT b.id, b.start_date, b.end_date, b.total_price, b.status, u.name AS customer, c.name AS car
     FROM bookings b JOIN users u ON u.id = b.user_id JOIN cars c ON c.id = b.car_id
     ORDER BY b.created_at DESC LIMIT 5'
)->fetch_all(MYSQLI_ASSOC);
$recentMessages = $conn->query('SELECT name, message, created_at FROM messages ORDER BY created_at DESC LIMIT 4')->fetch_all(MYSQLI_ASSOC);

// Draws one horizontal bar chart from [label => number]
function bars(array $data): void
{
    $max = max(1, max($data ?: [0]));
    foreach ($data as $label => $n) {
        $w = round($n / $max * 100);
        echo '<div class="bar-row"><span class="bar-label">' . e($label) . '</span>'
           . '<span class="bar-track"><span class="bar-fill" style="width:' . $w . '%"></span></span>'
           . '<span class="bar-num">' . $n . '</span></div>';
    }
}

include 'includes/admin_header.php';
?>
<div class="stat-grid">
    <?php foreach ($stats as [$label, $value, $ico]): ?>
        <div class="stat">
            <span class="stat-icon"><?= icon($ico, 22) ?></span>
            <div><p class="stat-num"><?= $value ?></p><p class="stat-label"><?= e($label) ?></p></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="grid grid-2 dash-row">
    <div class="panel">
        <h2>Needs your attention</h2>
        <p class="big-line"><strong><?= $pending ?></strong> pending <?= $pending === 1 ? 'booking' : 'bookings' ?> waiting for approval.</p>
        <p class="big-line"><strong><?= money($revenue) ?></strong> from approved bookings.</p>
        <a class="btn btn-sm" href="bookings.php?status=pending">Review pending bookings</a>
    </div>
    <div class="panel">
        <h2>Bookings by status</h2>
        <?php bars(['Pending' => $byStatus['pending'] ?? 0, 'Approved' => $byStatus['approved'] ?? 0, 'Cancelled' => $byStatus['cancelled'] ?? 0]); ?>
    </div>
</div>

<div class="grid grid-2 dash-row">
    <div class="panel">
        <h2>Cars per category</h2>
        <?php bars(array_column($byCat, 'n', 'name')); ?>
    </div>
    <div class="panel">
        <h2>Latest messages</h2>
        <?php if ($recentMessages): ?>
            <ul class="mini-list">
                <?php foreach ($recentMessages as $m): ?>
                    <li><strong><?= e($m['name']) ?></strong> <span class="muted"><?= e(date('d M, g:i a', strtotime($m['created_at']))) ?></span>
                        <p><?= e(mb_strimwidth($m['message'], 0, 90, '...')) ?></p></li>
                <?php endforeach; ?>
            </ul>
            <a class="text-link" href="messages.php">Open all messages</a>
        <?php else: ?>
            <p class="muted">No messages yet.</p>
        <?php endif; ?>
    </div>
</div>

<div class="panel">
    <h2>Latest bookings</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>#</th><th>Customer</th><th>Car</th><th>Dates</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recentBookings as $b): ?>
                <tr>
                    <td><?= (int)$b['id'] ?></td>
                    <td><?= e($b['customer']) ?></td>
                    <td><?= e($b['car']) ?></td>
                    <td><?= e(date('d M', strtotime($b['start_date']))) ?> to <?= e(date('d M Y', strtotime($b['end_date']))) ?></td>
                    <td><?= money($b['total_price']) ?></td>
                    <td><?= status_badge($b['status']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$recentBookings): ?><tr><td colspan="6" class="muted">No bookings yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include 'includes/admin_footer.php'; ?>
