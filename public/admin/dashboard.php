<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

$mysqli = database();

$bookings = $mysqli->query(
    "SELECT bookings.id, bookings.user_id, bookings.customer_name, users.email AS customer_email,
            bookings.status, bookings.booked_at,
            bookings.return_date, bookings.returned_at, cars.name AS car_name
     FROM bookings
     JOIN cars ON bookings.car_id = cars.id
     LEFT JOIN users ON users.id = bookings.user_id
     WHERE bookings.status = 'pending'
     ORDER BY bookings.booked_at DESC"
)->fetch_all(MYSQLI_ASSOC);

$statusCounts = array_fill_keys(['pending', 'approved', 'declined', 'auto decline', 'returned'], 0);
$countRows = $mysqli->query('SELECT status, COUNT(*) AS total FROM bookings GROUP BY status');
while ($row = $countRows->fetch_assoc()) {
    if (array_key_exists($row['status'], $statusCounts)) {
        $statusCounts[$row['status']] = (int) $row['total'];
    }
}
$statusSummary = [
    ['label' => 'Pending', 'count' => $statusCounts['pending'], 'note' => 'Awaiting a decision'],
    ['label' => 'Approved', 'count' => $statusCounts['approved'], 'note' => 'Currently on rental'],
    ['label' => 'Declined', 'count' => $statusCounts['declined'], 'note' => 'Declined by admin'],
    ['label' => 'Auto declined', 'count' => $statusCounts['auto decline'], 'note' => 'Another request was approved'],
    ['label' => 'Returned', 'count' => $statusCounts['returned'], 'note' => 'Returned to the fleet'],
];

$title = "Dashboard";

$heading = "Welcome, {$_SESSION['username']}";
$emptyMessage = 'No pending bookings found.';
$showCustomer = true;
$showActions = true;
$showStatusSummary = true;
require dirname(__DIR__, 2) . '/app/views/bookings.php';
