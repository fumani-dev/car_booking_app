<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

$mysqli = database();
$openReturns = $mysqli->query(
    "SELECT bookings.id, bookings.user_id, bookings.customer_name, users.email AS customer_email,
            bookings.return_date, cars.name AS car_name
     FROM bookings JOIN cars ON cars.id = bookings.car_id
     LEFT JOIN users ON users.id = bookings.user_id
     WHERE bookings.status = 'approved' ORDER BY bookings.return_date, bookings.id"
)->fetch_all(MYSQLI_ASSOC);
$returnLog = $mysqli->query(
    "SELECT bookings.id, bookings.user_id, bookings.customer_name, users.email AS customer_email,
            bookings.return_date, bookings.returned_at, cars.name AS car_name
     FROM bookings JOIN cars ON cars.id = bookings.car_id
     LEFT JOIN users ON users.id = bookings.user_id
     WHERE bookings.status = 'returned' ORDER BY bookings.returned_at DESC"
)->fetch_all(MYSQLI_ASSOC);
$title = 'Returns';

require dirname(__DIR__, 2) . '/app/views/returns.php';
