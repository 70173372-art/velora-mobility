<?php
// admin/cars.php - List of all cars (the "Read" part of CRUD)
require_once 'includes/auth.php';
require_once '../includes/db.php';
$page_title = 'Cars';

$cars = $conn->query(
    'SELECT c.*, cat.name AS category_name FROM cars c JOIN categories cat ON cat.id = c.category_id ORDER BY c.id DESC'
)->fetch_all(MYSQLI_ASSOC);

include 'includes/admin_header.php';
?>
<div class="toolbar">
    <p class="muted"><?= count($cars) ?> cars in total</p>
    <a class="btn" href="add-car.php"><?= icon('plus', 16) ?> Add car</a>
</div>
<div class="table-wrap">
    <table>
        <thead><tr><th>Picture</th><th>Car</th><th>Category</th><th>Price / day</th><th>Seats</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($cars as $c): ?>
            <tr>
                <td><img class="thumb" src="<?= e(car_img($c['image'], '../')) ?>" alt=""></td>
                <td><strong><?= e($c['name']) ?></strong><br>
                    <span class="muted"><?= e($c['transmission']) ?>, <?= e($c['fuel']) ?><?= $c['with_driver'] ? ', with driver' : '' ?><?= $c['featured'] ? ', featured' : '' ?></span></td>
                <td><?= e($c['category_name']) ?></td>
                <td><?= money($c['price_per_day']) ?></td>
                <td><?= (int)$c['seats'] ?></td>
                <td><?= status_badge($c['status']) ?></td>
                <td class="actions">
                    <a class="btn btn-sm btn-outline" href="edit-car.php?id=<?= (int)$c['id'] ?>">Edit</a>
                    <form method="post" action="delete-car.php" onsubmit="return confirm('Delete this car permanently?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                        <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$cars): ?><tr><td colspan="7" class="muted">No cars yet. Add your first car.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php include 'includes/admin_footer.php'; ?>
