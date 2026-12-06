<?php
// admin/delete-car.php - Delete a car (the "Delete" part of CRUD).
// Only accepts POST with a CSRF token, so a link or image on another site cannot delete cars.
require_once 'includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    flash('error', 'Invalid request.');
    redirect('cars.php');
}

$id = (int)($_POST['id'] ?? 0);

$stmt = $conn->prepare('SELECT image, name FROM cars WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();

if (!$car) {
    flash('error', 'That car was not found.');
    redirect('cars.php');
}

// A car with bookings cannot be deleted (foreign key). Mark it unavailable instead.
$check = $conn->prepare('SELECT COUNT(*) FROM bookings WHERE car_id = ?');
$check->bind_param('i', $id);
$check->execute();
if ((int)$check->get_result()->fetch_row()[0] > 0) {
    flash('error', '"' . $car['name'] . '" has bookings, so it cannot be deleted. Set its status to Unavailable instead.');
    redirect('cars.php');
}

$del = $conn->prepare('DELETE FROM cars WHERE id = ?');
$del->bind_param('i', $id);
$del->execute();

if (strpos($car['image'], 'upload_') === 0) {
    @unlink(__DIR__ . '/../images/cars/' . basename($car['image']));
}
flash('success', 'Car "' . $car['name'] . '" was deleted.');
redirect('cars.php');
