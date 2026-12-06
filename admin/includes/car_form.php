<?php
// admin/includes/car_form.php - the car form used by add-car.php and edit-car.php
// Needs: $car (array), $categories (array), $submit_label (string)
$fuels = ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG'];
?>
<form method="post" enctype="multipart/form-data" class="panel admin-form" novalidate>
    <?= csrf_field() ?>
    <div class="form-row">
        <div class="form-group">
            <label for="name">Car name</label>
            <input type="text" id="name" name="name" value="<?= e($car['name']) ?>" maxlength="100" required>
        </div>
        <div class="form-group">
            <label for="brand">Brand</label>
            <input type="text" id="brand" name="brand" value="<?= e($car['brand']) ?>" maxlength="50" required>
        </div>
    </div>
    <div class="form-row form-row-3">
        <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" required>
                <option value="">Choose...</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)$car['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="model_year">Model year</label>
            <input type="number" id="model_year" name="model_year" min="1990" max="<?= (int)date('Y') + 1 ?>" value="<?= $car['model_year'] ?: '' ?>" required>
        </div>
        <div class="form-group">
            <label for="price_per_day">Price per day (Rs)</label>
            <input type="number" id="price_per_day" name="price_per_day" min="500" step="100" value="<?= $car['price_per_day'] ?: '' ?>" required>
        </div>
    </div>
    <div class="form-row form-row-3">
        <div class="form-group">
            <label for="seats">Seats</label>
            <input type="number" id="seats" name="seats" min="1" max="60" value="<?= $car['seats'] ?: '' ?>" required>
        </div>
        <div class="form-group">
            <label for="fuel">Fuel</label>
            <select id="fuel" name="fuel" required>
                <?php foreach ($fuels as $f): ?>
                    <option <?= $car['fuel'] === $f ? 'selected' : '' ?>><?= e($f) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="transmission">Gearbox</label>
            <select id="transmission" name="transmission" required>
                <option <?= $car['transmission'] === 'Manual' ? 'selected' : '' ?>>Manual</option>
                <option <?= $car['transmission'] === 'Automatic' ? 'selected' : '' ?>>Automatic</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" required><?= e($car['description']) ?></textarea>
    </div>
    <div class="form-row form-row-3">
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="available" <?= $car['status'] === 'available' ? 'selected' : '' ?>>Available</option>
                <option value="unavailable" <?= $car['status'] === 'unavailable' ? 'selected' : '' ?>>Unavailable</option>
            </select>
        </div>
        <div class="form-group">
            <span class="label">Options</span>
            <label class="check"><input type="checkbox" name="with_driver" value="1" <?= $car['with_driver'] ? 'checked' : '' ?>> Driver included</label>
            <label class="check"><input type="checkbox" name="featured" value="1" <?= $car['featured'] ? 'checked' : '' ?>> Show on home page</label>
        </div>
        <div class="form-group">
            <label for="image">Picture (JPG, PNG or WEBP, max 2 MB)</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
        </div>
    </div>
    <?php if (!empty($car['image'])): ?>
        <div class="current-img">
            <img src="<?= e(car_img($car['image'], '../')) ?>" alt="Current picture">
            <span>Current picture. Upload a new file to replace it.</span>
        </div>
    <?php endif; ?>
    <div class="form-actions">
        <button class="btn" type="submit"><?= e($submit_label) ?></button>
        <a class="btn btn-outline" href="cars.php">Cancel</a>
    </div>
</form>
