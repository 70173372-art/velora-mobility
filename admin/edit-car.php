<?php
// admin/edit-car.php - Change a car (the "Update" part of CRUD)
require_once 'includes/auth.php';
require_once '../includes/db.php';
require_once 'includes/car_functions.php';
$page_title = 'Edit Car';

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM cars WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if (!$existing) {
    flash('error', 'That car was not found.');
    redirect('cars.php');
}

$errors = [];
$car = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    $car = car_validate($_POST, $conn, $errors) + ['image' => $existing['image']];

    $imgError = null;
    $newImage = upload_car_image($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $imgError);
    if ($imgError) {
        $errors[] = $imgError;
    }

    if (!$errors) {
        $image = $newImage ?? $existing['image'];   // keep the old picture if no new one was uploaded
        $stmt = $conn->prepare(
            'UPDATE cars SET name = ?, brand = ?, model_year = ?, price_per_day = ?, seats = ?, fuel = ?, transmission = ?,
                    image = ?, with_driver = ?, featured = ?, status = ?, description = ?, category_id = ?
             WHERE id = ?'
        );
        $stmt->bind_param(
            'ssiiisssiissii',
            $car['name'], $car['brand'], $car['model_year'], $car['price_per_day'], $car['seats'], $car['fuel'],
            $car['transmission'], $image, $car['with_driver'], $car['featured'], $car['status'], $car['description'], $car['category_id'], $id
        );
        $stmt->execute();

        // Delete the old uploaded picture (but never the built-in car-N.svg files)
        if ($newImage && strpos($existing['image'], 'upload_') === 0) {
            @unlink(__DIR__ . '/../images/cars/' . basename($existing['image']));
        }
        flash('success', 'Car "' . $car['name'] . '" was updated.');
        redirect('cars.php');
    }
    if ($newImage) {
        @unlink(__DIR__ . '/../images/cars/' . $newImage);
    }
}

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$submit_label = 'Save changes';

include 'includes/admin_header.php';
show_errors($errors);
include 'includes/car_form.php';
include 'includes/admin_footer.php';
