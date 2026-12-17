<?php

$userId = (int) ($_SESSION['user_id'] ?? 0);
$carId = (int) $vehicle['id'];
$customerName = (string) ($_SESSION['username'] ?? 'Customer');
$returnDate = trim($_POST['return_date'] ?? '');
$parsedReturnDate = DateTimeImmutable::createFromFormat('!Y-m-d', $returnDate);
$validReturnDate = $parsedReturnDate && $parsedReturnDate->format('Y-m-d') === $returnDate
    && $returnDate >= date('Y-m-d');
if (!$userId) {
    $result = 'login_required';
} elseif (!$validReturnDate) {
    $result = 'invalid_date';
} elseif ((int) $vehicle['available_cars'] < 1) {
    $result = 'unavailable';
} else {
    try {
        $connection = database();
        $existingBooking = $connection->prepare(
            'SELECT id FROM bookings WHERE user_id = ? AND car_id = ? LIMIT 1'
        );
        $existingBooking->bind_param('ii', $userId, $carId);
        $existingBooking->execute();
        $alreadyBooked = $existingBooking->get_result()->num_rows > 0;
        $existingBooking->close();

        //Prevents approved users  from making another booking
        $approvedBooking = $connection->prepare(
            "SELECT id FROM bookings WHERE user_id = ? AND status = 'approved'"
        );
        $approvedBooking->bind_param('i', $userId);
        $approvedBooking->execute();
        $isApproved = $approvedBooking->get_result()->num_rows > 0;
        $approvedBooking->close();

        if ($alreadyBooked) {
            $result = 'duplicate';
        } elseif ($isApproved) {
            $result = 'approved';
        } else {
            $booking = $connection->prepare(
                "INSERT INTO bookings (car_id, user_id, customer_name, return_date, status)
                 SELECT id, ?, ?, ?, 'pending' FROM cars WHERE id = ? AND available_cars > 0"
            );
            $booking->bind_param('issi', $userId, $customerName, $returnDate, $carId);
            $booking->execute();
            $result = $booking->affected_rows === 1 ? 'success' : 'unavailable';
            $booking->close();
        }
    } catch (mysqli_sql_exception $exception) {
        error_log('Booking failed: ' . $exception->getMessage());
        $result = 'error';
    }
}

$_SESSION["booking_result"][$carId] = $result;
header("Location: /vehicle.php?id=$carId#booking", true, 303);
exit;
