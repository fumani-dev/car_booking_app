<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

$mysqli = database();

$bookings = $mysqli->query(
    "SELECT bookings.id, bookings.status, bookings.customer_name, bookings.booked_at, cars.name AS car_name
     FROM bookings
     JOIN cars ON bookings.car_id = cars.id
     ORDER BY bookings.booked_at DESC"
)->fetch_all(MYSQLI_ASSOC);

$title = "Booking Records";

$heading = $title;
$emptyMessage = 'No bookings found.';
$showCustomer = true;
$showActions = false;
require dirname(__DIR__, 2) . '/app/views/bookings.php';
