<?php
// admin/users.php - Registered customers (view and delete)
require_once 'includes/auth.php';
require_once '../includes/db.php';
$page_title = 'Customers';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrf_valid()) {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ?'); // their bookings are deleted too (ON DELETE CASCADE)
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('success', 'Customer deleted.');
    } else {
        flash('error', 'Your session expired. Please try again.');
    }
    redirect('users.php');
}

$users = $conn->query(
    'SELECT u.*, COUNT(b.id) AS bookings FROM users u LEFT JOIN bookings b ON b.user_id = u.id GROUP BY u.id ORDER BY u.created_at DESC'
)->fetch_all(MYSQLI_ASSOC);

include 'includes/admin_header.php';
?>
<p class="muted toolbar"><?= count($users) ?> registered customers</p>
<div class="table-wrap">
    <table>
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><strong><?= e($u['name']) ?></strong></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['phone']) ?></td>
                <td><?= (int)$u['bookings'] ?></td>
                <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
                <td class="actions">
                    <form method="post" action="users.php" onsubmit="return confirm('Delete this customer and all their bookings?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$users): ?><tr><td colspan="6" class="muted">No customers yet.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
