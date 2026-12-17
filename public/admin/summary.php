<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

$mysqli = database();

$bookings = $mysqli->query(
    "SELECT bookings.id, bookings.user_id, bookings.status, bookings.customer_name,
            users.email AS customer_email, bookings.booked_at,
            bookings.return_date, bookings.returned_at, cars.name AS car_name
     FROM bookings
     JOIN cars ON bookings.car_id = cars.id
     LEFT JOIN users ON users.id = bookings.user_id
     ORDER BY bookings.booked_at DESC"
)->fetch_all(MYSQLI_ASSOC);

$title = "Booking Records";

$heading = $title;
$emptyMessage = 'No bookings found.';
$showCustomer = true;
$showActions = false;
require dirname(__DIR__, 2) . '/app/views/bookings.php';
