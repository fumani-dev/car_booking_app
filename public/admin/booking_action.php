<?php

require dirname(__DIR__, 2) . '/app/bootstrap.php';
requireAdmin();

function returnToDashboard(): never
{
    header('Location: /admin/dashboard.php');
    exit;
}

$bookingId = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $bookingId < 1 || !in_array($action, ['approve', 'decline'], true)) {
    returnToDashboard();
}

$mysqli = database();

try {
    $mysqli->begin_transaction();

    $bookingQuery = $mysqli->prepare('SELECT car_id, status FROM bookings WHERE id = ? FOR UPDATE');
    $bookingQuery->bind_param('i', $bookingId);
    $bookingQuery->execute();
    $booking = $bookingQuery->get_result()->fetch_assoc();
    $bookingQuery->close();

    if (!$booking || $booking['status'] !== 'pending') {
        $mysqli->rollback();
        returnToDashboard();
    }

    if ($action === 'approve') {
        $inventory = $mysqli->prepare(
            'UPDATE cars SET available_cars = available_cars - 1 WHERE id = ? AND available_cars > 0'
        );
        $inventory->bind_param('i', $booking['car_id']);
        $inventory->execute();
        if ($inventory->affected_rows !== 1) {
            $mysqli->rollback();
            returnToDashboard();
        }
    }

    $status = $action === 'approve' ? 'approved' : 'declined';
    $update = $mysqli->prepare('UPDATE bookings SET status = ? WHERE id = ?');
    $update->bind_param('si', $status, $bookingId);
    $update->execute();
    $mysqli->commit();
} catch (Throwable $exception) {
    $mysqli->rollback();
    error_log('Booking status update failed: ' . $exception->getMessage());
}

returnToDashboard();
