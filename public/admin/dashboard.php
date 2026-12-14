<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

$mysqli = database();

$bookings = $mysqli->query(
    "SELECT bookings.id, bookings.customer_name, bookings.status, bookings.booked_at, cars.name AS car_name
     FROM bookings
     JOIN cars ON bookings.car_id = cars.id
     WHERE bookings.status = 'pending'
     ORDER BY bookings.booked_at DESC"
)->fetch_all(MYSQLI_ASSOC);

$title = "Dashboard";

$heading = "Welcome, {$_SESSION['username']}";
$emptyMessage = 'No pending bookings found.';
$showCustomer = true;
$showActions = true;
require dirname(__DIR__, 2) . '/app/views/bookings.php';
