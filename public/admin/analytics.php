<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

$mysqli = database();
$statusCounts = array_fill_keys(['pending', 'approved', 'declined', 'auto decline', 'returned'], 0);
$rows = $mysqli->query('SELECT status, COUNT(*) AS total FROM bookings GROUP BY status');
while ($row = $rows->fetch_assoc()) {
    if (array_key_exists($row['status'], $statusCounts)) {
        $statusCounts[$row['status']] = (int) $row['total'];
    }
}
$totalBookings = array_sum($statusCounts);

$dailyBookings = $mysqli->query(
    "SELECT DATE(booked_at) AS day, COUNT(*) AS total
     FROM bookings
     WHERE booked_at >= CURRENT_DATE - INTERVAL 29 DAY
     GROUP BY DATE(booked_at)
     ORDER BY day"
)->fetch_all(MYSQLI_ASSOC);

$popularCars = $mysqli->query(
    "SELECT cars.name, COUNT(bookings.id) AS total
     FROM cars LEFT JOIN bookings ON bookings.car_id = cars.id
     GROUP BY cars.id, cars.name
     ORDER BY total DESC, cars.name"
)->fetch_all(MYSQLI_ASSOC);

$maxCarBookings = max(1, ...array_column($popularCars, 'total'));
$title = 'Analytics';
require dirname(__DIR__, 2) . '/app/views/analytics.php';
