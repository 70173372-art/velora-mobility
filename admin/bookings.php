<?php
// admin/bookings.php - See bookings sent by visitors, approve, cancel or delete them
require_once 'includes/auth.php';
require_once '../includes/db.php';
$page_title = 'Bookings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $back = 'bookings.php' . (in_array($_POST['filter'] ?? '', ['pending', 'approved', 'cancelled'], true) ? '?status=' . $_POST['filter'] : '');
    if (!csrf_valid()) {
        flash('error', 'Your session expired. Please try again.');
        redirect($back);
    }
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'approve') {
        // Do not approve if another approved booking already uses these dates for the same car
        $stmt = $conn->prepare(
            "SELECT COUNT(*) FROM bookings o JOIN bookings b ON b.car_id = o.car_id AND b.id <> o.id
             WHERE o.id = ? AND b.status = 'approved' AND b.start_date <= o.end_date AND b.end_date >= o.start_date"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ((int)$stmt->get_result()->fetch_row()[0] > 0) {
            flash('error', 'Booking #' . $id . ' clashes with an approved booking for the same car.');
        } else {
            $stmt = $conn->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            flash('success', 'Booking #' . $id . ' approved.');
        }
    } elseif ($action === 'cancel') {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('success', 'Booking #' . $id . ' cancelled.');
    } elseif ($action === 'delete') {
        $stmt = $conn->prepare('DELETE FROM bookings WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('success', 'Booking #' . $id . ' deleted.');
    }
    redirect($back);
}

$filter = $_GET['status'] ?? '';
if (!in_array($filter, ['pending', 'approved', 'cancelled'], true)) {
    $filter = '';
}

$sql = 'SELECT b.*, u.name AS customer, u.phone, u.email, c.name AS car
        FROM bookings b JOIN users u ON u.id = b.user_id JOIN cars c ON c.id = b.car_id';
if ($filter !== '') {
    $stmt = $conn->prepare($sql . ' WHERE b.status = ? ORDER BY b.created_at DESC');
    $stmt->bind_param('s', $filter);
} else {
    $stmt = $conn->prepare($sql . ' ORDER BY b.created_at DESC');
}
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/admin_header.php';
?>
<div class="toolbar">
    <div class="filter-tabs">
        <a href="bookings.php" class="<?= $filter === '' ? 'active' : '' ?>">All</a>
        <a href="bookings.php?status=pending" class="<?= $filter === 'pending' ? 'active' : '' ?>">Pending</a>
        <a href="bookings.php?status=approved" class="<?= $filter === 'approved' ? 'active' : '' ?>">Approved</a>
        <a href="bookings.php?status=cancelled" class="<?= $filter === 'cancelled' ? 'active' : '' ?>">Cancelled</a>
    </div>
    <p class="muted"><?= count($bookings) ?> shown</p>
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>#</th><th>Customer</th><th>Car</th><th>Dates</th><th>Pickup</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= (int)$b['id'] ?></td>
                <td><strong><?= e($b['customer']) ?></strong><br><span class="muted"><?= e($b['phone']) ?></span></td>
                <td><?= e($b['car']) ?></td>
                <td><?= e(date('d M', strtotime($b['start_date']))) ?> to <?= e(date('d M Y', strtotime($b['end_date']))) ?><br>
                    <span class="muted"><?= (int)$b['days'] ?> <?= $b['days'] == 1 ? 'day' : 'days' ?></span></td>
                <td><?= e($b['pickup_location']) ?><?= $b['notes'] !== '' ? '<br><span class="muted">' . e($b['notes']) . '</span>' : '' ?></td>
                <td><?= money($b['total_price']) ?></td>
                <td><?= status_badge($b['status']) ?></td>
                <td class="actions">
                    <?php foreach ([['approve', 'Approve', 'btn-success'], ['cancel', 'Cancel', 'btn-outline'], ['delete', 'Delete', 'btn-danger']] as [$act, $label, $cls]):
                        if (($act === 'approve' && $b['status'] === 'approved') || ($act === 'cancel' && $b['status'] === 'cancelled')) { continue; } ?>
                        <form method="post" action="bookings.php"<?= $act === 'delete' ? ' onsubmit="return confirm(\'Delete this booking permanently?\');"' : '' ?>>
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                            <input type="hidden" name="action" value="<?= $act ?>">
                            <input type="hidden" name="filter" value="<?= e($filter) ?>">
                            <button class="btn btn-sm <?= $cls ?>" type="submit"><?= $label ?></button>
                        </form>
                    <?php endforeach; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$bookings): ?><tr><td colspan="8" class="muted">No bookings found.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
