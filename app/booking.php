<?php

$userId = (int) ($_SESSION['user_id'] ?? 0);
$carId = (int) $vehicle['id'];
$customerName = (string) ($_SESSION['username'] ?? 'Customer');

if (!$userId) {
    $result = 'login_required';
} elseif ((int) $vehicle['available_cars'] < 1) {
    $result = 'unavailable';
} else {
    try {
        $booking = database()->prepare(
            "INSERT INTO bookings (car_id, user_id, customer_name, status)
             SELECT id, ?, ?, 'pending' FROM cars WHERE id = ? AND available_cars > 0"
        );
        $booking->bind_param('isi', $userId, $customerName, $carId);
        $booking->execute();
        $result = $booking->affected_rows === 1 ? 'success' : 'unavailable';
    } catch (mysqli_sql_exception $exception) {
        error_log('Booking failed: ' . $exception->getMessage());
        $result = 'error';
    }
}

$_SESSION["booking_result"][$carId] = $result;
header("Location: /vehicle.php?id=$carId#booking", true, 303);
exit;
