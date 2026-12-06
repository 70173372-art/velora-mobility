<?php
// admin/includes/car_functions.php - validation shared by add-car.php and edit-car.php

// Cleans and checks the car form. Adds messages to $errors. Returns the clean values.
function car_validate(array $post, mysqli $conn, array &$errors): array
{
    $fuels = ['Petrol', 'Diesel', 'Hybrid', 'Electric', 'CNG'];
    $car = [
        'name'          => trim($post['name'] ?? ''),
        'brand'         => trim($post['brand'] ?? ''),
        'model_year'    => (int)($post['model_year'] ?? 0),
        'category_id'   => (int)($post['category_id'] ?? 0),
        'price_per_day' => (int)($post['price_per_day'] ?? 0),
        'seats'         => (int)($post['seats'] ?? 0),
        'fuel'          => $post['fuel'] ?? '',
        'transmission'  => $post['transmission'] ?? '',
        'with_driver'   => isset($post['with_driver']) ? 1 : 0,
        'featured'      => isset($post['featured']) ? 1 : 0,
        'status'        => $post['status'] ?? 'available',
        'description'   => trim($post['description'] ?? ''),
    ];

    if (mb_strlen($car['name']) < 2 || mb_strlen($car['name']) > 100) {
        $errors[] = 'Car name must be 2 to 100 characters.';
    }
    if (mb_strlen($car['brand']) < 2 || mb_strlen($car['brand']) > 50) {
        $errors[] = 'Brand must be 2 to 50 characters.';
    }
    if ($car['model_year'] < 1990 || $car['model_year'] > (int)date('Y') + 1) {
        $errors[] = 'Enter a model year between 1990 and ' . ((int)date('Y') + 1) . '.';
    }
    if ($car['price_per_day'] < 500 || $car['price_per_day'] > 1000000) {
        $errors[] = 'Price per day must be between Rs 500 and Rs 1,000,000.';
    }
    if ($car['seats'] < 1 || $car['seats'] > 60) {
        $errors[] = 'Seats must be between 1 and 60.';
    }
    if (!in_array($car['fuel'], $fuels, true)) {
        $errors[] = 'Choose a fuel type.';
    }
    if (!in_array($car['transmission'], ['Manual', 'Automatic'], true)) {
        $errors[] = 'Choose a gearbox.';
    }
    if (!in_array($car['status'], ['available', 'unavailable'], true)) {
        $errors[] = 'Choose a status.';
    }
    if (mb_strlen($car['description']) < 10) {
        $errors[] = 'Write a description of at least 10 characters.';
    }

    // The category must really exist (foreign key)
    $stmt = $conn->prepare('SELECT id FROM categories WHERE id = ?');
    $stmt->bind_param('i', $car['category_id']);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        $errors[] = 'Choose a category.';
    }
    return $car;
}
