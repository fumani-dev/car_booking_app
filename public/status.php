<?php

require dirname(__DIR__) . '/app/bootstrap.php';

if (empty($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$mysqli = database();
$userId = (int) $_SESSION['user_id'];
$username = (string) ($_SESSION['username'] ?? 'User');
$title = 'My Bookings';

$query = $mysqli->prepare(
    "SELECT bookings.id, bookings.status, bookings.booked_at, bookings.return_date,
            bookings.returned_at, cars.name AS car_name
     FROM bookings
     JOIN cars ON bookings.car_id = cars.id
     WHERE bookings.user_id = ?
     ORDER BY bookings.booked_at DESC"
);
$query->bind_param('i', $userId);
$query->execute();
$bookings = $query->get_result()->fetch_all(MYSQLI_ASSOC);

$heading = "Bookings, $username";
$emptyMessage = 'You do not have any bookings yet.';
$showCustomer = false;
$showActions = false;
require dirname(__DIR__) . '/app/views/bookings.php';
