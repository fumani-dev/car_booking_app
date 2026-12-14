<?php

require dirname(__DIR__) . '/app/bootstrap.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$vehicle = null;
if ($id > 0) {
    $query = database()->prepare('SELECT id, name, description, type, seats, available_cars, price_per_day FROM cars WHERE id = ?');
    $query->bind_param('i', $id);
    $query->execute();
    $vehicle = $query->get_result()->fetch_assoc();
}

if (!$vehicle) {
    http_response_code(404);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require dirname(__DIR__) . '/app/booking.php';
}
$bookingResult = $_SESSION["booking_result"][$id] ?? null;
unset($_SESSION["booking_result"][$id]);
$title = $vehicle['name'] ?? 'Vehicle not found';

require dirname(__DIR__) . '/app/views/vehicle.php';
