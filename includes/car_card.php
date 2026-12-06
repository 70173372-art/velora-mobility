
<?php
// includes/car_card.php - one car in a listing. Expects a $car row (with category_name).
$url = 'car-detail.php?id=' . (int)$car['id'];
?>
<article class="car-card">
    <a href="<?= $url ?>" class="car-img">
        <img src="<?= e(car_img($car['image'])) ?>" alt="<?= e($car['name']) ?>" loading="lazy">
        <?php if ($car['status'] !== 'available'): ?>
            <span class="tag tag-off">Not available</span>
        <?php elseif ($car['with_driver']): ?>
            <span class="tag">With driver</span>
        <?php endif; ?>
    </a>

    <div class="car-body">
        <p class="car-cat"><?= e($car['category_name']) ?></p>

        <h3>
            <a href="<?= $url ?>" style="color:#ffffff !important; text-decoration:none;">
                <?= e($car['name']) ?>
            </a>
        </h3>

        <ul class="car-specs">
            <li><?= icon('users', 16) ?> <?= (int)$car['seats'] ?> seats</li>
            <li><?= icon('fuel', 16) ?> <?= e($car['fuel']) ?></li>
            <li><?= icon('gear', 16) ?> <?= e($car['transmission']) ?></li>
        </ul>

        <div class="car-foot">
            <p class="price">
                <strong><?= money($car['price_per_day']) ?></strong>
                <span>per day</span>
            </p>
            <a class="btn btn-sm" href="<?= $url ?>">View car</a>
        </div>
    </div>
</article>
