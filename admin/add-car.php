<?php
// admin/add-car.php - Add a new car (the "Create" part of CRUD)
require_once 'includes/auth.php';
require_once '../includes/db.php';
require_once 'includes/car_functions.php';
$page_title = 'Add Car';

$errors = [];
$car = [
    'name' => '', 'brand' => '', 'model_year' => (int)date('Y'), 'category_id' => 0, 'price_per_day' => 0, 'seats' => 5,
    'fuel' => 'Petrol', 'transmission' => 'Automatic', 'with_driver' => 0, 'featured' => 0, 'status' => 'available',
    'description' => '', 'image' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $errors[] = 'Your session expired. Please try again.';
    }
    $car = car_validate($_POST, $conn, $errors) + ['image' => ''];

    $imgError = null;
    $newImage = upload_car_image($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $imgError);
    if ($imgError) {
        $errors[] = $imgError;
    }

    if (!$errors) {
        $image = $newImage ?? 'default.svg';
        $stmt = $conn->prepare(
            'INSERT INTO cars (name, brand, model_year, price_per_day, seats, fuel, transmission, image, with_driver, featured, status, description, category_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'ssiiisssiissi',
            $car['name'], $car['brand'], $car['model_year'], $car['price_per_day'], $car['seats'], $car['fuel'],
            $car['transmission'], $image, $car['with_driver'], $car['featured'], $car['status'], $car['description'], $car['category_id']
        );
        $stmt->execute();
        flash('success', 'Car "' . $car['name'] . '" was added.');
        redirect('cars.php');
    }
    if ($newImage) { // validation failed, so remove the file we just saved
        @unlink(__DIR__ . '/../images/cars/' . $newImage);
    }
}

$categories = $conn->query('SELECT id, name FROM categories ORDER BY name')->fetch_all(MYSQLI_ASSOC);
$submit_label = 'Add car';

include 'includes/admin_header.php';
show_errors($errors);
include 'includes/car_form.php';
include 'includes/admin_footer.php';
